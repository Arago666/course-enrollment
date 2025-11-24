#!/usr/bin/env bash
set -e

if [ ! -f ".env" ]; then
  cp .env.example .env
  echo ".env copied from .env.example"
fi

docker compose up -d --build

docker compose exec php composer install

docker compose exec php php artisan key:generate || true

docker compose exec php php artisan migrate --seed || docker compose exec php php artisan migrate

echo "====================================="
echo "Backend:  http://localhost:8000"
echo "Frontend: http://localhost:5173"
echo "====================================="
