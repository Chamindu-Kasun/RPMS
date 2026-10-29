# RPMS - Research Project Management System

A role-based web application for managing the individual research projects of
fourth-year undergraduate students (MIT4301 Independent Study, UCSC).

## Requirements
- XAMPP 8.2 (Apache 2.4, PHP 8.2, MariaDB 10.4, phpMyAdmin)
- Git

## Local setup
1. Clone the repository into `C:\xampp\htdocs\rpms`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. In phpMyAdmin (http://localhost/phpmyadmin), import `database/schema.sql`,
   then `database/seed.sql`.
4. Change the `rpms_app` password (phpMyAdmin > User accounts).
5. Copy `config/config.sample.php` to `config/config.php` and enter the same password.
6. Open http://localhost/rpms/public/db-test.php - it should say **Connected**.

Sample accounts use the password `Rpms@2026` (development only).

## Folder structure
| Folder | Purpose |
|---|---|
| `app/` | PHP application code: Core, Controllers, Models, Views |
| `config/` | Configuration (`config.php` is not committed) |
| `database/` | `schema.sql` and `seed.sql` |
| `public/` | The only folder the browser needs: front controller and assets |
| `storage/uploads/` | Uploaded documents (not committed) |
| `ui/` | Static HTML/CSS screens from Chapter 2 |
| `docs/` | Portfolio material |
