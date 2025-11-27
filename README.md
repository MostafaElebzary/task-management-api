# Task Management API

A production-ready RESTful API built with Laravel 11 for managing tasks, user assignments, and comments with real-time email notifications. This project demonstrates clean architecture using the Repository Pattern and Service Layer.


## 🚀 Features

### Core Functionality
- **User Authentication** - Register, Login, Logout using Laravel Sanctum
- **Task Management** - Full CRUD operations with validation
- **Task Assignment** - Assign tasks to team members
- **Comments System** - Add, edit, delete comments on tasks
- **Email Notifications** - Task owners receive emails on new comments
- **Asynchronous Processing** - Queue-based email delivery

### Advanced Features
- **Authorization Policies** - Users can only edit/delete their own resources
- **Pagination** - Efficient data loading for all list endpoints
- **Caching** - Smart caching strategy for single resources
- **Frontend Helpers** - `can_edit` and `can_delete` flags in responses
- **Validation** - Comprehensive form request validation
- **Testing** - Full test coverage with Feature tests

### Architecture Highlights
- **Repository Pattern** - Data access abstraction
- **Service Layer** - Business logic separation
- **API Resources** - Consistent response formatting
- **Policy-based Authorization** - Clean permission management
- **Docker Support** - Containerized development environment

## 📋 Requirements

- PHP 8.3+
- Laravel 11.x
- MySQL 8.0
- Composer
- Docker & Docker Compose (for containerized setup)

## 🛠️ Installation & Setup

### Option 1: Docker Setup (Recommended)

This project includes a complete Docker setup with Apache, MySQL, phpMyAdmin, and MailHog for email testing.

#### 1. Clone & Environment Setup


# Clone the repository  

# Copy environment file
cp .env.example .env


#### 2. Update Environment File for Docker

Your `.env` file should already be configured for Docker, but verify these settings:


- APP_NAME="Task Management API"
- APP_ENV=local
- APP_KEY=
- APP_DEBUG=true
- APP_URL=http://localhost
- LOG_CHANNEL=daily
- LOG_LEVEL=debug

# Docker Database Configuration
- DB_CONNECTION=mysql
- DB_HOST=db
- DB_PORT=3306
- DB_DATABASE=tasks
- DB_USERNAME=laravel
- DB_PASSWORD=secret

# Queue Configuration (for email notifications)
- QUEUE_CONNECTION=database

# Cache Configuration
- CACHE_DRIVER=file
- SESSION_DRIVER=file
- SESSION_LIFETIME=120

# Mail Configuration (for MailHog)
- MAIL_MAILER=smtp
- MAIL_HOST=mailhog
- MAIL_PORT=1025
- MAIL_USERNAME=null
- MAIL_PASSWORD=null
- MAIL_ENCRYPTION=null
- MAIL_FROM_ADDRESS="noreply@taskmanagement.local"
- MAIL_FROM_NAME="${APP_NAME}"


#### 3. Build and Start Docker Containers


# Build and start all services
docker-compose up -d --build

# The application will be available at: http://localhost
# phpMyAdmin will be available at: http://localhost:8081
# MailHog will be available at: http://localhost:8025


#### 4. Setup Laravel Application


# Generate application key
docker-compose exec app php artisan key:generate

# Install Laravel Sanctum
docker-compose exec app php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# Run migrations
docker-compose exec app php artisan migrate

# Seed the database with sample data (optional)
docker-compose exec app php artisan db:seed

# Create queue table for email processing
docker-compose exec app php artisan queue:table
docker-compose exec app php artisan migrate


#### 5. Start Queue Worker

Open a new terminal and run:
 
# Start queue worker for processing email notifications
docker-compose exec app php artisan queue:work


Keep this terminal running to process background jobs.

### Option 2: Local Setup (Traditional)

If you prefer to run the application locally without Docker:

#### 1. Prerequisites & Dependencies


# Clone the repository 
# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate


#### 2. Database Configuration

Update your `.env` file with local database credentials:


- DB_CONNECTION=mysql
- DB_HOST=127.0.0.1
- DB_PORT=3306
- DB_DATABASE=tasks
- DB_USERNAME=your_username
- DB_PASSWORD=your_password

