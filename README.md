
# Task Manager

A simple Laravel task management application.
- Demo: http://coalition-task-manager.furkanadiguzel.com/
- Repo: https://github.com/furkan-adiguzel/coalition-task-manager

## Features
- Create tasks
- Edit tasks
- Delete tasks
- Reorder tasks with drag and drop
- Automatic priority update after reorder
- Filter tasks by project

## Requirements

- PHP 8.3+
- Composer
- MySQL
- Laravel 12

## Setup

Clone the project and install dependencies:

```bash
composer install
```

Copy the environment file:
```bash
cp .env.example .env
```

Update your database credentials in .env:
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

Generate the application key:
```bash
php artisan key:generate
```

Run migrations and seeders:
```bash
php artisan migrate --seed
```

Start the local server:
```bash
php artisan serve
```

Open in browser:

http://127.0.0.1:8000/tasks

## Running Tests
```bash
php artisan test
```

## Deployment

On the server, run:
```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force --seed
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Make sure:

PHP 8.3+ is installed
MySQL is configured
The web server points to the public directory
The .env file is properly configured
Notes
Tasks are ordered by priority
Drag and drop automatically rewrites priorities from top to bottom
Tasks can be filtered by project

© Furkan Adıgüzel https://furkanadiguzel.com - https://adisoft.com.tr
