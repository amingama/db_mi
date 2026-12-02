@echo off
echo ===================================================
echo     FILA BA DATABASE SQLITE (LA PREJIZA MYSQL)
echo ===================================================
echo.
powershell -Command "(Get-Content .env) -replace 'DB_CONNECTION=mysql', 'DB_CONNECTION=sqlite' -replace '^DB_HOST=.*', '# DB_HOST=127.0.0.1' -replace '^DB_PORT=.*', '# DB_PORT=3306' -replace '^DB_DATABASE=.*', '# DB_DATABASE=db_mi' -replace '^DB_USERNAME=.*', '# DB_USERNAME=root' -replace '^DB_PASSWORD=.*', '# DB_PASSWORD=' | Set-Content .env"

C:\xampp\php\php.exe artisan config:clear
C:\xampp\php\php.exe artisan cache:clear

echo.
echo ===================================================
echo  SUSESSU! Sistema fila ba SQLite (la presiza MySQL).
echo  Favor loke iha browser: http://localhost/DB_MI/public/
echo ===================================================
pause
