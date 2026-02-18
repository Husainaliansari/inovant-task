@echo off
setlocal enabledelayedexpansion

:: ============================================================================
::  Inovant E-Commerce — Project Setup Script (Windows)
:: ============================================================================

set "DB_NAME=inovant"
set "DB_USER=root"
set "DB_PASS="
set "DB_HOST=127.0.0.1"
set "DB_PORT=3306"
set "FAIL_COUNT=0"
set "WARN_COUNT=0"
set "MYSQL_CLI=0"

echo.
echo ================================================================
echo        Inovant E-Commerce  -  Project Setup
echo ================================================================
echo   This script will automatically configure your project.
echo   Make sure MySQL is running before proceeding.
echo ================================================================
echo.

:: ============================================================================
:: STEP 1: Check Prerequisites
:: ============================================================================
echo [Step 1/7] Checking prerequisites...
echo ---------------------------------------------------------------

:: Check PHP
php -v >nul 2>&1
if !errorlevel! neq 0 (
    echo   [FAIL] PHP is not installed or not in PATH.
    echo          Please install PHP 8.2+ and add it to your system PATH.
    echo.
    echo [FATAL] Critical prerequisites are missing. Setup cannot continue.
    exit /b 1
)
echo   [OK]   PHP found.

:: Check MySQL CLI
mysql --version >nul 2>&1
if !errorlevel! neq 0 (
    echo   [WARN] MySQL client not found in PATH. Will attempt database creation via PHP.
    set /a WARN_COUNT+=1
    set "MYSQL_CLI=0"
) else (
    echo   [OK]   MySQL client found.
    set "MYSQL_CLI=1"
)

echo   ---------------------------------------------------------------
echo   Prerequisites check complete.
echo.

:: ============================================================================
:: STEP 2: Environment File
:: ============================================================================
echo [Step 2/7] Setting up environment file...

if exist ".env" (
    echo   [OK]   .env file already exists. Skipping copy.
) else (
    if exist ".env.example" (
        copy ".env.example" ".env" >nul 2>&1
        if !errorlevel! equ 0 (
            echo   [OK]   Created .env from .env.example
        ) else (
            echo   [FAIL] Could not copy .env.example to .env
            set /a FAIL_COUNT+=1
        )
    ) else (
        echo   [FAIL] .env.example not found!
        set /a FAIL_COUNT+=1
    )
)

:: Read DB credentials from .env
if exist ".env" (
    for /f "tokens=1,* delims==" %%a in ('findstr /b "DB_DATABASE=" .env') do set "DB_NAME=%%b"
    for /f "tokens=1,* delims==" %%a in ('findstr /b "DB_USERNAME=" .env') do set "DB_USER=%%b"
    for /f "tokens=1,* delims==" %%a in ('findstr /b "DB_PASSWORD=" .env') do set "DB_PASS=%%b"
    for /f "tokens=1,* delims==" %%a in ('findstr /b "DB_HOST=" .env') do set "DB_HOST=%%b"
    for /f "tokens=1,* delims==" %%a in ('findstr /b "DB_PORT=" .env') do set "DB_PORT=%%b"
    echo   [INFO] Database config: !DB_USER!@!DB_HOST!:!DB_PORT!/!DB_NAME!
)
echo.

:: ============================================================================
:: STEP 3: Generate Application Key
:: ============================================================================
echo [Step 3/7] Generating application key...
php artisan key:generate --ansi --force
if !errorlevel! equ 0 (
    echo   [OK]   Application key generated successfully.
) else (
    echo   [FAIL] Failed to generate application key.
    set /a FAIL_COUNT+=1
)
echo.

:: ============================================================================
:: STEP 4: Create Database
:: ============================================================================
echo [Step 4/7] Creating database '!DB_NAME!'...

