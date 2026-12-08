# Online Football Club Management

A vanilla PHP, MySQL, HTML, CSS and JavaScript project for managing football club users, players, matches and training sessions.

## Requirements
- XAMPP (Apache + MySQL + PHP 8+)
- A modern web browser

## Installation using XAMPP
1. Copy the `football_club_management` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/schema.sql`.
5. Optionally import `database/seed.sql` to add sample players, matches and training sessions.
6. Check `config/database.php`. The default XAMPP values are host `localhost`, database `football_club`, user `root`, and an empty password. Change them if your MySQL configuration differs.
7. Visit `http://localhost/football_club_management/`.
8. Register an account, then log in.

## Main routes
- `/` - redirects to login or dashboard
- `/register.php` - create an account
- `/login.php` - login
- `/dashboard.php` - summary
- `/players.php` - create, read, update and delete players; search players
- `/matches.php` - create, read, update and delete matches
- `/trainings.php` - create, read, update and delete training sessions
- `/api/players_search.php?q=alex` - authenticated JSON player search

## Database
The database contains four required entities: `users`, `players`, `matches`, and `trainings`. Each table has a primary key. The three domain tables have a nullable `created_by` foreign key referencing `users.user_id`, so the system records which logged-in user created a record.

## Security features
- Passwords stored using `password_hash()` and checked using `password_verify()`
- PDO prepared statements for database operations
- Session-based authentication and session ID regeneration at login
- CSRF tokens on POST forms
- Server-side validation
- `htmlspecialchars()` through the `e()` helper when displaying user content

## Notes
- This is an academic starter project. Change sample data before your demonstration.
- For production deployment, use HTTPS, stronger role-based authorization, rate limiting, and environment-based database credentials.


## Player photos and opponent logos

For an existing installation, open phpMyAdmin, select the `football_club` database, choose **Import**, and import `database/image_upload_migration.sql` before using the image upload fields. For a new installation, the updated `database/schema.sql` already includes both image columns. Uploaded images are stored under `assets/images/players/` and `assets/images/teams/`. The dashboard background image is `assets/images/dashboard/dashboard-background.svg`.
