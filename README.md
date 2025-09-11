# Laravel TDD Task Manager

A comprehensive task management application built with Laravel 10 using Test-Driven Development (TDD) principles. This project demonstrates modern Laravel development practices with a complete test suite covering all functionality.

## 🚀 Features

- **User Authentication & Authorization**
  - User registration and login with Laravel Breeze
  - Profile management with update and deletion capabilities
  - Secure password handling and email verification

- **Task Management System**
  - Create, read, update, and delete tasks
  - Task ownership (users can only manage their own tasks)
  - Task status tracking: `pending`, `in_progress`, `completed`
  - Visual status badges and intuitive UI

- **Test-Driven Development**
  - Comprehensive test suite with 49+ tests
  - Unit tests for model relationships and business logic
  - Feature tests covering all user interactions
  - Edge case testing and validation coverage

## 🛠️ Technology Stack

- **Framework**: Laravel 10
- **Authentication**: Laravel Breeze
- **Frontend**: Blade templating with Tailwind CSS and Alpine.js
- **Database**: SQLite (development), MySQL (production ready)
- **Testing**: PHPUnit with Laravel testing tools
- **Build Tools**: Vite for asset compilation

## 📋 Requirements

- PHP 8.1 or higher
- Composer
- Node.js & NPM
- SQLite (for development) or MySQL

## 🔧 Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/Huy-Nguyen-Chualambo/laravel-tdd-task.git
   cd laravel-tdd-task
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Set up environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   - For SQLite (development):
     ```bash
     touch database/database.sqlite
     # Update .env to use SQLite:
     # DB_CONNECTION=sqlite
     # DB_DATABASE=/absolute/path/to/database.sqlite
     ```
   - For MySQL: Update `.env` with your database credentials

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

## 🚀 Usage

1. **Start the development server**
   ```bash
   php artisan serve
   ```

2. **Access the application**
   - Open your browser to `http://localhost:8000`
   - Register a new account or login
   - Start creating and managing your tasks!

## 🧪 Testing

This project is built with TDD principles and includes comprehensive testing:

```bash
# Run all tests
php artisan test

# Run specific test suites
php artisan test --filter=TaskFeatureTest
php artisan test --filter=TaskModelTest

# Run tests with coverage (if you have Xdebug installed)
php artisan test --coverage
```

### Test Coverage

- **Unit Tests**: Model relationships, validation, and business logic
- **Feature Tests**: Complete user workflows and edge cases
- **Authentication Tests**: Registration, login, profile management
- **Task Management Tests**: CRUD operations, authorization, form validation

## 📂 Project Structure

```
app/
├── Http/Controllers/
│   ├── TaskController.php      # Task CRUD operations
│   └── ProfileController.php   # User profile management
├── Models/
│   ├── User.php               # User model with task relationship
│   └── Task.php               # Task model with validation
tests/
├── Feature/
│   ├── TaskFeatureTest.php    # Comprehensive task functionality tests
│   ├── ProfileTest.php        # Profile management tests
│   └── Auth/                  # Authentication-related tests
└── Unit/
    └── TaskModelTest.php      # Task model unit tests
```

## 🎯 Key Learning Outcomes

This project demonstrates:

- **Test-Driven Development**: Writing tests before implementation
- **Laravel Best Practices**: Proper MVC architecture and conventions
- **Database Design**: Eloquent relationships and migrations
- **Authentication & Authorization**: User management and access control
- **Form Validation**: Client and server-side validation
- **Modern Frontend**: Tailwind CSS with Alpine.js interactivity

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request. For major changes, please open an issue first to discuss what you would like to change.

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Make your changes and add tests
4. Ensure all tests pass (`php artisan test`)
5. Commit your changes (`git commit -m 'Add some amazing feature'`)
6. Push to the branch (`git push origin feature/amazing-feature`)
7. Open a Pull Request

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