# Queue Configuration
- QUEUE_CONNECTION=database

# Mail Configuration (use 'log' driver for local testing)
- MAIL_MAILER=log


#### 3. Database Setup


# Run migrations
php artisan migrate

# Seed the database with sample data (optional)
php artisan db:seed

# Install Laravel Sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate


#### 4. Queue Setup (for Email Notifications)


# Create queue table
php artisan queue:table
php artisan migrate

# Start queue worker (in separate terminal)
php artisan queue:work


#### 5. Start the Application


# Start Laravel development server
php artisan serve

# The API will be available at: http://localhost:8000


## 🐳 Docker Services

The Docker setup includes the following services:

- **app**: Laravel application running on Apache (Port 80)
- **db**: MySQL 8.0 database (Port 3306)
- **mailhog**: Email testing interface (Ports 1025 for SMTP, 8025 for Web UI)
- **phpmyadmin**: Database management interface (Port 8081)

### Docker Commands


# View running containers
docker-compose ps

# View logs
docker-compose logs -f app
docker-compose logs -f db

# Stop all services
docker-compose down

# Rebuild services
docker-compose up -d --build

# Access application container shell
docker-compose exec app bash

# Access MySQL container
docker-compose exec db mysql -u laravel -psecret tasks

# Clear all containers and volumes (⚠️ This will delete all data)
docker-compose down -v

# Restart specific service
docker-compose restart app


### Access Points

Once containers are running, access these URLs:

| Service | URL | Description |
|---------|-----|-------------|
| **API** | http://localhost/api | RESTful API endpoints |
| **Laravel Welcome** | http://localhost | Laravel welcome page |
| **phpMyAdmin** | http://localhost:8081 | Database management (user: `laravel`, pass: `secret`) |
| **MailHog** | http://localhost:8025 | View sent emails |

### Database Access

- **phpMyAdmin**: http://localhost:8081
    - Server: `db`
    - Username: `laravel`
    - Password: `secret`
    - Database: `tasks`

- **Direct MySQL connection**:
  
mysql -h 127.0.0.1 -P 3306 -u laravel -psecret tasks
  

## 📚 API Documentation

### Base URL

http://localhost/api


### Authentication

All endpoints require authentication except registration and login. Include the Bearer token in your requests:


Authorization: Bearer YOUR_TOKEN_HERE


### Available Endpoints

#### Authentication
- `POST /api/register` - Register new user
- `POST /api/login` - Login user (returns auth token)
- `POST /api/logout` - Logout user (requires auth)
- `GET /api/user` - Get current user profile (requires auth)

#### Tasks
- `GET /api/tasks` - List all tasks (paginated, filterable by status and assigned user)
- `GET /api/tasks/{id}` - Get single task details with comments
- `POST /api/tasks` - Create new task
- `PUT /api/tasks/{id}` - Update task (owner only)
- `DELETE /api/tasks/{id}` - Delete task (owner only)
- `GET /api/tasks/my-tasks` - Get tasks created by current user
- `GET /api/tasks/assigned-to-me` - Get tasks assigned to current user

#### Comments
- `GET /api/tasks/{taskId}/comments` - List task comments (paginated)
- `POST /api/comments` - Create comment (triggers email notification to task owner)
- `PUT /api/comments/{id}` - Update comment (author only)
- `DELETE /api/comments/{id}` - Delete comment (author only)

### Request/Response Examples

For detailed request/response examples with payloads and validation rules, import the **Postman collection** (`Task-Management-API.postman_collection.json`) included in this repository.

The collection includes:
- Pre-configured requests for all endpoints
- Auto-save authentication tokens
- Complete request body examples
- Complete response examples
- Expected response structures

### Response Format

All API responses follow this consistent structure:

#### Success Response

{
"status": true,
"message": "Operation successful",
"data": { ... }
}


#### Error Response

{
"status": false,
"message": "Error message"
}


#### Validation Error Response

{
"status": false,
"message": "Validation failed",
"data": {
"field_name": ["Error message 1", "Error message 2"]
}
}

 

### Query Parameters

#### Tasks Endpoint
- `page` - Page number for pagination
- `per_page` - Items per page (default: 15)
- `status` - Filter by task status: `pending`, `in-progress`, `completed`
- `assigned_to` - Filter by assigned user ID

