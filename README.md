# Budget Tracker Web Application

A PHP + MySQL budget tracker to manage income and expenses with full CRUD operations.

## Features
- User sign up and sign in authentication
- Add income and expense transactions
- Categorize each transaction
- View all entries in a table
- Edit and delete existing transactions
- Auto-calculate total income, total expenses, and remaining balance

## Tech Stack
- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL
- Local server: XAMPP

## Project Structure
- index.php
- db.php
- auth.php
- signup.php
- signin.php
- logout.php
- insert.php
- update.php
- delete.php
- assets/css/style.css
- assets/js/script.js
- assets/images/
- includes/header.php
- includes/footer.php
- database.sql

## Setup (XAMPP)
1. Copy `budget-tracker` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin and import `database.sql`.
4. Verify `db.php` credentials:
   - host: `127.0.0.1`
   - user: `root`
   - password: `` (blank by default in XAMPP)
5. Run the app at:
   - `http://localhost/budget-tracker/`

## Notes
- This project uses prepared statements for DB operations.
- Both client-side and server-side validation are included.
- Each user's transactions are isolated after login.
