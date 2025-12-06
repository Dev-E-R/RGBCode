// ═══════════════════════════════════════════════════════════════
//     🔍 SCRIPT DE DIAGNÓSTICO COMPLETO - onCode
//     Copiar y pegar en Console (F12) de AMBAS ventanas
// ═══════════════════════════════════════════════════════════════

console.log('');
console.log('╔═══════════════════════════════════════════════════════════════╗');
console.log('║          🔍 DIAGNÓSTICO COMPLETO - onCode                     ║');
console.log('╚═══════════════════════════════════════════════════════════════╝');
console.log('');

// 1. Elementos del DOM
console.log('━━━ 1. ELEMENTOS DEL DOM ━━━');
const textarea = document.getElementById('code');
console.log('✓ Textarea existe:', !!textarea);
if (textarea) {
    console.log('  └─ Visible:', textarea.offsetParent !== null);
    console.log('  └─ Tipo:', textarea.tagName);
    console.log('  └─ ID:', textarea.id);
    console.log('  └─ Disabled:', textarea.disabled);
    console.log('  └─ ReadOnly:', textarea.readOnly);
}
console.log('');

// 2. Laravel Echo
console.log('━━━ 2. LARAVEL ECHO ━━━');
console.log('✓ window.Echo existe:', !!window.Echo);
if (window.Echo && window.Echo.connector && window.Echo.connector.pusher) {
    const state = window.Echo.connector.pusher.connection.state;
    console.log('  └─ Estado conexión:', state);
    console.log('  └─ Socket ID:', window.Echo.socketId());
    
    const channels = window.Echo.connector.pusher.channels.all();
    console.log('  └─ Canales activos:', Object.keys(channels).length);
    Object.keys(channels).forEach(name => {
        console.log('     ├─', name);
    });
} else {
    console.log('  └─ ❌ Echo o Pusher no configurado correctamente');
}
console.log('');

// 3. Variables de la aplicación
console.log('━━━ 3. VARIABLES DE LA APLICACIÓN ━━━');
try {
    console.log('✓ fileId:', typeof fileId !== 'undefined' ? fileId : '❌ NO DEFINIDO');
    console.log('✓ currentUserId:', typeof currentUserId !== 'undefined' ? currentUserId : '❌ NO DEFINIDO');
    console.log('✓ lastSavedContent length:', typeof lastSavedContent !== 'undefined' ? lastSavedContent.length : '❌ NO DEFINIDO');
    console.log('✓ hasUnsavedChanges:', typeof hasUnsavedChanges !== 'undefined' ? hasUnsavedChanges : '❌ NO DEFINIDO');
    console.log('✓ isReceivingUpdate:', typeof isReceivingUpdate !== 'undefined' ? isReceivingUpdate : '❌ NO DEFINIDO');
    console.log('✓ isSaving:', typeof isSaving !== 'undefined' ? isSaving : '❌ NO DEFINIDO');
} catch (e) {
    console.log('❌ Error al acceder a variables:', e.message);
}
console.log('');

// 4. Contenido del textarea
console.log('━━━ 4. CONTENIDO DEL TEXTAREA ━━━');
if (textarea) {
    const content = textarea.value;
    console.log('✓ Longitud:', content.length, 'caracteres');
    console.log('✓ Primeros 50 chars:', JSON.stringify(content.substring(0, 50)));
    console.log('✓ Últimos 50 chars:', JSON.stringify(content.substring(Math.max(0, content.length - 50))));
    console.log('✓ Es vacío:', content.length === 0);
    console.log('✓ Solo espacios:', content.trim().length === 0);
} else {
    console.log('❌ Textarea no encontrado');
}
console.log('');

// 5. Información de autenticación
console.log('━━━ 5. AUTENTICACIÓN ━━━');
const csrfMeta = document.querySelector('meta[name="csrf-token"]');
console.log('✓ CSRF token existe:', !!csrfMeta);
if (csrfMeta) {
    console.log('  └─ Token (primeros 10 chars):', csrfMeta.content.substring(0, 10) + '...');
}
console.log('');

// 6. Test de actualización manual
console.log('━━━ 6. TEST DE ACTUALIZACIÓN MANUAL ━━━');
if (textarea) {
    const testContent = 'TEST_' + Date.now();
    const originalContent = textarea.value;
    
    console.log('→ Guardando contenido original:', JSON.stringify(originalContent.substring(0, 30)));
    console.log('→ Asignando test:', testContent);
    
    textarea.value = testContent;
    console.log('→ Verificando asignación:', textarea.value === testContent ? '✅ OK' : '❌ FALLÓ');
    
    // Restaurar contenido original
    textarea.value = originalContent;
    console.log('→ Contenido restaurado');
} else {
    console.log('❌ No se puede hacer test sin textarea');
}
console.log('');

// 7. Network check
console.log('━━━ 7. VERIFICACIÓN DE RED ━━━');
console.log('✓ Online:', navigator.onLine);
console.log('✓ URL actual:', window.location.href);
console.log('✓ Protocolo:', window.location.protocol);
console.log('');

// 8. Resumen
console.log('╔═══════════════════════════════════════════════════════════════╗');
console.log('║                    📋 RESUMEN                                 ║');
console.log('╚═══════════════════════════════════════════════════════════════╝');

let issues = [];

if (!textarea) issues.push('❌ Textarea no encontrado');
if (!window.Echo) issues.push('❌ Laravel Echo no cargado');
else if (!window.Echo.connector || !window.Echo.connector.pusher) {
    issues.push('❌ Echo no configurado correctamente');
} else {
    const state = window.Echo.connector.pusher.connection.state;
    if (state !== 'connected') issues.push('❌ WebSocket no conectado: ' + state);
}
if (typeof fileId === 'undefined') issues.push('❌ fileId no definido');
if (typeof currentUserId === 'undefined') issues.push('❌ currentUserId no definido');

if (issues.length === 0) {
    console.log('');
    console.log('✅ ¡TODO BIEN! Sistema configurado correctamente');
    console.log('');
    console.log('📝 Siguiente paso:');
    console.log('   1. En la otra ventana, escribe algo');
    console.log('   2. Espera 2 segundos');
    console.log('   3. Busca en esta consola: "📡 EVENTO RECIBIDO"');
    console.log('');
} else {
    console.log('');
    console.log('⚠️ SE ENCONTRARON PROBLEMAS:');
    console.log('');
    issues.forEach(issue => console.log('   ' + issue));
    console.log('');
    console.log('📚 Consulta: DIAGNOSTICO_NO_ACTUALIZA.md');
    console.log('');
}

console.log('═══════════════════════════════════════════════════════════════');
console.log('');
