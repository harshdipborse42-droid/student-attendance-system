# Student Attendance Management System

A simple, efficient web-based application built with PHP and MySQL for managing student attendance.

## Features

- **Home Page**: Overview of the system with information on report generation.
- **Portfolio**: Detailed app information and features.
- **Contact**: Team section with 4 profile cards.
- **Admin Panel**: Manage user accounts (Staff & Students).
- **Staff Panel**: Mark daily attendance for students.
- **Student Panel**: View personal attendance progress and history.

## Setup Instructions (XAMPP)

1. **Download and Install XAMPP**: Ensure you have XAMPP installed on your machine.
2. **Copy Project Files**:
   - Extract the `attendance_system.zip` file.
   - Copy the `attendance_system` folder to your XAMPP installation directory, usually `C:\xampp\htdocs\`.
3. **Database Setup**:
   - Start **Apache** and **MySQL** from the XAMPP Control Panel.
   - Open your browser and go to `http://localhost/phpmyadmin/`.
   - Create a new database named `attendance_db`.
   - Select the `attendance_db` database and click on the **Import** tab.
   - Choose the `database.sql` file located inside the `attendance_system` folder and click **Go**.
4. **Access the Website**:
   - Open your browser and navigate to `http://localhost/attendance_system/`.

## Demo Credentials

| Role    | Username | Password |
|---------|----------|----------|
| Admin   | admin    | admin123 |
| Staff   | staff    | staff123 |
| Student | student  | student123 |

## Project Structure

- `/admin`: Admin dashboard and user management.
- `/staff`: Staff attendance marking interface.
- `/student`: Student progress dashboard.
- `/css`: Stylesheets for the application.
- `config.php`: Database connection settings.
- `database.sql`: SQL schema for database initialization.
