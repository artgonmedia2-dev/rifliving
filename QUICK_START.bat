@echo off
REM Script de démarrage rapide pour Rifliving (Windows)
REM Usage: QUICK_START.bat

echo.
echo ==========================================
echo   RIFLIVING - Menu de Demarrage
echo ==========================================
echo.

:menu
echo 1. Demarrer le Backend (Laravel)
echo 2. Demarrer le Frontend (Next.js)
echo 3. Demarrer le Mobile (Flutter)
echo 4. Installer/Mettre a jour les dependances
echo 5. Executer les migrations
echo 6. Quitter
echo.
set /p choice="Choisissez une option (1-6): "

if "%choice%"=="1" goto start_backend
if "%choice%"=="2" goto start_frontend
if "%choice%"=="3" goto start_mobile
if "%choice%"=="4" goto install_deps
if "%choice%"=="5" goto run_migrations
if "%choice%"=="6" goto end
goto menu

:start_backend
echo.
echo Demarrage du Backend Laravel...
cd backend
if not exist "vendor" (
    echo Installation des dependances Composer...
    composer install
)
if not exist ".env" (
    echo Creation du fichier .env...
    if exist ".env.example" (
        copy ".env.example" ".env"
    ) else (
        echo APP_NAME=Rifliving > .env
        echo APP_ENV=local >> .env
        echo APP_KEY= >> .env
        echo APP_DEBUG=true >> .env
        echo APP_URL=http://localhost:8000 >> .env
        echo. >> .env
        echo DB_CONNECTION=mysql >> .env
        echo DB_HOST=127.0.0.1 >> .env
        echo DB_PORT=3306 >> .env
        echo DB_DATABASE=rifliving >> .env
        echo DB_USERNAME=root >> .env
        echo DB_PASSWORD= >> .env
    )
    echo.
    echo ATTENTION: Configurez le fichier .env avec vos parametres de base de donnees
    pause
)
php artisan key:generate
php artisan serve
cd ..
goto end

:start_frontend
echo.
if not exist "frontend" (
    echo Dossier frontend non trouve
    pause
    goto menu
)
echo Demarrage du Frontend Next.js...
cd frontend
if not exist "node_modules" (
    echo Installation des dependances npm...
    call npm install
)
if not exist ".env.local" (
    echo NEXT_PUBLIC_API_URL=http://localhost:8000/api > .env.local
    echo NEXT_PUBLIC_APP_URL=http://localhost:3000 >> .env.local
)
call npm run dev
cd ..
goto end

:start_mobile
echo.
if not exist "mobile" (
    echo Dossier mobile non trouve
    pause
    goto menu
)
echo Demarrage de l'application Mobile Flutter...
cd mobile
flutter pub get
flutter run
cd ..
goto end

:install_deps
echo.
echo Installation des dependances...
echo.

echo Backend...
cd backend
if not exist "vendor" (
    composer install
)
cd ..

if exist "frontend" (
    echo Frontend...
    cd frontend
    if not exist "node_modules" (
        call npm install
    )
    cd ..
)

if exist "mobile" (
    echo Mobile...
    cd mobile
    flutter pub get
    cd ..
)

echo.
echo Toutes les dependances sont installees !
pause
goto menu

:run_migrations
echo.
echo Execution des migrations...
cd backend
php artisan migrate
cd ..
echo.
echo Migrations terminees !
pause
goto menu

:end
echo.
echo Au revoir !
pause
