# Todo App

A task management application built with Laravel 12 and Bootstrap 5.

## Features

- Create, update, and delete tasks
- Organize tasks by categories
- Mark tasks as pending or completed
- Set and track due dates
- Filter tasks by status, category, and date
- Dashboard with task statistics
- Responsive design

## Requirements

- PHP 8.2+
- MySQL 8.0+
- Composer
- Git

## Installation

1. Clone the repository:
```bash
git clone https://github.com/yourusername/todo-app.git
cd todo-app
```

2. Install dependencies:
```bash
composer install
```

3. Setup environment:
```bash
cp .env.example .env
php artisan key:generate
```

4. Configure database in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=todo_app
DB_USERNAME=root
DB_PASSWORD=
```

5. Create database:
```bash
mysql -u root -e "CREATE DATABASE todo_app;"
```

6. Run migrations and seed sample data:
```bash
php artisan migrate --seed
```

7. Start the server:
```bash
php artisan serve
```

Visit http://localhost:8000 | Login: test@example.com / password

## Usage

Creating a task:
1. Click "Create New Task"
2. Enter title, description, category, and due date
3. Click "Create Task"

Managing tasks:
- Click "Complete" to mark as done
- Click "Edit" to update details
- Click "Delete" to remove

Filtering:
Use the filter card to search by status, category, or due date

## Technologies

- Laravel 12
- MySQL 8.0+
- Bootstrap 5
- PHP 8.2+
- Blade Templates

## File Structure

```
app/Http/Controllers/ - Request handlers
app/Models/ - Data models (Task, Category, User)
database/migrations/ - Database tables
database/seeders/ - Sample data
resources/views/ - HTML templates
resources/css/ - Styling
routes/web.php - Application routes
```

## License

MIT License
