# SneakPeak - Shoe E-Commerce Application

A full-stack shoe e-commerce web application built with Laravel 13, MySQL, Nginx, and Docker.

- **Backend:** PHP 8.3, Laravel 13
- **Frontend:** Blade Templates, Tailwind CSS
- **Database:** MySQL 8.0
- **Cache/Session:** Redis
- **Web Server:** Nginx
- **Containerization:** Docker & Docker Compose

---

## Requirements

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) with WSL2 integration enabled
- Git

---

## Database

Database: **MySQL 8.0**

A SQL backup is included at the root of the project: `database.sql`

---

## Installation & Setup

### 1. Clone the repository

```bash
git clone (https://sokmey230@github.com/sokmey230/Shoe-Ecommerce.git)
cd sneakpeak-laravel
```

### 2. Copy environment file

```bash
cp src/.env.example src/.env
```

### 3. Configure `src/.env`

```env
APP_NAME=SneakPeak
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=shoe_ecommerce
DB_USERNAME=sneakpeak
DB_PASSWORD=secret

CACHE_DRIVER=redis
SESSION_DRIVER=redis
REDIS_HOST=redis
REDIS_PORT=6379
```

### 4. Start Docker containers

```bash
docker compose up -d
```

This starts 4 containers:

| Container          | Role             | Port |
|--------------------|------------------|------|
| sneakpeak_app      | PHP-FPM (Laravel)| 9000 |
| sneakpeak_nginx    | Web server       | 8000 |
| sneakpeak_mysql    | MySQL database   | 3307 |
| sneakpeak_redis    | Redis cache      | 6379 |

### 5. Install PHP dependencies

```bash
docker compose exec app composer install
```

### 6. Generate application key

```bash
docker compose exec app php artisan key:generate
```

### 7. Run migrations and seeders

```bash
docker compose exec app php artisan migrate --seed
```

### 8. Import database backup (optional, if skipping migrations)

```bash
docker compose exec mysql mysql -u sneakpeak -psecret shoe_ecommerce < database.sql
```

### 9. Set permissions

```bash
docker compose exec app chown -R www-data:www-data /var/www/storage
docker compose exec app mkdir -p /var/www/public/uploads
docker compose exec app chown -R www-data:www-data /var/www/public/uploads
```

---

## Running the Application

Open your browser and visit: http://localhost:8000

### Default Admin Account

| Field    | Value               |
|----------|---------------------|
| Email    | test2@gmail.com |
| Password | 123456           |
<!-- | Role     | admin               |  admin role will be see in profile list -->

---

## Stopping the Application

```bash
# Stop containers
docker compose down

# Stop and remove all data
docker compose down -v
```

---

## Project Structure

├── docker/
│   ├── nginx/              # Nginx configuration
│   ├── mysql/              # MySQL init script
│   └── php/                # PHP Dockerfile
├── src/                    # Laravel application
│   ├── app/
│   │   ├── Http/Controllers/
│   │   └── Models/
│   ├── resources/views/    # Blade templates
│   ├── routes/web.php
│   └── public/uploads/     # Uploaded product images
├── database.sql            # Database backup
└── docker-compose.yml

---

## Features

- Product catalog with search, filter, and sort
- Product detail with size selection and add to cart
- Shopping cart with quantity management
- Checkout with shipping info and payment method
- Order history for customers
- Admin dashboard — manage products and orders
- Role-based access control (admin / customer)
- Responsive dark theme UI
