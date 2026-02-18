#!/usr/bin/env bash
# ============================================================================
#  Inovant E-Commerce — Project Setup Script (Linux/macOS)
# ============================================================================

set -e

# ---- Colors ----
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
BOLD='\033[1m'
NC='\033[0m'

# ---- Counters ----
FAIL_COUNT=0
WARN_COUNT=0
MYSQL_CLI=0

# ---- Configuration ----
DB_NAME="inovant"
DB_USER="root"
DB_PASS=""
DB_HOST="127.0.0.1"
DB_PORT="3306"

ok()   { echo -e "  ${GREEN}[OK]${NC}   $1"; }
fail() { echo -e "  ${RED}[FAIL]${NC} $1"; FAIL_COUNT=$((FAIL_COUNT + 1)); }
warn() { echo -e "  ${YELLOW}[WARN]${NC} $1"; WARN_COUNT=$((WARN_COUNT + 1)); }
info() { echo -e "  ${BLUE}[INFO]${NC} $1"; }

echo ""
echo -e "${BOLD}================================================================${NC}"
echo -e "${BOLD}       Inovant E-Commerce  -  Project Setup${NC}"
echo -e "${BOLD}================================================================${NC}"
echo -e "${BOLD}  This script will automatically configure your project.${NC}"
echo -e "${BOLD}  Make sure MySQL is running before proceeding.${NC}"
echo -e "${BOLD}================================================================${NC}"
echo ""

# ============================================================================
# STEP 1: Check Prerequisites
# ============================================================================
echo -e "${BOLD}[Step 1/7] Checking prerequisites...${NC}"
echo "---------------------------------------------------------------"

if command -v php &> /dev/null; then
    PHP_VER=$(php -v | head -n1 | cut -d' ' -f2)
    ok "PHP $PHP_VER found."
else
    fail "PHP is not installed or not in PATH."
    echo -e "${RED}[FATAL] Critical prerequisites are missing. Setup cannot continue.${NC}"
    exit 1
fi

if command -v mysql &> /dev/null; then
    ok "MySQL client found."
    MYSQL_CLI=1
else
    warn "MySQL client not found in PATH. Will attempt database creation via PHP."
fi

echo "  ---------------------------------------------------------------"
echo "  Prerequisites check complete."
echo ""

# ============================================================================
# STEP 2: Environment File
# ============================================================================
echo -e "${BOLD}[Step 2/7] Setting up environment file...${NC}"

if [ -f ".env" ]; then
    ok ".env file already exists. Skipping copy."
else
    if [ -f ".env.example" ]; then
        cp .env.example .env && ok "Created .env from .env.example" || fail "Could not copy .env.example to .env"
    else
        fail ".env.example not found!"
    fi
fi

if [ -f ".env" ]; then
    DB_NAME=$(grep -E '^DB_DATABASE=' .env | cut -d'=' -f2 | tr -d '"' | tr -d "'")
    DB_USER=$(grep -E '^DB_USERNAME=' .env | cut -d'=' -f2 | tr -d '"' | tr -d "'")
    DB_PASS=$(grep -E '^DB_PASSWORD=' .env | cut -d'=' -f2 | tr -d '"' | tr -d "'")
    DB_HOST=$(grep -E '^DB_HOST=' .env | cut -d'=' -f2 | tr -d '"' | tr -d "'")
    DB_PORT=$(grep -E '^DB_PORT=' .env | cut -d'=' -f2 | tr -d '"' | tr -d "'")
    info "Database config: ${DB_USER}@${DB_HOST}:${DB_PORT}/${DB_NAME}"
fi
echo ""

# ============================================================================
# STEP 3: Generate Application Key
# ============================================================================
echo -e "${BOLD}[Step 3/7] Generating application key...${NC}"

if php artisan key:generate --ansi --force; then
    ok "Application key generated successfully."
else
    fail "Failed to generate application key."
fi
echo ""

# ============================================================================
# STEP 4: Create Database
# ============================================================================
echo -e "${BOLD}[Step 4/7] Creating database '${DB_NAME}'...${NC}"

