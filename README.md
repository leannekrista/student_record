# Student Record System

This project follows the mission and system requirements shown in your image:

- Functional database-driven web app using **PHP and MySQL**
- Database name: **school_db**
- Table name: **students**
- Secure login using **PHP Sessions**
- Add student form using **HTML POST**
- Dynamic student records table/grid
- Update and Delete buttons for each record
- All database queries use **PDO prepared statements**

## Default Login
- **Username:** admin
- **Password:** admin123

## Setup Steps (XAMPP/WAMP/Laragon)
1. Copy the `student_record_system` folder into your web server directory:
   - XAMPP: `htdocs`
   - WAMP: `www`
   - Laragon: `www`
2. Start **Apache** and **MySQL**.
3. Open **phpMyAdmin**.
4. Create/import the database using `database.sql`.
5. Update `config.php` if your MySQL username/password is different.
6. Open the project in your browser:
   - `http://localhost/student_record_system/login.php`

## Files Included
- `login.php` - login page using PHP sessions
- `logout.php` - destroys session
- `index.php` - add, view, update, and delete student records
- `config.php` - database settings
- `database.sql` - database and sample table/data
- `includes/db.php` - PDO connection
- `includes/auth.php` - authentication/session checking
- `includes/functions.php` - helper functions
- `assets/style.css` - styling

## Notes
- For a real deployment, replace the demo login with a users table and hashed passwords.
- This project is ready for submission or demonstration and can be extended with more student fields if needed.
