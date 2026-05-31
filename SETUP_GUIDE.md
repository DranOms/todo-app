# Laravel Task Management System - Complete Setup Guide

## 📋 Project Overview
A complete Laravel Task Management System built with Laravel 12 following MVC architecture. Users can manage tasks and organize them into categories.

---

## 🎯 Artisan Commands Executed

```bash
# Create Task Model with Migration
php artisan make:model Task -m

# Create Controllers
php artisan make:controller TaskController
php artisan make:controller CategoryController

# Create Authorization Policy
php artisan make:policy TaskPolicy --model=Task

# Run Migrations
php artisan migrate
```

---

## 📁 Project Structure

```
app/
├── Http/
│   └── Controllers/
│       ├── TaskController.php      ✓ Task management (CRUD + toggle status)
│       └── CategoryController.php  ✓ Category management (CRUD)
├── Models/
│   ├── User.php                    ✓ Updated with tasks() relationship
│   ├── Task.php                    ✓ Created with relationships
│   └── Category.php                ✓ Updated with relationships
├── Policies/
│   └── TaskPolicy.php              ✓ Authorization for tasks
└── Providers/
    └── AppServiceProvider.php      ✓ Registered TaskPolicy

database/
├── migrations/
│   ├── 2026_05_31_071253_create_categories_table.php  ✓ Categories table
│   └── 2026_05_31_071633_create_tasks_table.php       ✓ Tasks table (with relationships)

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php           ✓ Main layout template
    ├── tasks/
    │   ├── index.blade.php         ✓ Dashboard (list all tasks)
    │   ├── create.blade.php        ✓ Create task form
    │   └── edit.blade.php          ✓ Edit task form
    └── categories/
        ├── index.blade.php         ✓ List categories
        ├── create.blade.php        ✓ Create category form
        └── edit.blade.php          ✓ Edit category form

routes/
└── web.php                         ✓ Updated with all routes
```

---

## 🔌 Database Schema

### Categories Table
```sql
CREATE TABLE categories (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT NULLABLE,
    timestamps
);
```

### Tasks Table
```sql
CREATE TABLE tasks (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL (FK: users),
    category_id BIGINT NULLABLE (FK: categories),
    title VARCHAR(255) NOT NULL,
    description TEXT NULLABLE,
    is_completed BOOLEAN DEFAULT FALSE,
    due_date DATETIME NULLABLE,
    timestamps
);
```

---

## 📌 Model Relationships

### User Model
```php
// One user has many tasks
public function tasks(): HasMany
{
    return $this->hasMany(Task::class);
}
```

### Category Model
```php
// One category has many tasks
public function tasks(): HasMany
{
    return $this->hasMany(Task::class);
}
```

### Task Model
```php
// Task belongs to a user
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

// Task belongs to a category (optional)
public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}
```

---

## 🛣️ Route Definitions

### Task Routes (Protected - Requires Authentication)

| Method | Route | Name | Description |
|--------|-------|------|-------------|
| GET | `/tasks` | `tasks.index` | Dashboard - List all tasks |
| GET | `/tasks/create` | `tasks.create` | Show create task form |
| POST | `/tasks` | `tasks.store` | Store new task |
| GET | `/tasks/{task}/edit` | `tasks.edit` | Show edit task form |
| PUT | `/tasks/{task}` | `tasks.update` | Update task |
| PATCH | `/tasks/{task}/toggle` | `tasks.toggle` | Toggle task completion status |
| DELETE | `/tasks/{task}` | `tasks.destroy` | Delete task |

### Category Routes (Protected - Requires Authentication)

| Method | Route | Name | Description |
|--------|-------|------|-------------|
| GET | `/categories` | `categories.index` | List all categories |
| GET | `/categories/create` | `categories.create` | Show create category form |
| POST | `/categories` | `categories.store` | Store new category |
| GET | `/categories/{category}/edit` | `categories.edit` | Show edit category form |
| PUT | `/categories/{category}` | `categories.update` | Update category |
| DELETE | `/categories/{category}` | `categories.destroy` | Delete category |

---

## 🎛️ Controller Methods

### TaskController

1. **index()** - Display dashboard with task statistics
   - Shows total, completed, and pending task counts
   - Displays all user tasks with category info

2. **create()** - Show create task form
   - Loads all categories for dropdown selection

