# 🚀 CodeIgniter User Management System - Client Setup Guide

This guide will help you set up the CodeIgniter User Management System on your local PC.

## 📋 Prerequisites

Before you begin, make sure you have the following installed on your PC:

### Required Software:
1. **PHP 7.4 or higher** - [Download PHP](https://www.php.net/downloads.php)
2. **MySQL 5.7 or higher** - [Download MySQL](https://dev.mysql.com/downloads/mysql/)
3. **Git** - [Download Git](https://git-scm.com/downloads)
4. **Composer** - [Download Composer](https://getcomposer.org/download/)

### Alternative: Use XAMPP (Recommended for beginners)
- **XAMPP** - [Download XAMPP](https://www.apachefriends.org/download.html)
  - Includes PHP, MySQL, and Apache in one package
  - Much easier to set up

## 🔧 Installation Steps

### Step 1: Clone the Repository
```bash
git clone [YOUR_GITHUB_REPOSITORY_URL]
cd codeigniter
```

### Step 2: Install Dependencies
```bash
composer install
```

### Step 3: Database Setup

#### Option A: Using MySQL Command Line
1. Open MySQL command line or phpMyAdmin
2. Create database:
```sql
CREATE DATABASE ci_users;
```

#### Option B: Using phpMyAdmin (if using XAMPP)
1. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
2. Click "New" to create a new database
3. Name it `ci_users`
4. Click "Create"

### Step 4: Environment Configuration
1. Copy the environment template:
```bash
copy env.example .env
```

2. Edit the `.env` file and update these settings:
```env
# Database Configuration
database.default.hostname = localhost
database.default.database = ci_users
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.port = 3306

# App Configuration
app.baseURL = 'http://localhost:8080/'
```

### Step 5: Run Database Migrations
```bash
php spark migrate
```

### Step 6: Start the Development Server
```bash
php spark serve
```

### Step 7: Access the Application
Open your browser and go to: `http://localhost:8080`

## 🎯 Available Features

### For Regular Users:
- **Register**: `http://localhost:8080/register`
- **Login**: `http://localhost:8080/login`

### For Admin Users (after login):
- **Users List**: `http://localhost:8080/users`
- **Create New User**: `http://localhost:8080/create`
- **Edit User**: `http://localhost:8080/edit/{user_id}`
- **Delete User**: `http://localhost:8080/delete/{user_id}`

## 🔐 Default Login (if needed)
After running migrations, you can create your first admin user by registering at `/register`.

## 🛠️ Troubleshooting

### Common Issues:

#### 1. "Class 'CodeIgniter\CLI\CLI' not found"
**Solution**: Run `composer install` to install dependencies.

#### 2. "Database connection failed"
**Solution**: 
- Check if MySQL is running
- Verify database credentials in `.env` file
- Make sure database `ci_users` exists

#### 3. "Permission denied" errors
**Solution**: 
- Make sure `writable/` folder has write permissions
- On Windows: Right-click folder → Properties → Security → Edit permissions

#### 4. "Port 8080 already in use"
**Solution**: 
- Use a different port: `php spark serve --port=8081`
- Or stop the service using port 8080

#### 5. "Composer not found"
**Solution**: 
- Install Composer from [getcomposer.org](https://getcomposer.org/download/)
- Or use XAMPP which includes Composer

### XAMPP Users:
1. Start Apache and MySQL from XAMPP Control Panel
2. Place project in `C:\xampp\htdocs\codeigniter`
3. Access via `http://localhost/codeigniter/public`

## 📞 Support

If you encounter any issues:
1. Check this troubleshooting guide
2. Verify all prerequisites are installed
3. Check the application logs in `writable/logs/`
4. Contact the developer with specific error messages

## 🎉 Success!

Once everything is set up, you should see:
- ✅ Registration form working
- ✅ Login functionality working
- ✅ User management features working
- ✅ Form validation working
- ✅ Modern, responsive UI

## 📝 Notes

- The application uses MySQL database
- All passwords are securely hashed
- Session management is handled automatically
- The application is production-ready
- All forms have client-side and server-side validation

---

**Happy coding! 🚀**