if "!MYSQL_CLI!"=="1" (
    if "!DB_PASS!"=="" (
        mysql -u !DB_USER! -h !DB_HOST! -P !DB_PORT! -e "CREATE DATABASE IF NOT EXISTS `!DB_NAME!`;" 2>&1
    ) else (
        mysql -u !DB_USER! -p!DB_PASS! -h !DB_HOST! -P !DB_PORT! -e "CREATE DATABASE IF NOT EXISTS `!DB_NAME!`;" 2>&1
    )
    if !errorlevel! equ 0 (
        echo   [OK]   Database '!DB_NAME!' is ready.
        goto :db_done
    ) else (
        echo   [WARN] MySQL CLI failed. Trying PHP fallback...
        set /a WARN_COUNT+=1
    )
)

:: PHP PDO fallback for database creation
php -r "try { $pdo = new PDO('mysql:host=!DB_HOST!;port=!DB_PORT!', '!DB_USER!', '!DB_PASS!'); $pdo->exec('CREATE DATABASE IF NOT EXISTS `!DB_NAME!`'); echo '  [OK]   Database created via PHP PDO.' . PHP_EOL; } catch (Exception $e) { echo '  [FAIL] ' . $e->getMessage() . PHP_EOL; exit(1); }"
if !errorlevel! neq 0 (
    echo   [FAIL] Could not create database. Please create '!DB_NAME!' manually.
    echo          Run: mysql -u root -e "CREATE DATABASE IF NOT EXISTS !DB_NAME!;"
    set /a FAIL_COUNT+=1
)

:db_done
echo.

:: ============================================================================
:: STEP 5: Run Migrations
:: ============================================================================
echo [Step 5/7] Running database migrations...
php artisan migrate --force --ansi
if !errorlevel! equ 0 (
    echo   [OK]   Migrations completed successfully.
    goto :migrate_done
)

echo   [WARN] Migrations had issues. Trying fresh migration...
set /a WARN_COUNT+=1
php artisan migrate:fresh --force --ansi
if !errorlevel! equ 0 (
    echo   [OK]   Fresh migration completed successfully.
) else (
    echo   [FAIL] Database migration failed.
    echo          Ensure MySQL is running and credentials in .env are correct.
    set /a FAIL_COUNT+=1
)

:migrate_done
echo.

:: ============================================================================
:: STEP 6: Run Database Seeders
:: ============================================================================
echo [Step 6/7] Seeding database...
php artisan db:seed --force --ansi
if !errorlevel! equ 0 (
    echo   [OK]   Database seeded successfully.
) else (
    echo   [WARN] Seeding failed. This may be because data already exists.
    set /a WARN_COUNT+=1
)
echo.

:: ============================================================================
:: STEP 7: Create Storage Symlink
:: ============================================================================
echo [Step 7/7] Creating storage symlink...

:: Remove existing link/directory to avoid errors
if exist "public\storage" (
    rmdir "public\storage" >nul 2>&1
    del "public\storage" >nul 2>&1
)

php artisan storage:link --ansi
if !errorlevel! equ 0 (
    echo   [OK]   Storage symlink created successfully.
) else (
    echo   [WARN] Storage link may already exist or requires admin privileges.
    echo          Try running Command Prompt as Administrator if it failed.
    set /a WARN_COUNT+=1
)
echo.

:: ============================================================================
:: SETUP COMPLETE
:: ============================================================================
echo ================================================================
echo                     SETUP COMPLETE!
echo ================================================================

if !FAIL_COUNT! gtr 0 (
    echo   Status: Completed with !FAIL_COUNT! error[s] and !WARN_COUNT! warning[s]
) else if !WARN_COUNT! gtr 0 (
    echo   Status: Completed with !WARN_COUNT! warning[s]
) else (
    echo   Status: All steps completed successfully!
)

echo.
echo   Admin Credentials:
echo     Email    : admin@gmail.com
echo     Password : password
echo.
echo   Quick Start:
echo     composer dev       - Start dev server + queue + logs
echo     php artisan serve  - Start only the Laravel server
echo.
echo   App URL: http://127.0.0.1:8000
echo ================================================================
echo.

if !FAIL_COUNT! gtr 0 (
    echo [!] Some steps failed. Please review the errors above and fix them manually.
    exit /b 1
)

exit /b 0