DB_CREATED=0
if [ "$MYSQL_CLI" -eq 1 ]; then
    if [ -z "$DB_PASS" ]; then
        mysql -u "$DB_USER" -h "$DB_HOST" -P "$DB_PORT" -e "CREATE DATABASE IF NOT EXISTS \`${DB_NAME}\`;" 2>&1 && DB_CREATED=1
    else
        mysql -u "$DB_USER" -p"$DB_PASS" -h "$DB_HOST" -P "$DB_PORT" -e "CREATE DATABASE IF NOT EXISTS \`${DB_NAME}\`;" 2>&1 && DB_CREATED=1
    fi
fi

if [ "$DB_CREATED" -eq 1 ]; then
    ok "Database '${DB_NAME}' is ready."
else
    php -r "
    try {
        \$pdo = new PDO('mysql:host=${DB_HOST};port=${DB_PORT}', '${DB_USER}', '${DB_PASS}');
        \$pdo->exec('CREATE DATABASE IF NOT EXISTS \`${DB_NAME}\`');
        echo '  [OK]   Database created via PHP PDO.' . PHP_EOL;
    } catch (Exception \$e) {
        echo '  [FAIL] ' . \$e->getMessage() . PHP_EOL;
        exit(1);
    }
    " 2>&1
    if [ $? -ne 0 ]; then
        fail "Could not create database. Please create '${DB_NAME}' manually."
    fi
fi
echo ""

# ============================================================================
# STEP 5: Run Migrations
# ============================================================================
echo -e "${BOLD}[Step 5/7] Running database migrations...${NC}"

if php artisan migrate --force --ansi 2>&1; then
    ok "Migrations completed successfully."
else
    warn "Migrations had issues. Trying fresh migration..."
    if php artisan migrate:fresh --force --ansi 2>&1; then
        ok "Fresh migration completed successfully."
    else
        fail "Database migration failed."
    fi
fi
echo ""

# ============================================================================
# STEP 6: Run Database Seeders
# ============================================================================
echo -e "${BOLD}[Step 6/7] Seeding database...${NC}"

if php artisan db:seed --force --ansi 2>&1; then
    ok "Database seeded successfully."
else
    warn "Seeding failed. This may be because data already exists."
fi
echo ""

# ============================================================================
# STEP 7: Create Storage Symlink
# ============================================================================
echo -e "${BOLD}[Step 7/7] Creating storage symlink...${NC}"

if [ -L "public/storage" ]; then
    rm -f "public/storage"
elif [ -d "public/storage" ]; then
    rm -rf "public/storage"
fi

if php artisan storage:link --ansi 2>&1; then
    ok "Storage symlink created successfully."
else
    warn "Storage link may already exist."
fi
echo ""

# Set proper directory permissions
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# ============================================================================
# SETUP COMPLETE
# ============================================================================
echo -e "${BOLD}================================================================${NC}"
echo -e "${BOLD}                    SETUP COMPLETE!${NC}"
echo -e "${BOLD}================================================================${NC}"

if [ "$FAIL_COUNT" -gt 0 ]; then
    echo -e "  Status: ${RED}Completed with $FAIL_COUNT error(s) and $WARN_COUNT warning(s)${NC}"
elif [ "$WARN_COUNT" -gt 0 ]; then
    echo -e "  Status: ${YELLOW}Completed with $WARN_COUNT warning(s)${NC}"
else
    echo -e "  Status: ${GREEN}All steps completed successfully!${NC}"
fi

echo ""
echo "  Admin Credentials:"
echo "    Email    : admin@gmail.com"
echo "    Password : password"
echo ""
echo "  Quick Start:"
echo "    composer dev       - Start dev server + queue + logs"
echo "    php artisan serve  - Start only the Laravel server"
echo ""
echo "  App URL: http://127.0.0.1:8000"
echo -e "${BOLD}================================================================${NC}"
echo ""

if [ "$FAIL_COUNT" -gt 0 ]; then
    echo -e "${RED}[!] Some steps failed. Please review the errors above.${NC}"
    exit 1
fi

exit 0