#### Comments Endpoint
- `page` - Page number for pagination
- `per_page` - Comments per page (default: 10)

### Authorization Flags

All task and comment responses include authorization flags for frontend convenience:


{
"id": 1,
"title": "Complete Documentation",
"can_edit": true,
"can_delete": true,
"owner": {...},
"assigned_to": {...}
}

 
## 🏗️ Architecture

### Repository Pattern Implementation

The application uses the Repository pattern with Service Layer for clean separation of concerns:


    app/
    ├── Repositories/
    │   ├── Interfaces/
    │   │   ├── TaskRepositoryInterface.php
    │   │   ├── CommentRepositoryInterface.php
    │   │   └── UserRepositoryInterface.php
    │   ├── TaskRepository.php
    │   ├── CommentRepository.php
    │   └── UserRepository.php
    ├── Services/
    │   ├── TaskService.php
    │   ├── CommentService.php
    │   └── AuthService.php
    ├── Models/
    │   ├── User.php
    │   ├── Task.php
    │   └── Comment.php
    ├── Policies/
    │   ├── TaskPolicy.php
    │   └── CommentPolicy.php
    ├── Notifications/
    │   └── NewCommentNotification.php
    └── Http/
    ├── Controllers/Api/
    │   ├── AuthController.php
    │   ├── TaskController.php
    │   └── CommentController.php
    ├── Requests/
    │   ├── StoreTaskRequest.php
    │   ├── UpdateTaskRequest.php
    │   ├── StoreCommentRequest.php
    │   └── UpdateCommentRequest.php
    └── Resources/
        ├── UserResource.php
        ├── TaskResource.php
        └── CommentResource.php


### Database Schema


-- Users
users: id, name, email, email_verified_at, password, remember_token, timestamps

-- Tasks
tasks: id, title, description, status, due_date, user_id, assigned_to, timestamps
INDEX(status)
INDEX(assigned_to)

-- Comments
comments: id, content, task_id, user_id, timestamps
INDEX(task_id)

-- Jobs (Queue Table)
jobs: id, queue, payload, attempts, reserved_at, available_at, created_at

-- Personal Access Tokens (Sanctum)
personal_access_tokens: id, tokenable_type, tokenable_id, name, token, abilities, last_used_at, expires_at, timestamps


### Design Patterns Used

1. **Repository Pattern** - Abstracts data access logic, making the codebase more maintainable and testable
2. **Service Layer Pattern** - Encapsulates business logic, keeping controllers thin
3. **Dependency Injection** - Laravel's IoC container manages dependencies
4. **Policy Pattern** - Authorization logic is separated into dedicated policy classes
5. **Resource Pattern** - API responses are transformed through Resource classes for consistency
6. **Observer Pattern** - Laravel's event system for asynchronous email notifications

### Email Notification System

The application uses Laravel's queue system for asynchronous email notifications:

1. **Trigger**: When a comment is added to a task
2. **Check**: If commenter is different from task owner
3. **Queue**: Notification job is queued for background processing
4. **Delivery**: Email sent to task owner with comment details
5. **Testing**: All emails are captured by MailHog (no actual emails sent in development)

## 🧪 Testing

The application includes comprehensive test coverage for all core functionality.

### Docker Testing Commands


# Run all tests in Docker
docker-compose exec app php artisan test
 

# Run specific test suites
    docker-compose exec app php artisan test tests/Feature/AuthTest.php
    docker-compose exec app php artisan test tests/Feature/TaskTest.php
    docker-compose exec app php artisan test tests/Feature/CommentTest.php

# Run tests with coverage (requires Xdebug)
docker-compose exec app php artisan test --coverage


### Local Testing Commands


# Run all tests locally
php artisan test

# Run specific test files
php artisan test tests/Feature/AuthTest.php
php artisan test tests/Feature/TaskTest.php
php artisan test tests/Feature/CommentTest.php

 


### Test Coverage

| Test Suite | Coverage |
|------------|----------|
| **AuthTest** | User registration, login, logout, profile retrieval |
| **TaskTest** | CRUD operations, authorization, pagination, validation, filtering |
| **CommentTest** | CRUD operations, authorization, email notifications, pagination |

