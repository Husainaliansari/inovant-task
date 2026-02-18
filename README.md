## Quick Start (Recommended)

The entire project can be set up with just **two commands** after cloning:

```bash
# 1. Clone the repository
git clone https://github.com/Husainaliansari/inovant-task.git inovant
cd inovant

# 2. Install PHP dependencies
composer install --ignore-platform-reqs

# 3. Run the automated setup (does EVERYTHING for you!)
composer setup
```

That's it! 🎉 The `composer setup` command will automatically:

| Step | Action | Description |
|------|--------|-------------|
| 1 | **Check Prerequisites** | Verifies PHP and MySQL are installed |
| 2 | **Environment Setup** | Creates `.env` from `.env.example` if it doesn't exist |
| 3 | **App Key Generation** | Generates the Laravel application encryption key |
| 4 | **Database Creation** | Creates the `inovant` MySQL database (if not exists) |
| 5 | **Run Migrations** | Creates all required database tables |
| 6 | **Seed Database** | Populates the database with default admin user and sample data |
| 7 | **Storage Symlink** | Links `storage/app/public` → `public/storage` for uploaded images |

After setup completes, start the application:

```bash
php artisan serve
```

Visit **http://127.0.0.1:8000** and log in with:
- **Email:** `admin@gmail.com`
- **Password:** `password`

---

## Manual Installation

If you prefer to set up the project manually (or if the automated setup encounters issues), follow these steps:

### 1. Clone the Repository

```bash
git clone https://github.com/Husainaliansari/inovant-task.git inovant
cd inovant
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Now open `.env` and configure your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inovant
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Create the Database

Create the MySQL database manually:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS inovant;"
```

### 5. Set Up the Database

Choose **one** of the following options:

---

#### Option A — Using the SQL Dump (Recommended)

This will import the full database schema **and** sample data (products, images, etc.):

```bash
mysql -u root inovant < database/inovant.sql
```

That's it! The database is ready with all tables and sample data.

---

#### Option B — Using Migrations & Seeders

If you prefer a fresh database with only the default user:

```bash
php artisan migrate --seed
```

This will:
- Create all tables (`users`, `products`, `product_images`, `carts`, `orders`, `order_items`, etc.)
- Seed a default admin user (Email: `admin@gmail.com`, Password: `password`)
- Seed sample products and cart items

---

### 6. Storage Link (Required for Product Images)

```bash
php artisan storage:link
```

This creates a symbolic link from `public/storage` → `storage/app/public` so uploaded product images are accessible via the web.

---

## Running the Application

```bash
php artisan serve
```

The application will be available at: **http://127.0.0.1:8000**

---

## Admin Panel

The web admin panel is accessible at **http://127.0.0.1:8000** and provides views for:

| Page          | URL                | Description                                  |
|---------------|--------------------|----------------------------------------------|
| Login         | `/login`           | Admin login page                             |
| Products      | `/products`        | CRUD operations with image management        |
| Carts         | `/carts`           | View and delete cart items                   |
| Orders        | `/orders`          | View orders, order details, update status    |

### Default Admin Credentials

| Field    | Value              |
|----------|--------------------|
| Email    | `admin@gmail.com`  |
| Password | `password`         |

---
