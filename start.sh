#!/bin/bash

# Script para iniciar todos los servicios de OnCode

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "🚀 Iniciando OnCode - Sistema de Colaboración"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""

# Colores para output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# 1. Verificar que las dependencias de Node.js estén instaladas
echo -e "${BLUE}📦 Verificando dependencias del servidor WebSocket...${NC}"
if [ ! -d "websocket-server/node_modules" ]; then
    echo "Instalando dependencias..."
    cd websocket-server && npm install && cd ..
    echo -e "${GREEN}✅ Dependencias instaladas${NC}"
else
    echo -e "${GREEN}✅ Dependencias ya instaladas${NC}"
fi
echo ""

# 2. Iniciar el servidor WebSocket en background
echo -e "${BLUE}🔌 Iniciando servidor WebSocket (puerto 3000)...${NC}"
cd websocket-server
node server.js > ../storage/logs/websocket.log 2>&1 &
WEBSOCKET_PID=$!
echo $WEBSOCKET_PID > ../storage/logs/websocket.pid
cd ..
echo -e "${GREEN}✅ Servidor WebSocket iniciado (PID: $WEBSOCKET_PID)${NC}"
echo ""

# 3. Esperar un momento para que el servidor WebSocket inicie
sleep 2

# 4. Iniciar Laravel
echo -e "${BLUE}🐘 Iniciando servidor Laravel (puerto 8000)...${NC}"
php artisan serve > storage/logs/laravel.log 2>&1 &
LARAVEL_PID=$!
echo $LARAVEL_PID > storage/logs/laravel.pid
echo -e "${GREEN}✅ Servidor Laravel iniciado (PID: $LARAVEL_PID)${NC}"
echo ""

# 5. Mostrar información
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo -e "${GREEN}✅ Todos los servicios están corriendo${NC}"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "📋 Información de servicios:"
echo "  🌐 Laravel:    http://localhost:8000"
echo "  🔌 WebSocket:  http://localhost:3000"
echo ""
echo "📝 Logs:"
echo "  Laravel:       storage/logs/laravel.log"
echo "  WebSocket:     storage/logs/websocket.log"
echo ""
echo "🛑 Para detener los servicios, ejecuta: ./stop.sh"
echo ""

# Mantener el script corriendo y mostrar logs
echo "📊 Mostrando logs en tiempo real (Ctrl+C para salir):"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
tail -f storage/logs/websocket.log storage/logs/laravel.log
