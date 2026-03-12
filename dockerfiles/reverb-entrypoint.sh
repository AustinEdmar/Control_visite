#!/bin/bash
set -e

echo "Iniciando Laravel Reverb..."

cd /var/www/html

# Aguardar dependências
echo "Aguardando banco de dados..."
while ! nc -z mysql 3306; do sleep 1; done
echo "Banco de dados pronto!"

echo "Aguardando Redis..."
while ! nc -z redis 6379; do sleep 1; done
echo "Redis pronto!"

# Ajustar permissões como root
chown -R laravel:laravel /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true

# Executar como usuário laravel usando runuser (mais seguro que su)
echo "Iniciando Laravel Reverb Server..."
exec php artisan reverb:start --host=0.0.0.0 --port=8081 --debug