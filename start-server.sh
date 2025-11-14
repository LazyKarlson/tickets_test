#!/bin/bash

echo "Запуск сервера разработки..."
echo "Сервер будет доступен по адресу: http://localhost:8000"
echo ""
echo "Для остановки нажмите Ctrl+C"
echo ""

cd public
php -S localhost:8000 router.php

