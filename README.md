
# Payroll & Personnel Management System

A web-based Payroll and Personnel Management System built with Laravel to manage company branches, departments, job titles, employees, and monthly salaries.

## Features

- **Branch Management:** Create and manage company branches.
- **Department Management:** Organize departments under each branch.
- **Job Title Management:** Manage job titles for different branches.
- **Employee Management:** Add, update, view, and manage employee records.
- **Employee Photo Upload:** Upload and store employee profile photos.
- **User Authentication:** Login and logout functionality.
- **Role-Based Access Control:** Separate Admin and Salary Editor permissions.
- **Salary Month Management:** Open and close salary months.
- **Salary Management:** Enter and manage employee salaries for open salary months.
- **Employee Search:** Search and filter employees by name, branch, department, and salary month.

## Technologies Used

- PHP
- Laravel
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- Git & GitHub

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/Mariamtaha422/payroll-system.git
   ```

2. Navigate to the project directory:

   ```bash
   cd payroll-system
   ```

3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```bash
   cp .env.example .env
   ```

5. Configure your MySQL database in the `.env` file.

6. Generate the application key:

   ```bash
   php artisan key:generate
   ```

7. Run database migrations:

   ```bash
   php artisan migrate
   ```

8. Create the storage link:

   ```bash
   php artisan storage:link
   ```

9. Install frontend dependencies:

   ```bash
   npm install
   npm run build
   ```

10. Start the development server:

    ```bash
    php artisan serve
    ```

## Developer

**Mariam Taha**

- GitHub: https://github.com/Mariamtaha422
- LinkedIn: https://linkedin.com/in/mariam-taha-72a047294

---

This project was developed as a practical web development project to apply Laravel, database relationships, CRUD operations, authentication, and role-based access control.
