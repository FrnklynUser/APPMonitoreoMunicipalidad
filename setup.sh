#!/bin/bash

echo "Iniciando configuración del proyecto Serenazgo..."

# Backend Setup
echo "Configurando Backend..."
cd backend
if [ ! -f .env ]; then
    cp .env.example .env
fi
composer install --no-interaction
php artisan key:generate
cd ..

# Frontend Setup
echo "Configurando Frontend..."
cd frontend
if [ ! -f .env ]; then
    cp .env.example .env
fi
composer install --no-interaction
php artisan key:generate
npm install
cd ..

# Docker Setup
echo "Levantando contenedores Docker..."
docker-compose up -d --build

# Wait for MySQL to be ready
echo "Esperando a que la base de datos esté lista..."
sleep 30

# Migrations
echo "Ejecutando migraciones..."
docker-compose exec backend php artisan migrate:fresh --seed

echo "¡Proyecto configurado exitosamente!"
echo "Backend: http://localhost:8000"
echo "Frontend: http://localhost:8080"
echo "PHPMyAdmin: http://localhost:8081"