3. **store()** - Create new task
   - Validates: title (required), description, category_id, due_date
   - Associates task with authenticated user

4. **edit()** - Show edit task form
   - Checks authorization (user must own task)

5. **update()** - Update task
   - Validates and updates task fields
   - Checks authorization

6. **toggle()** - Toggle task completion status
   - Flips `is_completed` boolean
   - Checks authorization

7. **destroy()** - Delete task
   - Removes task from database
   - Checks authorization

### CategoryController

1. **index()** - List all categories with task counts
   - Shows categories and number of tasks in each

2. **create()** - Show create category form

3. **store()** - Create new category
   - Validates: name (required, unique), description

4. **edit()** - Show edit category form

5. **update()** - Update category
   - Validates: name (unique), description

6. **destroy()** - Delete category
   - Prevents deletion if category has tasks

---

## 🔒 Authorization & Security

### TaskPolicy
- **view()**: User must own the task
- **create()**: Any authenticated user
- **update()**: User must own the task
- **delete()**: User must own the task

All routes are wrapped in `middleware(['auth'])` to ensure only authenticated users can access them.

---

## ✨ Features Implemented

✅ **Task Management**
- Create, read, update, delete tasks
- Toggle task completion status
- Assign tasks to categories
- Set due dates for tasks
- View task descriptions

✅ **Category Management**
- Create, read, update, delete categories
- Prevent deletion of categories with tasks
- View task count per category

✅ **Dashboard**
- Overview of task statistics (total, completed, pending)
- List all user's tasks
- Quick access to create new task
- Display task completion status

✅ **Security**
- Authentication required for all protected routes
- Authorization checks using policies
- Users can only modify their own tasks
- CSRF protection on all forms

✅ **UI/UX**
- Responsive design with Tailwind CSS
- Consistent navigation layout
- Status badges for task completion
- Category badges for task organization
- Modal confirmations for deletions
- Form validation with error messages

---

## 🚀 Getting Started

### Prerequisites
- PHP 8.2+
- Laravel 12
- Composer
- MySQL database

### Steps to Run

1. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Set up environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Configure database** in `.env`
   ```env
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=todo_app
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Run migrations**
   ```bash
   php artisan migrate
   ```

5. **Create sample user** (optional)
   ```bash
   php artisan tinker
   # In tinker:
   # User::factory()->create(['email' => 'test@example.com', 'password' => Hash::make('password')])
   ```

6. **Start development server**
   ```bash
   php artisan serve
   npm run dev
   ```

7. **Access the application**
   - Navigate to: `http://localhost:8000`
   - Login with your credentials
   - Start managing tasks!

---

## 📝 Usage Examples

### Create a Task
1. Click "New Task" button on dashboard
2. Fill in title, description (optional), category, and due date
3. Click "Create Task"

### Toggle Task Status
- Click "Pending" or "Completed" button on any task to change its status

### Manage Categories
1. Navigate to "Categories" menu
2. Create, edit, or delete categories as needed
3. Categories can be assigned to tasks for better organization

### Delete a Task
- Click "Delete" button on any task
- Confirm the deletion when prompted

---

## 🔧 Customization

### Add More Fields to Task
1. Create migration: `php artisan make:migration add_fields_to_tasks`
2. Add fields to migration
3. Update Task model fillable array
4. Update views to include new fields

### Add Email Notifications
1. Create mailable: `php artisan make:mail TaskCreated`
2. Send in TaskController store method
3. Queue notifications for better performance

### Add Searching/Filtering
1. Add `whereSearch()` query scope to Task model
2. Update controller index method
3. Add search input to views

---

## 🐛 Troubleshooting

**Tasks not showing in dashboard?**
- Verify user is logged in: `auth()->user()` should not be null
- Check database has user and tasks with correct user_id

**Category assignment not working?**
- Verify category exists in database
- Check category_id in tasks table is nullable

**Delete category showing error?**
- System prevents deletion if tasks are assigned
- Delete or reassign tasks first, then delete category

---

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Laravel Authorization (Policies)](https://laravel.com/docs/authorization#policies)
- [Tailwind CSS](https://tailwindcss.com)

---

**Project created on:** May 31, 2026
**Laravel Version:** 12
**PHP Version:** 8.2+
