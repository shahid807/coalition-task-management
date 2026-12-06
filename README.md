# Coalition Technologies Task Management System

A simple task management web application built with Laravel. Tasks can be created, edited, deleted and reordered with drag and drop. Tasks belong to projects and can be filtered by project.

## Features

- Create a task (title, priority, project; timestamps are saved automatically)
- Edit a task
- Delete a task
- Reorder tasks with drag and drop. Priorities are renumbered automatically: the top row becomes priority 1, the next priority 2, and so on
- Create projects and assign tasks to them
- Filter the task list by project using the project dropdown
- Data is stored in MySQL

## Requirements

- PHP 8.3 or higher
- Composer
- Laravel 11 or higher (installed automatically by Composer)
- MySQL database (SQLite can also be used, but you will have to change `DB_CONNECTION` in the `.env` file)
- The front end uses Bootstrap and SortableJS from a CDN, so no Node.js or asset build step is needed. An internet connection is required in the browser.

## Local Setup

1. Install dependencies:

```bash
composer install
```

2. Create the environment file and generate the application key:

```bash
cp .env.example .env
php artisan key:generate
```

3. Create an empty MySQL database (for example `coalition_task_management`) and set your credentials in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coalition_task_management
DB_USERNAME=root
DB_PASSWORD=
```

4. Run the migrations:

```bash
php artisan migrate
```

5. (Optional) Add two sample projects:

```bash
php artisan db:seed --class=ProjectSeeder
```

6. Start the application:

```bash
php artisan serve
```

If you use Laravel Herd, you do not need `php artisan serve`. Open `http://YOUR-PROJECT-NAME.test` in your browser.

## Deployment

1. Upload or clone the project to the server and install production dependencies:

```bash
composer install --no-dev --optimize-autoloader
```

2. Create the `.env` file from `.env.example` and set:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
```

Also set the production database credentials.

3. Generate the application key and run the migrations:

```bash
php artisan key:generate
php artisan migrate --force
```

4. Point the web server's document root to the `public/` folder.

## How Priority Works

- Priority is entered when a task is created or edited.
- When tasks are dragged to a new position, the order of the visible rows is saved and priorities are rewritten as 1, 2, 3, ... from top to bottom.
- When a project filter is active, only the tasks of that project are renumbered.
- Tasks are always listed by priority (lowest number first).

## Project Structure (main files)

- `app/Http/Controllers/HomeController.php` - task list and project filter
- `app/Http/Controllers/TaskController.php` - create, update, delete, reorder
- `app/Http/Controllers/ProjectController.php` - create project
- `app/Http/Requests/` - form validation (`TaskFormRequest`, `ProjectStoreRequest`)
- `app/Models/` - `Task` and `Project` models (a project has many tasks)
- `database/migrations/` - `projects` and `tasks` tables
- `resources/views/welcome.blade.php` and `resources/views/tasks/partials/` - views
- `public/js/task/task-sortable.js` - drag and drop and reorder
