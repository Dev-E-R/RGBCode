const express = require('express');
const http = require('http');
const socketIo = require('socket.io');
const axios = require('axios');

const app = express();
const server = http.createServer(app);
const io = socketIo(server, {
    cors: {
        origin: process.env.LARAVEL_URL || 'http://localhost:8000',
        methods: ['GET', 'POST'],
        credentials: true
    },
    // Optimizaciones para respuesta más rápida
    transports: ['websocket', 'polling'],
    pingInterval: 10000,    // Ping cada 10 segundos (default: 25000)
    pingTimeout: 5000,      // Timeout de 5 segundos (default: 20000)
    perMessageDeflate: false, // Desactivar compresión para mayor velocidad
    maxHttpBufferSize: 1e8  // 100MB buffer para archivos grandes
});

const PORT = process.env.WEBSOCKET_PORT || 3000;
const LARAVEL_API_URL = process.env.LARAVEL_URL || 'http://localhost:8000';

// Store for tracking active connections per file
const fileRooms = new Map();

// Middleware para logs
app.use(express.json());

// Health check endpoint
app.get('/health', (req, res) => {
    res.json({ 
        status: 'ok', 
        connections: io.engine.clientsCount,
        rooms: Array.from(fileRooms.keys())
    });
});

// WebSocket connection handler
io.on('connection', async (socket) => {
    console.log('🔌 Nueva conexión WebSocket:', socket.id);
    
    // Autenticación inicial
    socket.on('authenticate', async (data) => {
        try {
            const { token, fileId, userId } = data;
            
            console.log('🔐 Intentando autenticar:', { fileId, userId, socketId: socket.id });
            
            // Validar el token con Laravel
            const response = await axios.post(`${LARAVEL_API_URL}/api/websocket/validate`, {
                token,
                fileId,
                userId
            }, {
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });
            
            if (response.data.valid) {
                // Autenticación exitosa
                socket.userId = userId;
                socket.fileId = fileId;
                socket.userName = response.data.userName || 'Usuario';
                
                // Unirse a la sala del archivo
                const roomName = `file_${fileId}`;
                socket.join(roomName);
                
                // Track room members
                if (!fileRooms.has(roomName)) {
                    fileRooms.set(roomName, new Set());
                }
                fileRooms.get(roomName).add(socket.id);
                
                console.log(`✅ Usuario ${userId} (${socket.userName}) autenticado para archivo ${fileId}`);
                console.log(`👥 Usuarios en sala ${roomName}:`, fileRooms.get(roomName).size);
                
                // Confirmar autenticación al cliente
                socket.emit('authenticated', {
                    success: true,
                    roomName,
                    connectedUsers: fileRooms.get(roomName).size
                });
                
                // Notificar a otros usuarios en la sala
                socket.to(roomName).emit('user-joined', {
                    userId,
                    userName: socket.userName,
                    connectedUsers: fileRooms.get(roomName).size
                });
                
            } else {
                console.error('❌ Autenticación fallida para:', { fileId, userId });
                socket.emit('authentication-failed', { 
                    message: 'Autenticación fallida' 
                });
                socket.disconnect();
            }
            
        } catch (error) {
            console.error('❌ Error en autenticación:', error.message);
            socket.emit('authentication-failed', { 
                message: 'Error al validar credenciales' 
            });
            socket.disconnect();
        }
    });
    
    // Manejo de actualizaciones de contenido
    socket.on('content-update', async (data) => {
        try {
            const { fileId, content, updatedBy } = data;
            
            // Validar que el socket esté autenticado
            if (!socket.fileId || socket.fileId !== fileId) {
                console.error('❌ Socket no autenticado o archivo incorrecto');
                return;
            }
            
            console.log('📝 Actualización de contenido recibida:');
            console.log('   - Archivo:', fileId);
            console.log('   - Usuario:', updatedBy, `(${socket.userName})`);
            console.log('   - Longitud:', content.length);
            
            const roomName = `file_${fileId}`;
            
            // Broadcast a todos en la sala EXCEPTO el emisor
            socket.to(roomName).emit('content-updated', {
                fileId,
                content,
                updatedBy,
                userName: socket.userName,
                timestamp: Date.now()
            });
            
            console.log(`✅ Contenido broadcasted a sala ${roomName} (excepto emisor)`);
            
        } catch (error) {
            console.error('❌ Error al procesar actualización:', error.message);
        }
    });
    
    // Manejo de cursor position (opcional)
    socket.on('cursor-position', (data) => {
        if (socket.fileId) {
            const roomName = `file_${socket.fileId}`;
            socket.to(roomName).emit('cursor-updated', {
                userId: socket.userId,
                userName: socket.userName,
                position: data.position
            });
        }
    });
    
    // Manejo de typing indicators (opcional)
    socket.on('typing-start', () => {
        if (socket.fileId) {
            const roomName = `file_${socket.fileId}`;
            socket.to(roomName).emit('user-typing', {
                userId: socket.userId,
                userName: socket.userName
            });
        }
    });
    
    socket.on('typing-stop', () => {
        if (socket.fileId) {
            const roomName = `file_${socket.fileId}`;
            socket.to(roomName).emit('user-stopped-typing', {
                userId: socket.userId
            });
        }
    });
    
    // Desconexión
    socket.on('disconnect', () => {
        console.log('🔌 Desconexión:', socket.id);
        
        if (socket.fileId) {
            const roomName = `file_${socket.fileId}`;
            
            // Remove from room tracking
            if (fileRooms.has(roomName)) {
                fileRooms.get(roomName).delete(socket.id);
                
                // Clean up empty rooms
                if (fileRooms.get(roomName).size === 0) {
                    fileRooms.delete(roomName);
                    console.log(`🗑️  Sala ${roomName} eliminada (vacía)`);
                } else {
                    console.log(`👥 Usuarios restantes en ${roomName}:`, fileRooms.get(roomName).size);
                    
                    // Notificar a otros usuarios
                    socket.to(roomName).emit('user-left', {
                        userId: socket.userId,
                        userName: socket.userName,
                        connectedUsers: fileRooms.get(roomName).size
                    });
                }
            }
        }
    });
});

// Error handler
server.on('error', (error) => {
    console.error('❌ Error del servidor:', error);
});

// Iniciar servidor
server.listen(PORT, () => {
    console.log('');
    console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    console.log('🚀 Servidor WebSocket iniciado');
    console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    console.log(`📡 Puerto: ${PORT}`);
    console.log(`🔗 Laravel URL: ${LARAVEL_API_URL}`);
    console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    console.log('');
});

// Graceful shutdown
process.on('SIGTERM', () => {
    console.log('🛑 SIGTERM recibido, cerrando servidor...');
    server.close(() => {
        console.log('✅ Servidor cerrado correctamente');
        process.exit(0);
    });
});
