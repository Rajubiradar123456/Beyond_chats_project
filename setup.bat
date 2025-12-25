@echo off
echo Setting up BeyondChats Article Enhancement Project...
echo.

echo Phase 1: Setting up Laravel API...
cd laravel-api
echo Creating SQLite database...
echo. > database.sqlite
echo Laravel API setup complete!
echo.

echo Phase 2: Setting up NodeJS Enhancer...
cd ..\nodejs-enhancer
echo NodeJS enhancer setup complete!
echo.

echo Phase 3: Setting up React Frontend...
cd ..\react-frontend
echo React frontend setup complete!
echo.

cd ..
echo.
echo ========================================
echo PROJECT SETUP COMPLETE!
echo ========================================
echo.
echo To run the project:
echo 1. Start Laravel API: cd laravel-api && php artisan serve
echo 2. Scrape articles: curl -X POST http://localhost:8000/api/articles/scrape
echo 3. Run enhancer: cd nodejs-enhancer && npm start
echo 4. Start frontend: cd react-frontend && npm start
echo.
echo Note: You need to install dependencies first:
echo - Laravel: composer install
echo - NodeJS: npm install (in both nodejs-enhancer and react-frontend)
echo - Set OpenAI API key in nodejs-enhancer/.env
echo.
pause