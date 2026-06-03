# Task Delegation System

A modern web application for managing and delegating tasks efficiently. Built with Laravel and Vue.js, this system provides a complete solution for task management with user authentication, role-based access, and real-time task updates.

## Features

- **User Authentication**: Secure login and registration system
- **Task Management**: Create, read, update, and delete tasks
- **Task Delegation**: Assign tasks to team members
- **Role-Based Access Control**: Different permission levels for users and administrators
- **Dashboard**: Intuitive dashboard to view and manage all tasks
- **Real-Time Updates**: Live task status updates

## Tech Stack

- **Backend**: Laravel 12.x (PHP 8.2+)
- **Frontend**: Vue.js 3 with Vite
- **Database**: SQLite (default, configurable to MySQL/PostgreSQL)
- **Package Manager**: Composer, npm

## Prerequisites

Before you begin, ensure you have the following installed:

- PHP 8.2 or higher
- Composer
- Node.js and npm
- Git

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd task-delegation-system
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Set up environment variables**
   ```bash
   cp .env.example .env
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Run database migrations**
   ```bash
   php artisan migrate
   ```

7. **Build frontend assets**
   ```bash
   npm run build
   ```

## Usage

### Start the Application

1. Run migrations:
   ```bash
   php artisan migrate
   ```

2. Start the development server:
   ```bash
   php artisan serve
   ```

3. Access the application at `http://localhost:8000`

### Create a New User

Navigate to the registration page and create an account with your email and password.

### Manage Tasks

1. Log in to your account
2. Access the dashboard or tasks page
3. Create new tasks or manage existing ones
4. Assign tasks to team members

## API Endpoints

### Authentication
- `POST /login` - User login
- `POST /register` - User registration
- `POST /logout` - User logout

### Tasks
- `GET /tasks` - List all tasks
- `POST /tasks` - Create a new task
- `GET /task/edit/{id}` - Get task details
- `PUT /task/update/{id}` - Update a task
- `DELETE /task/delete/{id}` - Delete a task

## Project Structure

```
.
├── app/
│   ├── Models/              # Database models (Task, User, Role)
│   ├── Http/
│   │   └── Controllers/     # Application controllers
│   └── Console/
│       └── Commands/        # Custom artisan commands
├── resources/
│   ├── css/                 # Stylesheets
│   ├── js/                  # Vue.js components
│   └── views/               # Blade templates
├── routes/
│   ├── web.php              # Web routes
│   └── console.php          # Console commands
├── database/
│   ├── migrations/          # Database migrations
│   ├── factories/           # Model factories
│   └── seeders/             # Database seeders
└── public/                  # Public assets
```

## Configuration

Key configuration files:

- `.env` - Environment variables
- `config/` - Application configuration files
- `composer.json` - PHP dependencies
- `package.json` - JavaScript dependencies

## Database

The application uses SQLite by default. To switch to another database (MySQL, PostgreSQL):

1. Update `.env` file with your database credentials
2. Run migrations: `php artisan migrate`
