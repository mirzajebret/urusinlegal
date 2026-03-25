<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# Urusin Legal App

A modern legal services platform built with Laravel, Livewire, Alpine.js, TailwindCSS, and DaisyUI.

## Installation

1. Clone the repository
2. Install dependencies:
   ```bash
   composer install
   npm install
   ```
3. Set up environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Configure database in `.env`
5. Run migrations and seeders:
   ```bash
   php artisan migrate:fresh --seed
   ```
6. Start development server:
   ```bash
   php artisan serve
   npm run dev
   ```

## Admin User Management

### Default Admin Credentials (After Seeding)
- **Email:** `admin@urusinlegal.com`
- **Password:** `password`

### Creating Admin Users

#### Interactive Mode (Recommended)
```bash
php artisan make:admin
```
This will prompt you for name, email, and password.

#### Direct Mode
```bash
php artisan make:admin --name="Admin User" --email="admin@example.com" --password="yourpassword"
```

#### Quick Setup (uses default password "password")
```bash
php artisan make:admin --name="Admin" --email="admin@urusinlegal.com"
```

#### List All Admin Users
```bash
php artisan make:admin --list
```

### First-Time Setup (Without Seeding)

If you prefer not to use seeders, create your first admin user:

```bash
# Run only migrations (no seeders)
php artisan migrate:fresh

# Create your admin user
php artisan make:admin --name="Your Name" --email="your@email.com" --password="yourpassword"
```

## Features

### Admin Dashboard
- **User Management**: Create, edit, delete users and manage admin privileges
- **Content Management**: 
  - Categories with descriptions
  - Posts with SEO fields
  - Rich text editor
- **Settings Management**:
  - Site configuration (name, description, timezone)
  - Logo and branding uploads
  - Contact information
  - Content display preferences
  - Import/Export functionality
- **Service Management**:
  - Service categories and pages
  - Service plans with pricing
  - FAQ management
  - Requirements tracking

### Public Features
- Service showcase with pricing
- Blog/articles system
- Contact forms
- SEO optimized pages

## Technology Stack

- **Backend**: Laravel 12.x with PHP 8.2+
- **Frontend**: Livewire 4.x, Alpine.js
- **Styling**: TailwindCSS 4.x, DaisyUI 5.x
- **Database**: MySQL
- **Testing**: Pest
- **Asset Bundling**: Vite

## Architecture

- **TALL Stack**: Laravel + Livewire + Alpine.js + TailwindCSS
- **Actions & Services**: Business logic extracted from controllers
- **Form Requests**: Validation handled by dedicated request classes
- **Policies**: Authorization managed through policy classes
- **Factories & Seeders**: Database population and testing data

## Testing

Run the test suite:
```bash
php artisan test
```

Run specific test groups:
```bash
php artisan test --filter="Admin"
php artisan test --filter="Settings"
```

## Deployment

1. Set production environment variables
2. Install dependencies:
   ```bash
   composer install --optimize-autoloader --no-dev
   npm install && npm run build
   ```
3. Run migrations:
   ```bash
   php artisan migrate --force
   ```
4. Create admin user:
   ```bash
   php artisan make:admin
   ```
5. Optimize application:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

## Contributing

This project follows the TALL Stack conventions and uses:
- PSR-12 coding standards
- Strict typing declarations
- SOLID principles
- Comprehensive testing with Pest

## License

This project is licensed under the MIT License.
