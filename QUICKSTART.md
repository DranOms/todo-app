# Quick Start Guide - Task Management System

## 🚀 Quick Setup

### 1. Configure Environment
```bash
# Copy environment file
copy .env.example .env

# Generate app key (if not already done)
php artisan key:generate

# Configure database in .env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_app
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Run Migrations & Seed Data
```bash
# Fresh migration with sample data
php artisan migrate:fresh --seed

# OR just migrate (without seeding)
php artisan migrate
```

### 3. Start Development Server
```bash
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Start Vite dev server (for hot reload)
npm run dev
```

### 4. Access Application
```
URL: http://localhost:8000
```

---

## 👤 Test Credentials

After running `php artisan migrate:fresh --seed`, use these credentials:

| Field | Value |
|-------|-------|
| **Email** | test@example.com |
| **Password** | password |

---

## 📊 Sample Data Included

### Categories (5)
- ✅ Work
- ✅ Personal
- ✅ Shopping
- ✅ Health
- ✅ Learning

### Sample Tasks (6)
- Complete project documentation (Work)
- Buy groceries (Shopping)
- Morning run (Health)
- Learn Laravel middleware (Learning)
- Call dentist for appointment (Personal) - ✓ Completed
- Code review for team (Work)

---

## 📁 Key Files

| File | Purpose |
|------|---------|
| `app/Models/Task.php` | Task model with relationships |
| `app/Models/Category.php` | Category model |
| `app/Http/Controllers/TaskController.php` | Task CRUD & toggle |
| `app/Http/Controllers/CategoryController.php` | Category CRUD |
| `database/migrations/*` | Database schema |
| `database/seeders/*` | Sample data |
| `routes/web.php` | Route definitions |
| `resources/views/tasks/*` | Task views |
| `resources/views/categories/*` | Category views |

---

## 🛣️ Available Routes

### Public
- `GET /` - Welcome page

### Protected (Require Auth)
**Tasks**
- `GET /tasks` - Dashboard
- `GET /tasks/create` - New task form
- `POST /tasks` - Create task
- `GET /tasks/{id}/edit` - Edit form
- `PUT /tasks/{id}` - Update task
- `PATCH /tasks/{id}/toggle` - Toggle completion
- `DELETE /tasks/{id}` - Delete task

**Categories**
- `GET /categories` - List categories
- `GET /categories/create` - New category form
- `POST /categories` - Create category
- `GET /categories/{id}/edit` - Edit form
- `PUT /categories/{id}` - Update category
- `DELETE /categories/{id}` - Delete category

---

## 🔑 Database Schema

### Users Table
```sql
id, name, email, email_verified_at, password, remember_token, created_at, updated_at
```

### Categories Table
```sql
id, name, description, created_at, updated_at
```

### Tasks Table
```sql
id, user_id (FK), category_id (FK), title, description, is_completed, due_date, created_at, updated_at
```

---

## 💡 Common Commands

```bash
# Run tests
php artisan test

# Clear cache
php artisan cache:clear

# Create new user
php artisan tinker
# In tinker:
User::factory()->create(['name' => 'John', 'email' => 'john@example.com', 'password' => bcrypt('password')])

# Reset database and reseed
php artisan migrate:fresh --seed

# See all routes
php artisan route:list
```

---

## 🐛 Troubleshooting

**Database connection error?**
- Check `.env` database credentials
- Ensure MySQL is running
- Create database if it doesn't exist

**Migrations failed?**
- Run `php artisan migrate:fresh --seed` to reset
- Check `.env` database config

**Can't login?**
- Use test@example.com / password
- Or create new user with tinker command above

**Routes not working?**
- Run `php artisan route:list` to verify
- Clear cache: `php artisan cache:clear`

---

## 📱 Features

✅ Create, read, update, delete tasks
✅ Organize tasks by categories
✅ Mark tasks as complete/pending
✅ Set due dates for tasks
✅ User-specific task management
✅ Category with task counts
✅ Responsive UI with Tailwind CSS
✅ Form validation & error handling
✅ Authorization policies
✅ Beautiful dashboard with statistics

---

## 🎯 Next Steps

1. **Customize** - Modify views/models to match your needs
2. **Add Features** - Implement notifications, sharing, etc.
3. **Deploy** - Use platforms like Heroku, DigitalOcean, or AWS
4. **Enhance UI** - Add JavaScript interactions, animations, etc.
5. **Performance** - Add caching, pagination, indexing as needed

---

Generated: May 31, 2026
