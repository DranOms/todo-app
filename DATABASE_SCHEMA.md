# Database Schema Reference

## Overview

The Task Management System uses three primary tables: `users`, `categories`, and `tasks`. This document provides detailed schema information.

---

## Users Table

**Purpose:** Store user account information

**Location:** `database/migrations/0001_01_01_000000_create_users_table.php`

**Columns:**

| Column | Type | Nullable | Unique | Default | Description |
|--------|------|----------|--------|---------|-------------|
| id | BIGINT | ❌ | ✅ | — | Primary key |
| name | VARCHAR(255) | ❌ | ❌ | — | User's full name |
| email | VARCHAR(255) | ❌ | ✅ | — | User's email address |
| email_verified_at | TIMESTAMP | ✅ | ❌ | NULL | Email verification timestamp |
| password | VARCHAR(255) | ❌ | ❌ | — | Hashed password |
| remember_token | VARCHAR(100) | ✅ | ❌ | NULL | "Remember me" token |
| created_at | TIMESTAMP | ❌ | ❌ | CURRENT_TIMESTAMP | Record creation time |
| updated_at | TIMESTAMP | ❌ | ❌ | CURRENT_TIMESTAMP | Last update time |

**Indexes:**
- Primary key: `id`
- Unique: `email`

---

## Categories Table

**Purpose:** Organize tasks into logical categories

**Location:** `database/migrations/2026_05_31_071253_create_categories_table.php`

**Columns:**

| Column | Type | Nullable | Unique | Default | Description |
|--------|------|----------|--------|---------|-------------|
| id | BIGINT | ❌ | ✅ | — | Primary key |
| name | VARCHAR(255) | ❌ | ❌ | — | Category name |
| description | TEXT | ✅ | ❌ | NULL | Category description |
| created_at | TIMESTAMP | ❌ | ❌ | CURRENT_TIMESTAMP | Record creation time |
| updated_at | TIMESTAMP | ❌ | ❌ | CURRENT_TIMESTAMP | Last update time |

**Indexes:**
- Primary key: `id`

**Sample Data:**
```
1. Work - Work-related tasks and projects
2. Personal - Personal projects and goals
3. Shopping - Shopping lists and purchases
4. Health - Health and fitness goals
5. Learning - Educational and learning tasks
```

---

## Tasks Table

**Purpose:** Store individual task records with relationships

**Location:** `database/migrations/2026_05_31_071633_create_tasks_table.php`

**Columns:**

| Column | Type | Nullable | Unique | Default | Description |
|--------|------|----------|--------|---------|-------------|
| id | BIGINT | ❌ | ✅ | — | Primary key |
| user_id | BIGINT | ❌ | ❌ | — | Foreign key to users.id |
| category_id | BIGINT | ✅ | ❌ | NULL | Foreign key to categories.id |
| title | VARCHAR(255) | ❌ | ❌ | — | Task title |
| description | TEXT | ✅ | ❌ | NULL | Task description |
| is_completed | BOOLEAN | ❌ | ❌ | FALSE | Task completion status |
| due_date | DATETIME | ✅ | ❌ | NULL | Task due date/time |
| created_at | TIMESTAMP | ❌ | ❌ | CURRENT_TIMESTAMP | Record creation time |
| updated_at | TIMESTAMP | ❌ | ❌ | CURRENT_TIMESTAMP | Last update time |

**Indexes:**
- Primary key: `id`
- Foreign key: `user_id` → `users.id` (ON DELETE CASCADE)
- Foreign key: `category_id` → `categories.id` (ON DELETE SET NULL)

