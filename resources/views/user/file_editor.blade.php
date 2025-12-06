<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Code</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- Socket.IO Client -->
    <script src="https://cdn.socket.io/4.6.1/socket.io.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="w-screen bg-stone-600/50 backdrop-blur-sm p-3 flex justify-between items-center fixed top-0 left-0 z-10">
        <div class="flex gap-10 items-center">
            <div class="flex items-center">
                <button id="toggle-sidebar" class="text-white hover:bg-white/20 hover:rounded-lg transition-all duration-500 ease-in-out hover:text-gray-200 cursor-pointer p-2">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h14"/>
                    </svg>
                </button>
            </div>
            <!-- Conection state -->
             @php
                use App\Models\File;
                $file = File::find($fileId);
            @endphp
            <div>
                <p class="text-white font-semibold">{{ $file->name }}</p>
            </div>
            <!-- Save Status Indicator -->
            <div id="save-status" class="flex items-center gap-2 px-3 py-1 rounded-lg bg-yellow-500/80 transition-all duration-300">
                <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-sm font-medium">Cargando...</span>
            </div>
        </div>
        
        <div class="text-white font-bold text-xl pr-4 flex flex-row items-center gap-2">
            <button id="open-collaborators-modal" class="hover:bg-white/20 hover:rounded-lg transition-all duration-500 cursor-pointer p-2 text-white hover:text-gray-200 flex items-center min-w-max">
                <svg class="w-6 h-6 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M4.5 17H4a1 1 0 0 1-1-1 3 3 0 0 1 3-3h1m0-3.05A2.5 2.5 0 1 1 9 5.5M19.5 17h.5a1 1 0 0 0 1-1 3 3 0 0 0-3-3h-1m0-3.05a2.5 2.5 0 1 0-2-4.45m.5 13.5h-7a1 1 0 0 1-1-1 3 3 0 0 1 3-3h3a3 3 0 0 1 3 3 1 1 0 0 1-1 1Zm-1-9.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z"/>
                </svg>
            </button>
            <p>
                RGB Code
            </p>
        </div>
    </nav>
    
    <!-- Modal de Colaboradores -->
    <div id="collaborators-modal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-hidden flex flex-col">
            <!-- Header -->
            <div class="bg-gradient-to-r from-violet-600 to-sky-500 p-6 text-white">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold">Colaboradores</h2>
                    <button id="close-collaborators-modal" class="hover:bg-white/20 rounded-lg p-2 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Body -->
            <div class="p-6 overflow-y-auto flex-1">
                <!-- Propietario -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        Propietario
                    </h3>
                    <div id="owner-info" class="bg-gray-50 rounded-lg p-4">
                        <!-- Se llenará con JavaScript -->
                    </div>
                </div>
                
                <!-- Agregar Colaborador -->
                @if(Auth::id() === $file->user_id)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-3">Agregar Colaborador</h3>
                    <form id="add-collaborator-form" class="flex gap-2">
                        <input 
                            type="email" 
                            id="collaborator-email" 
                            placeholder="correo@ejemplo.com" 
                            class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-violet-500"
                            required
                        >
                        <button 
                            type="submit" 
                            class="bg-violet-600 text-white px-6 py-2 rounded-lg hover:bg-violet-700 transition-all font-medium flex items-center gap-2"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Agregar
                        </button>
                    </form>
                    <p id="add-collaborator-message" class="mt-2 text-sm"></p>
                </div>
                @endif
                
                <!-- Lista de Colaboradores -->
                <div>
                    <h3 class="text-lg font-semibold mb-3">Colaboradores Actuales</h3>
                    <div id="collaborators-list" class="space-y-2">
                        <!-- Se llenará con JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="flex flex-row">
        <aside id="sidebar" class="shadow-lg/30 z-9 transition-all duration-300 flex flex-col gap-4 p-2 py-20 w-15 bg-gradient-to-t from-red-300 via-violet-600 to-sky-500 h-screen overflow-hidden">
            <!-- Home -->
            <button onclick="location.href='{{ route('home') }}'" class="hover:bg-white/20 hover:rounded-lg transition-all duration-500 cursor-pointer p-2 text-white hover:text-gray-200 flex items-center min-w-max">
                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m4 12 8-8 8 8M6 10.5V19a1 1 0 0 0 1 1h3v-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3h3a1 1 0 0 0 1-1v-8.5"/>
                </svg>

                <span class="ml-2 sidebar-text whitespace-nowrap opacity-0 transition-opacity duration-300 delay-100">Home</span>
            </button>
        
            <!-- File -->
            <button onclick="location.href='{{ route('files') }}'" class="hover:bg-white/20 hover:rounded-lg transition-all duration-500 cursor-pointer p-2 text-white hover:text-gray-200 flex items-center min-w-max">
                <svg class="w-6 h-6 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 3v4a1 1 0 0 1-1 1H5m4 8h6m-6-4h6m4-8v16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V7.914a1 1 0 0 1 .293-.707l3.914-3.914A1 1 0 0 1 9.914 3H18a1 1 0 0 1 1 1Z"/>
                </svg>
                <span class="ml-2 sidebar-text whitespace-nowrap opacity-0 transition-opacity duration-300 delay-100">Archivos</span>
            </button>
            

            <!-- Collaborations -->
            <button onclick="location.href='{{ route('collaborations') }}'" class="hover:bg-white/20 hover:rounded-lg transition-all duration-500 cursor-pointer p-2 text-white hover:text-gray-200 flex items-center min-w-max">
                <svg class="w-6 h-6 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M4.5 17H4a1 1 0 0 1-1-1 3 3 0 0 1 3-3h1m0-3.05A2.5 2.5 0 1 1 9 5.5M19.5 17h.5a1 1 0 0 0 1-1 3 3 0 0 0-3-3h-1m0-3.05a2.5 2.5 0 1 0-2-4.45m.5 13.5h-7a1 1 0 0 1-1-1 3 3 0 0 1 3-3h3a3 3 0 0 1 3 3 1 1 0 0 1-1 1Zm-1-9.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z"/>
                </svg>
                <span class="ml-2 sidebar-text whitespace-nowrap opacity-0 transition-opacity duration-300 delay-100">Colaboraciones</span>
            </button>
            

            <!-- Users -->
            
            <!-- Settings -->
            <button class="hover:bg-white/20 hover:rounded-lg transition-all duration-500 cursor-pointer p-2 text-white hover:text-gray-200 flex items-center min-w-max">
                <svg class="w-6 h-6 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13v-2a1 1 0 0 0-1-1h-.757l-.707-1.707.535-.536a1 1 0 0 0 0-1.414l-1.414-1.414a1 1 0 0 0-1.414 0l-.536.535L14 4.757V4a1 1 0 0 0-1-1h-2a1 1 0 0 0-1 1v.757l-1.707.707-.536-.535a1 1 0 0 0-1.414 0L4.929 6.343a1 1 0 0 0 0 1.414l.536.536L4.757 10H4a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h.757l.707 1.707-.535.536a1 1 0 0 0 0 1.414l1.414 1.414a1 1 0 0 0 1.414 0l.536-.535 1.707.707V20a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-.757l1.707-.708.536.536a1 1 0 0 0 1.414 0l1.414-1.414a1 1 0 0 0 0-1.414l-.535-.536.707-1.707H20a1 1 0 0 0 1-1Z"/>
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                </svg>
                <span class="ml-2 sidebar-text whitespace-nowrap opacity-0 transition-opacity duration-300 delay-100">Configuración</span>
            </button>
            
            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="hover:bg-white/20 hover:rounded-lg transition-all duration-500 cursor-pointer p-2 text-white hover:text-gray-200 flex items-center min-w-max">
                    <svg class="w-6 h-6 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H8m12 0-4 4m4-4-4-4M9 4H7a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h2"/>
                    </svg>
                    <span class="ml-2 sidebar-text whitespace-nowrap opacity-0 transition-opacity duration-300 delay-100">Cerrar sesión</span>
                </button>
            </form>
        </aside>
        <!-- The code editor - contenteditable div -->
