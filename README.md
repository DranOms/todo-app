# Laravel Task Management System

A modern, feature-rich task management application built with Laravel 12, Bootstrap 5, and MySQL. Organize your tasks efficiently with categories, due dates, status tracking, and advanced filtering capabilities.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-00758F?style=flat-square&logo=mysql)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## 📋 Table of Contents

- [Project Overview](#project-overview)
- [Features](#features)
- [Installation](#installation)
- [Configuration](#configuration)
- [Database Schema](#database-schema)
- [Usage](#usage)
- [Technologies Used](#technologies-used)
- [Project Structure](#project-structure)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)
- [License](#license)

---

## 🎯 Project Overview

The **Laravel Task Management System** is a comprehensive web application designed to help users organize, track, and manage their daily tasks effectively. Whether you're managing work projects, personal goals, or study schedules, this system provides an intuitive interface to keep you productive.

Built with modern web technologies and best practices, the application emphasizes:
- **User-friendly Interface** - Clean, intuitive Bootstrap 5 design
- **Data Integrity** - Proper database relationships and validation
- **Security** - Built-in Laravel authentication and authorization
- **Performance** - Optimized queries with Eloquent ORM
- **Scalability** - RESTful architecture ready for future enhancements

---

## ✨ Features

### Core Task Management
- ✅ **Task CRUD Operations** - Create, read, update, and delete tasks
- ✅ **Category Organization** - Organize tasks into predefined categories (Work, Personal, Study, Health, Others)
- ✅ **Status Tracking** - Toggle between pending and completed statuses
- ✅ **Due Dates** - Set and track task deadlines with overdue detection
- ✅ **Task Descriptions** - Add detailed descriptions to tasks

### Advanced Functionality
- 🔍 **Advanced Filtering** - Filter tasks by:
  - **Status** (All, Pending, Completed)
  - **Category** (Multi-category support)
  - **Due Date** (Specific date filtering)
- 📊 **Dashboard Statistics** - View total, pending, and completed task counts
- 🎨 **Professional UI** - Bootstrap 5 responsive design with Bootstrap Icons
- ⚡ **Flash Notifications** - Real-time success/error alerts
- ✔️ **Form Validation** - Comprehensive validation with custom error messages

### User Experience
- 📱 **Responsive Design** - Works seamlessly on desktop, tablet, and mobile
- 🎯 **Overdue Detection** - Visual indicators for overdue tasks (red borders)
- ⏰ **Task Priority Indicators** - Days remaining badges for upcoming tasks
- 🔄 **Quick Actions** - One-click status toggle and delete operations
- 💾 **Data Persistence** - Secure session flash messages

---

## 🚀 Installation

### Prerequisites
Before you begin, ensure you have the following installed on your system:
- **PHP** 8.2 or higher
- **MySQL** 8.0 or higher
- **Composer** (latest version)
- **Node.js** (optional, for asset compilation)
- **Git** (for cloning the repository)

### Step-by-Step Installation

#### 1. Clone the Repository
```bash
git clone https://github.com/yourusername/todo-app.git
cd todo-app
```

#### 2. Install PHP Dependencies
```bash
composer install
```

#### 3. Create Environment Configuration
```bash
cp .env.example .env
```

#### 4. Generate Application Key
```bash
php artisan key:generate
```

#### 5. Configure Database
Edit the `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_app
DB_USERNAME=root
DB_PASSWORD=
```

Create the database:
```bash
mysql -u root -e "CREATE DATABASE todo_app;"
```

#### 6. Run Database Migrations
```bash
php artisan migrate
```

#### 7. Seed the Database (Optional)
```bash
php artisan db:seed
```

Sample data created:
- **1 Test User** - Email: `test@example.com` | Password: `password`
- **5 Categories** - Work, Personal, Study, Health, Others
- **6 Sample Tasks** - Various tasks with different statuses

#### 8. Start the Development Server
```bash
php artisan serve
```

Visit `http://localhost:8000`

---

## ⚙️ Configuration

### Environment Variables

Key `.env` configuration:

```env
APP_NAME="Todo App"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_app
DB_USERNAME=root
DB_PASSWORD=
```

### Database Setup

#### Fresh Migration with Seed
```bash
php artisan migrate:fresh --seed
```

#### Rollback Migrations
```bash
php artisan migrate:rollback
```

---

## 🗄️ Database Schema

### Table Relationships

```
┌─────────────────┐
│     users       │
├─────────────────┤
│ id (PK)         │
│ name            │
│ email           │
│ password        │
│ created_at      │
│ updated_at      │
└────────┬────────┘
         │ 1
         │ (hasMany)
         │
    ┌────▼──────────┐         ┌──────────────────┐
    │     tasks      │         │   categories     │
    ├────────────────┤         ├──────────────────┤
    │ id (PK)        │────────▶│ id (PK)          │
    │ user_id (FK)   │    N    │ name             │
    │ category_id(FK)├──────┐  │ description      │
    │ title          │      │  │ created_at       │
    │ description    │      │  │ updated_at       │
    │ is_completed   │      │  └──────────────────┘
    │ due_date       │      │
    │ created_at     │      │ N (belongsTo)
    │ updated_at     │      │
    └────────────────┘      │
                            │
                     ON DELETE: SET NULL
```

### Categories Table
```sql
CREATE TABLE categories (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

**Purpose:** Stores task categories for organization

**Sample Data:**
- Work
- Personal
- Study
- Health
- Others

### Tasks Table
```sql
CREATE TABLE tasks (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    category_id BIGINT UNSIGNED,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    is_completed BOOLEAN DEFAULT FALSE,
    due_date DATETIME,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);
```

**Key Relationships:**
- **user_id** → Links task to user (CASCADE delete - removes tasks when user deleted)
- **category_id** → Links task to category (SET NULL - keeps task, clears category on category delete)
- **is_completed** → Boolean status tracking
- **due_date** → DateTime for deadline tracking

---

## 📖 Usage

### Accessing the Application

1. Start server: `php artisan serve`
2. Open `http://localhost:8000`
3. Login: `test@example.com` / `password`

### Creating a Task

1. Click **"Create New Task"** button
2. Fill form:
   - **Title** (Required, 3-255 chars)
   - **Description** (Optional, max 1000 chars)
   - **Category** (Required)
   - **Due Date** (Required, today or later)
3. Click **"Create Task"**

### Managing Tasks

- **Complete**: Click "Complete" button → Task moves to completed section
- **Reopen**: Click "Reopen" button → Task returns to pending section
- **Delete**: Click "Delete" button → Confirm to remove permanently

### Filtering Tasks

#### By Status
- All Tasks, Pending, Completed

#### By Category
- Select category from dropdown

#### By Due Date
- Choose specific date

#### Clear Filters
- Click "Reset" button

### Direct URL Filtering
```
/tasks?status=pending
/tasks?status=completed
/tasks?category=1
/tasks?due_date=2026-05-31
/tasks?status=pending&category=1&due_date=2026-05-31
```

---

## 🛠️ Technologies Used

### Backend
- **Laravel 12** - Modern PHP framework
- **PHP 8.2+** - Server-side programming
- **Composer** - PHP dependency manager

### Database
- **MySQL 8.0+** - Relational database
- **Laravel Migrations** - Schema versioning

### Frontend
- **Bootstrap 5** - Responsive CSS framework
- **Bootstrap Icons** - Professional icon library
- **Blade Templating** - Laravel template engine
- **JavaScript** - Dynamic filtering

### Security
- **Laravel Authentication** - User authentication
- **Form Requests** - Validation rules
- **Authorization Policies** - Ownership verification
- **CSRF Protection** - Security tokens
- **Bcrypt Hashing** - Password encryption

---

## 📁 Project Structure

```
todo-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/TaskController.php
│   │   ├── Requests/StoreTaskRequest.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Task.php
│   │   └── Category.php
│   ├── Policies/TaskPolicy.php
│   └── Providers/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── resources/
│   ├── views/
│   │   ├── components/alerts.blade.php
│   │   ├── layouts/app.blade.php
│   │   └── tasks/
│   │       ├── index.blade.php
│   │       ├── create.blade.php
│   │       └── edit.blade.php
│   ├── css/ and js/
├── routes/web.php
├── config/
├── storage/
├── public/
├── .env.example
├── composer.json
└── README.md
```

---

## 🔧 Troubleshooting

### Common Issues

**"No application encryption key has been specified"**
```bash
php artisan key:generate
```

**Database connection error**
```bash
mysql -u root -e "CREATE DATABASE todo_app;"
php artisan migrate
```

**"Class 'PDO' not found"**
Enable PDO in `php.ini`:
```ini
extension=pdo_mysql
```

**Check error logs**
```bash
tail -f storage/logs/laravel.log
```

**Fresh database reset**
```bash
php artisan migrate:fresh --seed
```

---

## 🤝 Contributing

Contributions welcome! Please follow these steps:

1. Fork the repository
2. Create feature branch: `git checkout -b feature/YourFeature`
3. Commit changes: `git commit -m 'Add YourFeature'`
4. Push branch: `git push origin feature/YourFeature`
5. Open Pull Request

---

## 📝 License

This project is open-source software licensed under the [MIT license](LICENSE).

---

## 📞 Support

For issues or questions:
- Open an issue on GitHub
- Check existing documentation
- Review Laravel docs

---

**Built with ❤️ using Laravel 12**

Last Updated: May 31, 2026
