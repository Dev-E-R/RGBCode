#!/bin/bash

# Script para detener todos los servicios de OnCode

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "🛑 Deteniendo OnCode"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""

# Colores
RED='\033[0;31m'
GREEN='\033[0;32m'
NC='\033[0m'

# Detener WebSocket
if [ -f "storage/logs/websocket.pid" ]; then
    WEBSOCKET_PID=$(cat storage/logs/websocket.pid)
    echo -e "🔌 Deteniendo servidor WebSocket (PID: $WEBSOCKET_PID)..."
    kill $WEBSOCKET_PID 2>/dev/null
    rm storage/logs/websocket.pid
    echo -e "${GREEN}✅ Servidor WebSocket detenido${NC}"
else
    echo -e "${RED}⚠️  No se encontró PID del servidor WebSocket${NC}"
fi

# Detener Laravel
if [ -f "storage/logs/laravel.pid" ]; then
    LARAVEL_PID=$(cat storage/logs/laravel.pid)
    echo -e "🐘 Deteniendo servidor Laravel (PID: $LARAVEL_PID)..."
    kill $LARAVEL_PID 2>/dev/null
    rm storage/logs/laravel.pid
    echo -e "${GREEN}✅ Servidor Laravel detenido${NC}"
else
    echo -e "${RED}⚠️  No se encontró PID del servidor Laravel${NC}"
fi

# Limpiar procesos zombies
pkill -f "php artisan serve" 2>/dev/null
pkill -f "node server.js" 2>/dev/null

echo ""
echo -e "${GREEN}✅ Todos los servicios han sido detenidos${NC}"
echo ""