**Constraints:**
- User ID is required (tasks must belong to a user)
- Category ID is optional (task can exist without a category)
- Foreign key on DELETE behavior:
  - User deletion cascades (deletes all user's tasks)
  - Category deletion sets `category_id` to NULL (preserves tasks)

---

## Entity Relationship Diagram

```
┌──────────────────────┐
│      USERS           │
├──────────────────────┤
│ id (PK)              │
│ name                 │
│ email (UNIQUE)       │
│ password             │
│ created_at           │
│ updated_at           │
└──────────────────────┘
        │ (1)
        │ hasMany
        │
        ├──────────────────────────┐
        │                          │
        │ (Many)                   │
        └──────────────────────────┐
                                   │
                        ┌──────────────────────┐
                        │       TASKS          │
                        ├──────────────────────┤
                        │ id (PK)              │
                        │ user_id (FK)         │
                        │ category_id (FK)     │
                        │ title                │
                        │ description          │
                        │ is_completed         │
                        │ due_date             │
                        │ created_at           │
                        │ updated_at           │
                        └──────────────────────┘
                                   │
                        (Many) belongsTo
                                   │
                        ┌──────────────────────┐
                        │   CATEGORIES         │
                        ├──────────────────────┤
                        │ id (PK)              │
                        │ name                 │
                        │ description          │
                        │ created_at           │
                        │ updated_at           │
                        └──────────────────────┘
```

---

## Model Relationships

### User Model → Task (One-to-Many)
```php
// User has many tasks
public function tasks(): HasMany
{
    return $this->hasMany(Task::class);
}

// Usage: $user->tasks()->get();
```

### Category Model → Task (One-to-Many)
```php
// Category has many tasks
public function tasks(): HasMany
{
    return $this->hasMany(Task::class);
}

// Usage: $category->tasks()->get();
```

### Task Model ← User (Many-to-One)
```php
// Task belongs to a user
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

// Usage: $task->user()->first();
```

### Task Model ← Category (Many-to-One)
```php
// Task belongs to a category
public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}

// Usage: $task->category()->first();
```

---

## Cascade Behavior

### User Deletion
When a user is deleted:
- ✅ All tasks owned by that user are automatically deleted
- ✅ Category records remain intact
- ✅ Other users' tasks are unaffected

**SQL:** `ON DELETE CASCADE`

### Category Deletion
When a category is deleted:
- ✅ Tasks in that category are preserved
- ✅ `category_id` for affected tasks is set to NULL
- ✅ No data loss occurs

**SQL:** `ON DELETE SET NULL`

---

## Query Examples

### Get all tasks for a user
```php
$user = User::find(1);
$tasks = $user->tasks()->get();
// OR
$tasks = Task::where('user_id', 1)->get();
```

### Get all tasks in a category
```php
$category = Category::find(1);
$tasks = $category->tasks()->get();
// OR
$tasks = Task::where('category_id', 1)->get();
```

### Get completed tasks
```php
$completed = Task::where('is_completed', true)->get();
// OR
$completed = Task::whereTrue('is_completed')->get();
```

### Get pending tasks
```php
$pending = Task::where('is_completed', false)->get();
// OR
$pending = Task::whereFalse('is_completed')->get();
```

### Get tasks with user and category
```php
$tasks = Task::with('user', 'category')->get();
```

### Get tasks due today
```php
$today = Task::whereDate('due_date', today())->get();
```

### Get overdue tasks
```php
$overdue = Task::where('due_date', '<', now())
    ->where('is_completed', false)
    ->get();
```

### Get tasks due in next 7 days
```php
$upcoming = Task::whereBetween('due_date', [now(), now()->addDays(7)])
    ->where('is_completed', false)
    ->get();
```

### Count tasks by category
```php
$categories = Category::withCount('tasks')->get();
// Result: categories with tasks_count attribute
```

### Get user with all tasks
```php
$userWithTasks = User::with('tasks')->find(1);
```

---

## Data Integrity Constraints

| Constraint | Rule | Enforcement |
|-----------|------|-------------|
| User Required | Every task must have a user | Database constraint + App validation |
| Category Optional | Tasks can exist without category | Database allows NULL |
| Title Required | Task title cannot be empty | Validation + NOT NULL |
| Unique Email | Email must be unique per user | Database unique constraint |
| Status Boolean | `is_completed` can only be true/false | Database boolean type |
| Valid Dates | Due date can be in future | App validation |

---

## Index Strategy

**Current Indexes:**
- Primary keys on all tables (auto-indexed)
- Foreign keys for efficient lookups

**Recommended Additional Indexes (for performance):**
```sql
-- Speed up user task queries
CREATE INDEX idx_tasks_user_id ON tasks(user_id);

-- Speed up category task queries
CREATE INDEX idx_tasks_category_id ON tasks(category_id);

-- Speed up completion status queries
CREATE INDEX idx_tasks_is_completed ON tasks(is_completed);

-- Speed up date range queries
CREATE INDEX idx_tasks_due_date ON tasks(due_date);

-- Speed up combined queries
CREATE INDEX idx_tasks_user_completed ON tasks(user_id, is_completed);
```

---

## Seeded Data Summary

| Entity | Count | Details |
|--------|-------|---------|
| Users | 1 | test@example.com |
| Categories | 5 | Work, Personal, Shopping, Health, Learning |
| Tasks | 6 | Various tasks across categories |

---

Generated: May 31, 2026
Last Updated: May 31, 2026
