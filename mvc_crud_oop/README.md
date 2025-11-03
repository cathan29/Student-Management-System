# PHP CRUD MVC OOP with PDO – Complete Project

## Requirements
- PHP 8+
- MariaDB/MySQL
- Apache (XAMPP recommended)

## Setup
1. Create the database by importing `database.sql` in your MariaDB (phpMyAdmin or CLI).
2. Update DB credentials in `app/config/Database.php` if needed.
3. Put the project folder inside your web root (e.g. `C:\xampp\htdocs\mvc_crud_oop`).
4. Visit: `http://localhost/mvc_crud_oop/public/index.php`

## Endpoints
- List/Paginate (GET): `/public/ajax/student_ajax.php?search=&page=1&perPage=10&sort=fullname&dir=ASC`
- Create (POST): `/public/ajax/student_ajax.php` with form fields:
  - `action=create`
  - `student_id`, `fullname`, `phone` (optional), `course_code` (optional)
- Update (POST): fields:
  - `action=update`, `id`, (plus any of: `student_id`, `fullname`, `phone`, `course_code`)
- Delete (POST): fields:
  - `action=delete`, `id`

## Notes
- The table component is vanilla JS using `fetch` and a very simple UI.
- Validation uses regex for `student_id` pattern `ABC-2025-001` and simple PH mobile format for phone (`09xxxxxxxxx`).

## Pretty URLs (Optional)
You can set up Apache `.htaccess` routing if you want a nicer front controller pattern.
