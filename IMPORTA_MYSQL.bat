@echo off
echo ===================================================
echo     CONFIGURASAUN AUTOMATIKU BA MYSQL XAMPP
echo ===================================================
echo.
echo 1. Hahu MySQL iha XAMPP...
start /B C:\xampp\mysql\bin\mysqld.exe --defaults-file=C:\xampp\mysql\bin\my.ini --standalone

echo Hein segundu 3 atu MySQL prontu...
timeout /t 3 /nobreak >nul

echo 2. Kria database 'db_mi' no importa dadus hotu...
C:\xampp\mysql\bin\mysql.exe -P 3306 -u root -e "CREATE DATABASE IF NOT EXISTS db_mi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
C:\xampp\mysql\bin\mysql.exe -P 3306 -u root db_mi < database\db_mi_mysql_dump.sql

echo.
echo 3. Atualiza ficheiru .env ba MySQL...
powershell -Command "(Get-Content .env) -replace 'DB_CONNECTION=sqlite', 'DB_CONNECTION=mysql' -replace '# DB_HOST=127.0.0.1', 'DB_HOST=127.0.0.1' -replace '# DB_PORT=3306', 'DB_PORT=3306' -replace '# DB_DATABASE=.*', 'DB_DATABASE=db_mi' -replace '# DB_USERNAME=root', 'DB_USERNAME=root' -replace '# DB_PASSWORD=', 'DB_PASSWORD=' | Set-Content .env"

echo 4. Hamoos cache Laravel...
C:\xampp\php\php.exe artisan config:clear
C:\xampp\php\php.exe artisan cache:clear

echo.
echo ===================================================
echo  SUSESSU! Sistema agora uza ona MySQL (db_mi).
echo  Favor loke iha browser: http://localhost/DB_MI/public/
echo ===================================================
pause
