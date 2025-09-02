# CodeIgniter 4 User Management System - Setup Guide


## Current Status
 Server is running on http://localhost:8080
 Login page is accessible
 Database setup needed

## Quick Setup Steps

1. **Database Setup**
   - Install MySQL if not already installed
   - Create database: CREATE DATABASE ci_users;
   - Update credentials in .env file

2. **Run Migrations**
   php spark migrate

3. **Test the Application**
   - Visit http://localhost:8080
   - Register a new user
   - Login and test functionality

## Features Available
- User Registration
- User Login/Logout
- User Management (List/Edit/Delete)
- Session Management
- Input Validation
- Password Hashing

## Project Structure
- Controllers: UserController.php
- Models: UserModel.php
- Views: login.php, register.php, users_list.php, edit_user.php
- Database: Migration for users table
- Routes: Configured in Routes.php


## Database Setup Instructions

1. **Install MySQL** (if not already installed)
   - Download from: https://dev.mysql.com/downloads/mysql/
   - Or use XAMPP/WAMP for easier setup

2. **Create Database**
   - Open MySQL client or phpMyAdmin
   - Run: CREATE DATABASE ci_users;
   - Or use the provided setup_database.sql file

3. **Update Database Credentials**
   - Edit .env file and update:
     database.default.username = your_username
     database.default.password = your_password

4. **Run Migrations**
   php spark migrate

## Testing the Application

1. **Start Server** (if not already running)
   php spark serve

2. **Visit Application**
   http://localhost:8080

3. **Test Features**
   - Register a new user
   - Login with credentials
   - View users list
   - Edit/Delete users
   - Logout

## Troubleshooting

- **Database Connection Error**: Check MySQL is running and credentials are correct
- **Migration Errors**: Ensure database exists and user has permissions
- **Server Won't Start**: Check if port 8080 is available
- **Composer Issues**: Try --prefer-dist flag or check internet connection

## Next Steps

- Add more features (user roles, profile management)
- Improve UI with CSS frameworks
- Add email verification
- Implement password reset
- Add API endpoints
- Deploy to production server
