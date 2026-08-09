@echo off
"C:\Program Files\php8.5.9\php.exe" -d extension=pdo_mysql -S localhost:8000 -t public vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
