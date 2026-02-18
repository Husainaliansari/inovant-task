# Inovant — E-Commerce API & Admin Panel

A Laravel 12 based e-commerce application featuring a **RESTful API** for products, cart, and orders, along with a **web-based admin panel** with DataTables for managing products, carts, and orders.

> **Note:** Authentication has been removed. All API endpoints are **public** and use a hardcoded `user_id = 1` for cart and order operations.

---

## Table of Contents

- [Prerequisites](#prerequisites)
- [Installation](#installation)
  - [Option A — Using the SQL Dump (Recommended)](#option-a--using-the-sql-dump-recommended)
  - [Option B — Using Migrations & Seeders](#option-b--using-migrations--seeders)
- [Running the Application](#running-the-application)
- [Project Structure](#project-structure)
- [API Documentation](#api-documentation)
  - [Products API](#products-api)
  - [Cart API](#cart-api)
  - [Orders API](#orders-api)
- [Admin Panel](#admin-panel)
- [Postman Collection](#postman-collection)
- [Troubleshooting](#troubleshooting)

---

## Prerequisites

Make sure you have the following installed on your system:

| Tool       | Version   | Check Command          |
|------------|-----------|------------------------|
| PHP        | >= 8.2    | `php -v`               |
| Composer   | Latest    | `composer -V`          |
| MySQL      | >= 8.0    | `mysql --version`      |
| Node.js    | >= 18     | `node -v`              |
| npm        | >= 9      | `npm -v`               |

---

## Installation

### 1. Clone the Repository

```bash
git clone <your-repo-url> inovant
cd inovant
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node.js Dependencies

```bash
npm install
```

### 4. Environment Setup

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

### 5. Create the Database

Create the MySQL database manually:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS inovant;"
```

### 6. Set Up the Database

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
- Seed a default user (ID: 1, Email: `test@example.com`)

---

### 7. Storage Link (Required for Product Images)

```bash
php artisan storage:link
```

This creates a symbolic link from `public/storage` → `storage/app/public` so uploaded product images are accessible via the web.

### 8. Build Frontend Assets

```bash
npm run build
```

---

## Running the Application

### Quick Start (Recommended)

Run everything at once (server + queue + logs + Vite):

```bash
composer dev
```

### Manual Start

If you prefer to run services individually:

```bash
# Terminal 1 — Laravel server
php artisan serve

# Terminal 2 — Vite dev server (for frontend assets)
npm run dev
```

The application will be available at: **http://127.0.0.1:8000**

---

## Project Structure

```
inovant/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/                    # API Controllers
│   │   │   │   ├── BaseController.php  # Shared response helpers
│   │   │   │   ├── ProductController.php
│   │   │   │   ├── CartController.php
│   │   │   │   └── OrderController.php
│   │   │   ├── ProductController.php   # Admin panel controller
│   │   │   ├── CartController.php      # Admin panel controller
│   │   │   └── OrderController.php     # Admin panel controller
│   │   └── Requests/
│   │       ├── ProductStoreRequest.php
│   │       └── ProductUpdateRequest.php
│   └── Models/
│       ├── User.php
│       ├── Product.php
│       ├── ProductImage.php
│       ├── Cart.php
│       ├── Order.php
│       └── OrderItem.php
├── database/
│   ├── inovant.sql                     # Full database dump
│   ├── migrations/                     # Schema migration files
│   └── seeders/
│       └── DatabaseSeeder.php          # Default user seeder
├── routes/
│   ├── api.php                         # API routes (no auth)
│   └── web.php                         # Admin panel routes
├── postman_collection.json             # Postman collection
└── README.md
```

---

## API Documentation

**Base URL:** `http://127.0.0.1:8000/api`

All API responses follow this format:

```json
// Success
{
  "success": true,
  "message": "Description of the result.",
  "data": { ... }
}

// Error
{
  "success": false,
  "message": "Error description."
}
```

---

### Products API

| Method   | Endpoint               | Description               |
|----------|------------------------|---------------------------|
| `GET`    | `/api/products`        | List all products         |
| `POST`   | `/api/products`        | Create a new product      |
| `GET`    | `/api/products/{id}`   | Get a single product      |
| `PUT`    | `/api/products/{id}`   | Update a product          |
| `DELETE` | `/api/products/{id}`   | Delete a product          |

#### Create Product

```
POST /api/products
Content-Type: multipart/form-data
```

| Field      | Type     | Required | Description                  |
|------------|----------|----------|------------------------------|
| `name`     | string   | Yes      | Product name (max 255 chars) |
| `price`    | numeric  | Yes      | Product price                |
| `images[]` | file(s)  | Yes      | Image files (jpeg, png, jpg) |

#### Update Product

```
POST /api/products/{id}   (with _method=PUT)
Content-Type: multipart/form-data
```

| Field      | Type     | Required | Description                  |
|------------|----------|----------|------------------------------|
| `name`     | string   | No       | Product name                 |
| `price`    | numeric  | No       | Product price                |
| `images[]` | file(s)  | No       | New image files to add       |

---

### Cart API

> All cart operations use `user_id = 1` automatically.

| Method   | Endpoint               | Description                          |
|----------|------------------------|--------------------------------------|
| `GET`    | `/api/cart`            | List cart items with total            |
| `POST`   | `/api/cart`            | Add product to cart                   |
| `PUT`    | `/api/cart/{id}`       | Update cart item quantity             |
| `DELETE` | `/api/cart/{id}`       | Remove item from cart                 |
| `DELETE` | `/api/cart/clear`      | Clear entire cart                     |

#### Add to Cart

```
POST /api/cart
Content-Type: application/json
```

```json
{
  "product_id": 9,
  "quantity": 2
}
```

| Field        | Type    | Required | Description                        |
|--------------|---------|----------|------------------------------------|
| `product_id` | integer | Yes      | Must exist in products table       |
| `quantity`   | integer | No       | Defaults to 1 if not provided      |

#### Update Cart Item

```
PUT /api/cart/{id}
Content-Type: application/json
```

```json
{
  "quantity": 5
}
```

---

### Orders API

> All order operations use `user_id = 1` automatically.

| Method | Endpoint               | Description                          |
|--------|------------------------|--------------------------------------|
| `GET`  | `/api/orders`          | List all orders                      |
| `POST` | `/api/orders`          | Place an order from cart items        |
| `GET`  | `/api/orders/{id}`     | View order details                   |

#### Place Order

```
POST /api/orders
Content-Type: application/json
```

```json
{
  "shipping_address": "123 Main St, City, Country",
  "notes": "Please deliver before 5 PM"
}
```

| Field              | Type   | Required | Description                      |
|--------------------|--------|----------|----------------------------------|
| `shipping_address` | string | No       | Shipping address (max 500 chars) |
| `notes`            | string | No       | Order notes (max 1000 chars)     |

> **Note:** The order is created from all items currently in the cart. The cart is cleared after placing the order. If the cart is empty, a `422` error is returned.

---

## Admin Panel

The web admin panel is accessible at **http://127.0.0.1:8000** and provides DataTable-powered views for:

| Page          | URL                | Description                                  |
|---------------|--------------------|----------------------------------------------|
| Products      | `/products`        | CRUD operations with image management        |
| Carts         | `/carts`           | View and delete cart items                   |
| Orders        | `/orders`          | View orders, order details, update status    |

---

## Postman Collection

A ready-to-use Postman collection is included at the root of the project:

📄 **`postman_collection.json`**

### How to Import

1. Open **Postman**
2. Click **Import** (top-left)
3. Drag & drop the `postman_collection.json` file, or click **Upload Files** and select it
4. The collection **"Inovant API"** will appear in your sidebar
5. Make sure your Laravel server is running on `http://127.0.0.1:8000`
6. Start testing! 🚀

The collection includes all API endpoints organized into folders:
- **Products** — Full CRUD
- **Cart** — Add, list, update, delete, clear
- **Orders** — List, place order, view order

---

## Troubleshooting

### Common Issues

| Problem | Solution |
|---------|----------|
| `SQLSTATE[HY000] [1049] Unknown database 'inovant'` | Create the database: `mysql -u root -e "CREATE DATABASE inovant;"` |
| `The stream or file storage/logs/laravel.log could not be opened` | Run `chmod -R 775 storage bootstrap/cache` (Linux/Mac) |
| Product images not showing | Run `php artisan storage:link` |
| Vite manifest not found | Run `npm run build` or `npm run dev` |
| `Class not found` errors | Run `composer dump-autoload` |
| Cart/Order API returns 500 | Ensure user with `id=1` exists. Run `php artisan db:seed` |

### Resetting the Database

```bash
# Option 1: Re-import the SQL dump
mysql -u root inovant < database/inovant.sql

# Option 2: Fresh migration with seeder
php artisan migrate:fresh --seed
```

---

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2+
- **Database:** MySQL 8.0+
- **Frontend:** Blade templates, Vite, DataTables (Yajra)
- **API:** RESTful JSON API
- **Package Manager:** Composer, npm

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
