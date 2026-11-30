
# Payroll & Personnel Management System

A web-based Payroll & Personnel Management System built with Laravel to manage company branches, departments, job titles, employees, user accounts, and monthly salaries.

The system provides role-based access control, salary management, Excel reports, and automated email notifications to simplify payroll operations.

## Features

### Personnel Management
- **Branch Management:** Create and manage company branches.
- **Department Management:** Organize departments under each branch.
- **Job Title Management:** Manage job titles for different branches.
- **Employee Management:** Add, update, view, and manage employee records.
- **Employee Photo Upload:** Upload and store employee profile photos.
- **Employee Email Management:** Add and manage employee email addresses.

### Authentication & Authorization
- **User Authentication:** Login and logout functionality.
- **Role-Based Access Control:** Separate Admin and Salary Editor permissions.
- **Admin Role:** Manage system data, users, salary months, and salary reports.
- **Salary Editor Role:** Enter salaries for employees in open salary months only.

### Payroll Management
- **Salary Month Management:** Create, open, and close salary months.
- **Salary Entry:** Enter employee salaries for available open salary months.
- **Monthly Salary Reports:** View employee salaries for a selected month.
- **Excel Export:** Export monthly salary reports to Excel files.

### Email Notifications
- **Individual Salary Emails:** Send monthly salary details to individual employees.
- **Bulk Salary Emails:** Send salary notifications to all eligible employees.
- **Queue Processing:** Process email notifications in the background using Laravel Queues.
- **HTML Email Templates:** Send formatted monthly salary details.

### Search & Filtering
- Search employees by name.
- Filter employees by branch and department.
- Filter salary records by salary month.

## Technologies Used

- PHP 8.3
- Laravel 13
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- Bootstrap Icons
- Laravel Excel (Maatwebsite)
- SMTP Mail Configuration
- Laravel Queue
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

5. Create a MySQL database and configure your database credentials in the `.env` file.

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

10. Start the Laravel development server:

    ```bash
    php artisan serve
    ```

11. Start the queue worker to process background email jobs:

    ```bash
    php artisan queue:work
    ```

## Email Configuration

To enable email notifications, configure your SMTP settings in the `.env` file.

Example using Gmail SMTP:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_SCHEME=null
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Payroll System"
```

**Note:** Replace the example credentials with your own Gmail address and Google App Password. Never upload your actual `.env` file or email credentials to GitHub.

## Developer

**Mariam Taha**

- GitHub: [Mariamtaha422](https://github.com/Mariamtaha422)
- LinkedIn: [Mariam Taha](https://linkedin.com/in/mariam-taha-72a047294)

---

This project was developed as a practical web development project to apply Laravel fundamentals, database relationships, CRUD operations, authentication, role-based access control, payroll management, Excel exports, and email notifications.
