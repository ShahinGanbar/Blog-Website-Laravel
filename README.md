# Laravel Blog Project

This is a Laravel-based blog application designed to demonstrate the use of Laravel's powerful features, including routing, controllers, models, and database migrations.

## Features

- **User Management**: Create, update, and manage users.
- **Blog Management**: Create, edit, and delete blog posts.
- **Category Management**: Assign categories to blog posts.
- **RESTful API**: Expose endpoints for blog and category management.
- **Blade Templates**: Use Laravel's Blade templating engine for dynamic views.
- **Database Migrations**: Manage database schema changes with migrations.
- **Testing**: Unit and feature tests for application reliability.

## Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and npm
- SQLite (or any other database supported by Laravel)

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/ShahinGanbar/Blog-Website-Laravel.git
   cd our-blog
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install JavaScript dependencies:
   ```bash
   npm install
   ```

4. Copy the `.env` file:
   ```bash
   cp .env.example .env
   ```

5. Generate the application key:
   ```bash
   php artisan key:generate
   ```

6. Set up the database:
   - Update the `.env` file with your database credentials.
   - Run migrations:
     ```bash
     php artisan migrate
     ```

7. Seed the database (optional):
   ```bash
   php artisan db:seed
   ```

8. Start the development server:
   ```bash
   php artisan serve
   ```

9. Start the Vite development server:
   ```bash
   npm run dev
   ```

## Testing

Run the test suite using PHPUnit:
```bash
php artisan test
```

## Deployment

For production, ensure you:
- Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`.
- Run `php artisan config:cache` and `php artisan route:cache`.
- Use a proper web server like Nginx or Apache.

## License

This project is open-sourced software licensed under