<div 
            id="code" 
            contenteditable="true" 
            spellcheck="false"
            class="text-lg focus:outline-none w-screen bg-gradient-to-t from-white to-slate-200 p-6 pt-20 h-screen overflow-auto font-mono"
            style="min-height: 100vh; white-space: pre-wrap; word-wrap: break-word; tab-size: 4;"
        >{{ $file->content }}</div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleButton = document.getElementById('toggle-sidebar');
        const codeEditor = document.getElementById('code');
        const fileId = {{ $fileId }};
        const currentUserId = {{ Auth::id() }};
        const fileOwnerId = {{ $file->user_id }};
        
        // CSRF token setup for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Helper functions for contenteditable
        function getEditorContent() {
            return codeEditor.textContent || '';
        }
        
        function setEditorContent(content) {
            console.log('📝 setEditorContent llamado con', content.length, 'caracteres');
            
            // Save cursor position
            const selection = window.getSelection();
            let cursorPosition = 0;
            
            if (selection.rangeCount > 0) {
                const range = selection.getRangeAt(0);
                const preCaretRange = range.cloneRange();
                preCaretRange.selectNodeContents(codeEditor);
                preCaretRange.setEnd(range.endContainer, range.endOffset);
                cursorPosition = preCaretRange.toString().length;
                console.log('💾 Cursor guardado en posición:', cursorPosition);
            }
            
            // Update content
            codeEditor.textContent = content;
            console.log('✅ Contenido actualizado, length:', codeEditor.textContent.length);
            
            // Restore cursor position
            if (cursorPosition > 0 && cursorPosition <= content.length) {
                try {
                    const range = document.createRange();
                    const sel = window.getSelection();
                    
                    let currentPos = 0;
                    let found = false;
                    
                    function findPosition(node) {
                        if (node.nodeType === Node.TEXT_NODE) {
                            const nextPos = currentPos + node.length;
                            if (cursorPosition >= currentPos && cursorPosition <= nextPos) {
                                range.setStart(node, cursorPosition - currentPos);
                                range.collapse(true);
                                found = true;
                                return true;
                            }
                            currentPos = nextPos;
                        } else {
                            for (let child of node.childNodes) {
                                if (findPosition(child)) return true;
                            }
                        }
                        return false;
                    }
                    
                    findPosition(codeEditor);
                    
                    if (found) {
                        sel.removeAllRanges();
                        sel.addRange(range);
                        console.log('✅ Cursor restaurado');
                    }
                } catch (e) {
                    console.warn('⚠️ No se pudo restaurar cursor:', e);
                }
            }
        }
        
        // Variables for auto-save and sync
        let lastSavedContent = getEditorContent();
        let lastUpdatedAt = null;
        let isSaving = false;
        let isReceivingUpdate = false; // Flag to prevent saving when receiving updates
        let hasUnsavedChanges = false;
        let lastTypingTime = Date.now();
        
        // Diagnóstico inicial
        console.log('🚀 Editor inicializado (contenteditable)');
        console.log('📄 File ID:', fileId);
        console.log('👤 User ID:', currentUserId);
        console.log('👤 Owner ID:', fileOwnerId);
        console.log('📝 Contenido inicial length:', lastSavedContent.length);
        console.log('📝 Primeros 100 chars:', lastSavedContent.substring(0, 100));
        
        // Sidebar toggle functionality
        toggleButton.addEventListener('click', () => {
            sidebar.classList.toggle('w-15');
            sidebar.classList.toggle('w-64');
            
            const texts = document.querySelectorAll('.sidebar-text');
            texts.forEach(text => {
                text.classList.toggle('opacity-0');
                text.classList.toggle('opacity-100');
            });
        });

        // Auto-save function con mejor logging
        async function saveContent() {
            const currentContent = getEditorContent();
            
            // Don't save if content hasn't changed
            if (currentContent === lastSavedContent) {
                return false;
            }
            
            // Don't save if receiving update or already saving
            if (isSaving || isReceivingUpdate) {
                console.log('⏭️ Guardado pospuesto (isSaving:', isSaving, 'isReceivingUpdate:', isReceivingUpdate, ')');
                return false;
            }
            
            console.log('💾 Guardando cambios...');
            console.log('📝 Longitud: anterior=' + lastSavedContent.length + ', nueva=' + currentContent.length);
            
            isSaving = true;
            hasUnsavedChanges = false;
            showSaveIndicator('Guardando...');
            
            try {
                const response = await fetch(`/files/${fileId}/update`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        content: currentContent
                    })
                });
                
                // Verificar si la respuesta es exitosa (status 200-299)
                if (!response.ok) {
                    console.error('❌ Error HTTP:', response.status, response.statusText);
                    const text = await response.text();
                    console.error('❌ Respuesta del servidor:', text.substring(0, 200));
                    showSaveIndicator(`Error HTTP ${response.status}`, true);
                    hasUnsavedChanges = true;
                    return false;
                }
                
                // Intentar parsear JSON
                let data;
                try {
                    const text = await response.text();
                    console.log('📦 Respuesta del servidor (raw):', text.substring(0, 100));
                    data = JSON.parse(text);
                } catch (parseError) {
                    console.error('❌ Error al parsear JSON:', parseError);
                    console.error('❌ Contenido recibido no es JSON válido');
                    showSaveIndicator('Error: respuesta inválida', true);
                    hasUnsavedChanges = true;
                    return false;
                }
                
                if (data.success) {
                    lastSavedContent = currentContent;
                    lastUpdatedAt = data.updated_at;
                    console.log('✅ Guardado exitoso en', new Date().toLocaleTimeString());
                    
                    // Emitir cambios al servidor WebSocket si está conectado
                    if (socket && isSocketConnected) {
                        console.log('📡 Emitiendo actualización a WebSocket...');
                        socket.emit('content-update', {
                            fileId: fileId,
                            content: currentContent,
                            updatedBy: currentUserId
                        });
                        console.log('✅ Actualización emitida al servidor WebSocket');
                    } else {
                        console.warn('⚠️ Socket no conectado, no se emitió actualización');
                    }
                    
                    showSaveIndicator('Guardado');
                    return true;
                } else {
                    console.error('❌ Error al guardar:', data.message);
                    showSaveIndicator('Error al guardar', true);
                    hasUnsavedChanges = true;
                    return false;
                }
            } catch (error) {
                console.error('❌ Error en la solicitud:', error);
                console.error('❌ Stack trace:', error.stack);
                showSaveIndicator('Error de conexión', true);
                hasUnsavedChanges = true;
                return false;
            } finally {
                isSaving = false;
            }
        }
        
        // Continuous check for changes (polling every 500ms for faster response)
        console.log('⏰ Iniciando sistema de auto-guardado continuo (revisa cada 500ms)');
        setInterval(async () => {
            // Solo intentar guardar si hay cambios sin guardar
            if (hasUnsavedChanges) {
                // Esperar 300ms desde el último keystroke antes de guardar (más rápido)
                const timeSinceLastTyping = Date.now() - lastTypingTime;
                if (timeSinceLastTyping >= 300) {
                    console.log('⏰ Polling detectó cambios sin guardar, guardando...');
                    await saveContent();
                }
            }
        }, 500); // Check every 500ms (más frecuente)
        
        // Show save indicator in navbar
        function showSaveIndicator(message, isError = false) {
            const statusElement = document.getElementById('save-status');
            
            if (isError) {
                // Error state - Red
                statusElement.className = 'flex items-center gap-2 px-3 py-1 rounded-lg bg-red-500 transition-all duration-300';
                statusElement.innerHTML = `
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-medium text-white">${message}</span>
                `;
            } else if (message === 'Guardado' || message === 'Sincronizado') {
                // Saved state - Green
                statusElement.className = 'flex items-center gap-2 px-3 py-1 rounded-lg bg-green-500 transition-all duration-300';
                statusElement.innerHTML = `
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-sm font-medium text-white">${message}</span>
                `;
            } else if (message === 'Guardando...') {
                // Saving state - Blue
                statusElement.className = 'flex items-center gap-2 px-3 py-1 rounded-lg bg-blue-500 transition-all duration-300';
                statusElement.innerHTML = `
                    <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-sm font-medium text-white">${message}</span>
                `;
            } else {
                // Default state - Yellow
                statusElement.className = 'flex items-center gap-2 px-3 py-1 rounded-lg bg-yellow-500 transition-all duration-300';
                statusElement.innerHTML = `
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-medium text-white">${message}</span>
                `;
            }
        }
        
        // Show unsaved changes indicator
        function showUnsavedIndicator() {
            const statusElement = document.getElementById('save-status');
            statusElement.className = 'flex items-center gap-2 px-3 py-1 rounded-lg bg-orange-500 animate-pulse transition-all duration-300';
            statusElement.innerHTML = `
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span class="text-sm font-medium text-white">Cambios sin guardar</span>
            `;
        }
        
        // Listen for changes in contenteditable - Simple flag system
        codeEditor.addEventListener('input', () => {
            if (!isReceivingUpdate) {
                hasUnsavedChanges = true;
                lastTypingTime = Date.now();
                showUnsavedIndicator();
                console.log('⌨️ Cambio detectado (length:', getEditorContent().length, ') - se guardará en 300ms si deja de escribir');
            }
        });
        
        // Handle Enter key to ensure proper line breaks
        codeEditor.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                
                // Insert a newline character
                const selection = window.getSelection();
                const range = selection.getRangeAt(0);
                
                const textNode = document.createTextNode('\n');
                range.deleteContents();
                range.insertNode(textNode);
                
                // Move cursor after the newline
                range.setStartAfter(textNode);
                range.setEndAfter(textNode);
                selection.removeAllRanges();
                selection.addRange(range);
                
                // Trigger input event manually
                codeEditor.dispatchEvent(new Event('input', { bubbles: true }));
            } else if (e.key === 'Tab') {
                e.preventDefault();
                
                // Insert tab character (or spaces)
                const selection = window.getSelection();
                const range = selection.getRangeAt(0);
                
                const tabNode = document.createTextNode('\t');
                range.deleteContents();
                range.insertNode(tabNode);
                
                // Move cursor after the tab
                range.setStartAfter(tabNode);
                range.setEndAfter(tabNode);
                selection.removeAllRanges();
                selection.addRange(range);
                
                // Trigger input event manually
                codeEditor.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });
        
        // Multiple event listeners to ensure we catch all changes
        codeEditor.addEventListener('paste', () => {
            if (!isReceivingUpdate) {
                hasUnsavedChanges = true;
                lastTypingTime = Date.now();
                showUnsavedIndicator();
                console.log('📋 Paste detectado - se guardará en 300ms');
            }
        });
        
        codeEditor.addEventListener('cut', () => {
            if (!isReceivingUpdate) {
                hasUnsavedChanges = true;
                lastTypingTime = Date.now();
                showUnsavedIndicator();
                console.log('✂️ Cut detectado - se guardará en 300ms');
            }
        });
        
        // Save before leaving page
        window.addEventListener('beforeunload', (e) => {
            if (getEditorContent() !== lastSavedContent) {
                saveContent();
                e.preventDefault();
                e.returnValue = '';
            }
        });
        
        // Real-time collaboration with Socket.IO
        console.log('🔍 Iniciando conexión WebSocket con Socket.IO...');
        console.log('📄 File ID:', fileId);
        console.log('👤 User ID:', currentUserId);
        
        const WEBSOCKET_URL = 'http://localhost:3000';
        let socket = null;
        let isSocketConnected = false;
        
        // Inicializar Socket.IO
        function initializeWebSocket() {
            console.log('� Conectando a:', WEBSOCKET_URL);
            
            socket = io(WEBSOCKET_URL, {
                transports: ['websocket', 'polling'],
                reconnection: true,
                reconnectionDelay: 1000,
                reconnectionAttempts: 5
            });
            
            // Evento: Conexión exitosa
            socket.on('connect', () => {
                console.log('✅ Conexión WebSocket establecida');
                console.log('� Socket ID:', socket.id);
                showSaveIndicator('Conectando...');
                
                // Autenticar con el servidor
                console.log('🔐 Enviando autenticación...');
                socket.emit('authenticate', {
                    token: csrfToken,
                    fileId: fileId,
                    userId: currentUserId
                });
            });
            
            // Evento: Autenticación exitosa
            socket.on('authenticated', (data) => {
                console.log('');
                console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
                console.log('✅ AUTENTICACIÓN EXITOSA');
                console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
                console.log('🏠 Sala:', data.roomName);
                console.log('� Usuarios conectados:', data.connectedUsers);
                console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
                console.log('');
                
                isSocketConnected = true;
                showSaveIndicator('Conectado');
            });
            
            // Evento: Fallo en autenticación
            socket.on('authentication-failed', (data) => {
                console.error('❌ Autenticación fallida:', data.message);
                showSaveIndicator('Error de autenticación', true);
                isSocketConnected = false;
            });
            
            // Evento: Contenido actualizado por otro usuario
            socket.on('content-updated', (data) => {
                console.log('');
                console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
                console.log('📡 ACTUALIZACIÓN RECIBIDA');
                console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
                console.log('Timestamp:', new Date(data.timestamp).toLocaleTimeString());
                console.log('Actualizado por:', data.userName, `(ID: ${data.updatedBy})`);
                console.log('Usuario actual ID:', currentUserId);
                console.log('Contenido recibido length:', data.content?.length);
                console.log('Contenido recibido (primeros 100 chars):', data.content?.substring(0, 100));
                console.log('');
                
                // Don't update if somehow we received our own change
                if (data.updatedBy === currentUserId) {
                    console.log('⏭️ Ignorando cambio propio (mismo usuario)');
                    console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
                    return;
                }
                
                console.log('✨ Aplicando cambios al editor...');
                
                const isTyping = document.activeElement === codeEditor;
                console.log('Usuario está escribiendo:', isTyping);
                console.log('📝 Contenido ANTES de actualizar:', getEditorContent().substring(0, 50));
                
                // Set flag to prevent auto-save and input events during update
                isReceivingUpdate = true;
                hasUnsavedChanges = false;
                
                // Update content using helper function (handles cursor position)
                const oldContent = getEditorContent();
                setEditorContent(data.content);
                lastSavedContent = data.content;
                
                console.log('📝 Contenido DESPUÉS de actualizar:', getEditorContent().substring(0, 50));
                console.log('🔄 Cambio realizado:', oldContent.length, '→', data.content.length, 'caracteres');
                
                // Visual confirmation - flash the editor briefly
                codeEditor.style.transition = 'opacity 0.1s';
                codeEditor.style.opacity = '0.9';
                setTimeout(() => {
                    codeEditor.style.opacity = '1';
                }, 100); // Reducido de 200ms a 100ms
                
                console.log('✅ Contenido sincronizado en tiempo real');
                showSaveIndicator('Sincronizado');
                
                console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
                console.log('');
                
                // Reset flag immediately for faster response
                setTimeout(() => {
                    isReceivingUpdate = false;
                    console.log('🔓 Flag isReceivingUpdate desbloqueado');
                }, 100); // Reducido de 1000ms a 100ms
            });
            
            // Evento: Usuario se unió
            socket.on('user-joined', (data) => {
                console.log('👋 Usuario se unió:', data.userName, `(ID: ${data.userId})`);
                console.log('� Total de usuarios:', data.connectedUsers);
            });
            
            // Evento: Usuario se fue
            socket.on('user-left', (data) => {
                console.log('� Usuario se fue:', data.userName, `(ID: ${data.userId})`);
                console.log('👥 Usuarios restantes:', data.connectedUsers);
            });
            
            // Evento: Desconexión
            socket.on('disconnect', (reason) => {
                console.warn('⚠️ Desconectado del servidor WebSocket');
                console.warn('Razón:', reason);
                isSocketConnected = false;
                showSaveIndicator('Desconectado', true);
            });
            
            // Evento: Reconexión
            socket.on('reconnect', (attemptNumber) => {
                console.log('🔄 Reconectado al servidor WebSocket');
                console.log('Intento número:', attemptNumber);
                showSaveIndicator('Reconectado');
            });
            
            // Evento: Error
            socket.on('connect_error', (error) => {
                console.error('❌ Error de conexión:', error.message);
                showSaveIndicator('Error de conexión', true);
            });
        }
        
        // Iniciar conexión
        initializeWebSocket();
        
        // Initial status
        showSaveIndicator('Conectado');

        // ============================================
        // COLLABORATORS MODAL FUNCTIONALITY
        // ============================================
        
        const collaboratorsModal = document.getElementById('collaborators-modal');
        const openModalBtn = document.getElementById('open-collaborators-modal');
        const closeModalBtn = document.getElementById('close-collaborators-modal');
        const addCollaboratorForm = document.getElementById('add-collaborator-form');
        const collaboratorEmailInput = document.getElementById('collaborator-email');
        const addCollaboratorMessage = document.getElementById('add-collaborator-message');
        const collaboratorsList = document.getElementById('collaborators-list');
        const ownerInfo = document.getElementById('owner-info');
        
        // Open modal
        openModalBtn.addEventListener('click', () => {
            collaboratorsModal.classList.remove('hidden');
            loadCollaborators();
        });
        
        // Close modal
        closeModalBtn.addEventListener('click', () => {
            collaboratorsModal.classList.add('hidden');
        });
        
        // Close modal when clicking outside
        collaboratorsModal.addEventListener('click', (e) => {
            if (e.target === collaboratorsModal) {
                collaboratorsModal.classList.add('hidden');
            }
        });
        
        // Load collaborators
        async function loadCollaborators() {
            try {
                const response = await fetch(`/files/${fileId}/collaborators`, {
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Display owner
                    ownerInfo.innerHTML = `
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-violet-600 rounded-full flex items-center justify-center text-white font-bold">
                                ${data.owner.name.charAt(0).toUpperCase()}
                            </div>
                            <div>
                                <p class="font-medium">${data.owner.name}</p>
                                <p class="text-sm text-gray-600">${data.owner.email}</p>
                            </div>
                        </div>
                    `;
                    
                    // Display collaborators
                    if (data.collaborators.length === 0) {
                        collaboratorsList.innerHTML = `
                            <p class="text-gray-500 text-center py-4">No hay colaboradores aún</p>
                        `;
                    } else {
                        collaboratorsList.innerHTML = data.collaborators.map(collaborator => `
                            <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-sky-500 rounded-full flex items-center justify-center text-white font-bold">
                                        ${collaborator.name.charAt(0).toUpperCase()}
                                    </div>
                                    <div>
                                        <p class="font-medium">${collaborator.name}</p>
                                        <p class="text-sm text-gray-600">${collaborator.email}</p>
                                    </div>
                                </div>
                                ${currentUserId === fileOwnerId ? `
                                    <button onclick="removeCollaborator(${collaborator.id})" class="text-red-500 hover:bg-red-50 p-2 rounded-lg transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                ` : ''}
                            </div>
                        `).join('');
                    }
                }
            } catch (error) {
                console.error('Error al cargar colaboradores:', error);
            }
        }
        
        // Add collaborator
        if (addCollaboratorForm) {
            addCollaboratorForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const email = collaboratorEmailInput.value;
                
                try {
                    const response = await fetch(`/files/${fileId}/collaborators/add`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ email })
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        addCollaboratorMessage.className = 'mt-2 text-sm text-green-600';
                        addCollaboratorMessage.textContent = data.message;
                        collaboratorEmailInput.value = '';
                        loadCollaborators();
                    } else {
                        addCollaboratorMessage.className = 'mt-2 text-sm text-red-600';
                        addCollaboratorMessage.textContent = data.message;
                    }
                    
                    setTimeout(() => {
                        addCollaboratorMessage.textContent = '';
                    }, 3000);
                } catch (error) {
                    console.error('Error al agregar colaborador:', error);
                    addCollaboratorMessage.className = 'mt-2 text-sm text-red-600';
                    addCollaboratorMessage.textContent = 'Error al agregar colaborador';
                }
            });
        }
        
        // Remove collaborator
        window.removeCollaborator = async function(userId) {
            if (!confirm('¿Estás seguro de que quieres remover este colaborador?')) {
                return;
            }
            
            try {
                const response = await fetch(`/files/${fileId}/collaborators/remove`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ user_id: userId })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    loadCollaborators();
                } else {
                    alert(data.message);
                }
            } catch (error) {
                console.error('Error al remover colaborador:', error);
                alert('Error al remover colaborador');
            }
        };
    </script>
</body>
</html>