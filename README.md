# CodeIgniter User Management System

A lightweight, production-ready user management system built with CodeIgniter 4.

## Features

- ✅ User Registration with validation
- ✅ User Login with validation  
- ✅ Admin User Management (Create, Edit, Delete)
- ✅ Security Features (Session validation, Self-deletion prevention)
- ✅ Modern UI/UX with responsive design
- ✅ Comprehensive form validation (Client-side + Server-side)
- ✅ Password show/hide toggle
- ✅ Real-time validation feedback

## Quick Start

1. **Database Setup:**
   ```sql
   CREATE DATABASE ci_users;
   ```

2. **Environment Configuration:**
   - Copy `env` to `.env`
   - Update database settings in `.env`:
   ```
   database.default.hostname = localhost
   database.default.database = ci_users
   database.default.username = root
   database.default.password = 
   ```

3. **Run Migrations:**
   ```bash
   php spark migrate
   ```

4. **Start Development Server:**
   ```bash
   php spark serve
   ```

5. **Access the Application:**
   - Register: `http://localhost:8080/register`
   - Login: `http://localhost:8080/login`
   - Users List: `http://localhost:8080/users` (after login)

## Project Structure

```
├── app/
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   └── UserController.php
│   ├── Models/
│   │   └── UserModel.php
│   ├── Views/
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── users_list.php
│   │   ├── create_user.php
│   │   └── edit_user.php
│   └── Database/Migrations/
│       └── CreateUsersTable.php
├── public/
│   └── index.php
└── system/ (CodeIgniter 4 Core)
```

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- CodeIgniter 4

## Security Features

- Password hashing with PHP's `password_hash()`
- Session validation and user existence checks
- Prevention of self-account deletion
- CSRF protection
- Input validation and sanitization

## License

MIT License