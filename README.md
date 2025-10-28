# Mini VAT System

A Laravel-based VAT management system for tracking products, purchases, sales, and returns.

## Features

- Product management with VAT rates
- Purchase and sales tracking
- Return management
- Dashboard with statistics
- Reports and exports
- User roles (Admin, Report Viewer)

## Installation

1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env` and configure your database
4. Run `php artisan migrate`
5. Run `php artisan db:seed` to seed sample data
6. Run `php artisan serve`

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