**Total Tests:** 21 passing ✅

**Tested Features:**
- ✅ User authentication flow
- ✅ Task creation with validation
- ✅ Task update/delete with authorization
- ✅ Task listing with pagination and filters
- ✅ Comment creation with email notifications
- ✅ Comment update/delete with authorization
- ✅ Authorization policies enforcement
- ✅ Validation error handling

## 🔧 Configuration & Development

### Common Commands


# Access application container shell (Docker)
docker-compose exec app bash

# Clear all caches
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
 


### Queue Worker Commands


# Start queue worker (Docker)
docker-compose exec app php artisan queue:work

# Start with options
docker-compose exec app php artisan queue:work --tries=3 --timeout=60

# View failed jobs
docker-compose exec app php artisan queue:failed

# Retry failed job
docker-compose exec app php artisan queue:retry {id}

# Clear all failed jobs
docker-compose exec app php artisan queue:flush


### Caching Strategy

The application implements smart caching for optimal performance:


// Single task details are cached for 1 hour
Cache::remember("task_{$id}", 3600, function() {
return Task::with(['user', 'assignedUser', 'comments'])->find($id);
});

// Paginated lists are NOT cached (always fresh data)
// This ensures users always see up-to-date task lists


**Cached:**
- ✅ Single task details (1 hour)
- ✅ User profile data (1 hour)

**Not Cached:**
- ❌ Task lists (paginated)
- ❌ Comment lists (paginated)
- ❌ My tasks / Assigned tasks

**Cache Invalidation:**
- Automatic when task is updated or deleted
- Automatic when comments are added/modified

## 📧 Email Testing with MailHog

All emails sent by the application are captured by **MailHog** :

1. **Trigger an email** - Add a comment to a task (task owner will receive notification)
2. **Open MailHog** - Navigate to http://localhost:8025
3. **View the email** - See the rendered email with all details

**Features:**
- ✅ No actual emails sent 
- ✅ View HTML and plain text versions
- ✅ Inspect email headers and content
- ✅ Test email templates visually

## 📮 Postman Collection

A complete Postman collection is included: **`Task-Management-API.postman_collection.json`**

**Import Instructions:**
1. Open Postman
2. Click "Import" button
3. Select the JSON file
4. Start testing the API

**Collection Features:**
- ✅ Pre-configured requests for all endpoints
- ✅ Auto-save authentication tokens after login
- ✅ Environment variables for base URL
- ✅ Complete request examples with sample data
- ✅ Complete response examples with sample data

## 🐛 Troubleshooting

### Port Already in Use

If ports 80, 3306, 8025, or 8081 are already in use, edit `docker-compose.yml`:


services:
app:
ports:
- "8000:80"  # Change 80 to 8000


### Permission Issues


# Fix storage and cache permissions
    docker-compose exec app chmod -R 775 storage bootstrap/cache
    docker-compose exec app chown -R www-data:www-data storage bootstrap/cache

 
 
## 📄 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

## 👨‍💻 Author

**Mostafa EL-Ebzary**

- GitHub: [@MostafaElebzary](https://github.com/MostafaElebzary)
- Email: mostafaelebzary@gmail.com 

 

## 📝 Assignment Requirements Checklist

**Core Requirements:**
- ✅ Task CRUD operations with validation
- ✅ User authentication using Laravel Sanctum
- ✅ Task assignment to users
- ✅ Comments system with full CRUD operations
- ✅ Email notifications when new comments are added
- ✅ Asynchronous queue processing for emails
- ✅ Design patterns (Repository + Service Layer)
- ✅ Laravel best practices and coding standards
- ✅ Complete documentation with setup instructions

**Bonus Features Implemented:**
- ✅ Caching strategy for improved performance
- ✅ Comprehensive test coverage (21 passing tests)
- ✅ Pagination for all list endpoints
- ✅ Authorization policies for resource protection
- ✅ Frontend helper flags (`can_edit`, `can_delete`)
- ✅ Advanced filtering and search capabilities
- ✅ Docker containerization with complete environment
- ✅ MailHog integration for email testing
- ✅ Postman collection for easy API testing

---

**⭐ Built with ❤️ using Laravel 11, Repository Pattern, and Clean Architecture principles**


