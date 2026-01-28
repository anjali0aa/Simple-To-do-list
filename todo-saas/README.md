# TodoSaaS (PHP + MySQL)

Simple “micro‑SaaS” style To‑Do app built with **PHP (sessions)**, **MySQL (PDO)**, and **Bootstrap**.

## Project Structure

- **`index.php`**: Landing page (redirects logged-in users to dashboard)
- **`register.php`**: Create account (auto-login after register)
- **`login.php`**: Login (creates session)
- **`dashboard.php`**: Main app page (requires auth; loads `views/*`)
- **`logout.php`**: Destroys session and redirects to home
- **`includes/`**
  - **`db.php`**: PDO connection (**host `localhost`, port `3307`, db `todo_saas`**)
  - **`auth.php`**: Route guard (redirects to `login.php` if not logged in)
- **`api/`**: JSON endpoints used by the dashboard UI
- **`SQL/todo_saas.sql`**: Database schema + seed data
- **`assets/`**: CSS/JS and static files
- **`views/`**: Dashboard UI components/partials

## Requirements

- XAMPP (Apache + MySQL) or any LAMP/WAMP stack
- PHP 7.4+ (recommended: 8.x)
- MySQL (note: this project is configured for **port `3307`**)

## Setup (Local)

1. **Copy project into your web root**
   - Example (XAMPP Windows): `C:\xampp\htdocs\todo-saas`

2. **Start services**
   - Start **Apache**
   - Start **MySQL**

3. **Create/import the database**
   - Open phpMyAdmin (usually `http://localhost/phpmyadmin`)
   - Import: **`SQL/todo_saas.sql`**
   - This script **drops and recreates** the `todo_saas` database and adds sample data.

4. **Verify DB connection settings**
   - File: **`includes/db.php`**
   - Defaults:
     - host: `localhost`
     - port: `3307`
     - db: `todo_saas`
     - user: `root`
     - password: empty
   - If your MySQL runs on port **3306**, change `$port = 3306;`.

5. **Run**
   - Visit: `http://localhost/todo-saas/`

## App Workflow (How it Works)

1. **Landing**
   - `index.php` shows the marketing page.
   - If `$_SESSION['user_id']` exists, it redirects to `dashboard.php`.

2. **Register**
   - `register.php` inserts a user into `users` (password hashed with `password_hash()`).
   - On success it sets:
     - `$_SESSION['user_id']`
     - `$_SESSION['name']`
   - Then redirects to `dashboard.php`.

3. **Login**
   - `login.php` verifies credentials using `password_verify()`.
   - On success it sets the same session variables and redirects to `dashboard.php`.

4. **Dashboard**
   - `dashboard.php` includes `includes/auth.php` (auth guard).
   - UI is rendered via `views/` partials.
   - The frontend calls JSON endpoints in `api/` to manage tasks.

5. **Task CRUD + History**
   - Tasks are stored in `tasks` (scoped by `user_id`).
   - Changes are logged into `task_history`.

6. **Logout**
   - `logout.php` calls `session_destroy()` and redirects to `index.php`.

## API Endpoints (JSON)

All endpoints rely on the active session (`$_SESSION['user_id']`). If not logged in, they return empty/unauthorized responses.

- **`api/task_read.php`**: List tasks for current user
- **`api/task_create.php`**: Create task (logs “Task Created” in `task_history`)
- **`api/task_update.php`**: Update task fields/status (and logs history)
- **`api/task_delete.php`**: Delete task
- **`api/history_read.php`**: Read task history for current user
- **`api/dashboard_stats.php`**: Returns aggregated stats used in dashboard widgets

## Sample Users (from seed SQL)

When you import `SQL/todo_saas.sql`, it creates sample users:

- `alice@example.com` / password: `test123`
- `bob@example.com` / password: `test123`

## Notes

- This is a simple PHP app (no framework). Sessions are used for authentication.
- If you change database credentials/port, update **`includes/db.php`** accordingly.


