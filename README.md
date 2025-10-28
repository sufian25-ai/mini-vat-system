# Mini VAT System

A Laravel-based VAT management system for tracking products, purchases, sales, and returns.

## Features

- Product management with VAT rates
- Purchase and sales tracking
- Return management
- Dashboard with statistics
- Reports and exports
- User roles (Admin, Report Viewer)


## 🧩 Installation
```bash
git clone https://github.com/sufian25-ai/mini-vat-system.git
cd mini-vat-system
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```
Visit → http://127.0.0.1:8000

## Usage

- Access the application at `http://localhost:8000`
- Root URL redirects to login page
- After login, users are redirected to dashboard

## Default Users

- **Admin**: admin@example.com / admin123
- **Report Viewer**: viewer@example.com / viewer123

## Technologies

- Laravel 12
- MySQL
- Bootstrap 5
- Font Awesome
