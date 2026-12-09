# Students Clubs & Events Hub

A PHP + MySQL web application for discovering university clubs, joining clubs, browsing events, and registering for events.
## Live Deployment

- Live Website: https://students-clubs-events-hub.onrender.com
- Hosting: Render (Docker)
- Database: TiDB Cloud (MySQL-compatible)
- Backend: PHP 8.2
- Security: TLS encrypted database connection

All main MVP features have been manually tested on the live website.
## Requirements
- PHP 8.1+
- MySQL 8+
- XAMPP (Apache + PHP + MySQL) recommended
- Git

## Run locally with XAMPP
1. Copy this folder into `C:\xampp\htdocs\students-clubs-events-hub`.
2. Start Apache and MySQL from XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/schema.sql`.
5. Edit `config/database.php` if your MySQL username/password differ.
6. Open `http://localhost/students-clubs-events-hub/public/`.

## Demo accounts
Register a normal student through the website. To make an admin, run:
```sql
UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
```
Log out and log back in.

## Implemented starter MVP
- Student registration, login and logout
- Password hashing, PDO prepared statements and CSRF tokens
- Browse clubs and join/leave clubs
- Browse events and register/cancel
- Capacity enforcement and waiting-list promotion in a database transaction
- Admin event creation
- Responsive basic UI

## Important
This is a development starter, not a production deployment. Before public release, configure HTTPS, secure database credentials, backups, email verification/password reset if required, and review authorization/security. Add automated tests and CI before calling the release v1.0.


## Automated Testing

The project uses PHPUnit for automated testing
and GitHub Actions for continuous integration.

## Final Testing Results

- PHPUnit: 39 tests passed.
- Assertions: 73 passed.
- Gherkin: 5 scenarios and 17 steps passed.
- Reported combined code coverage: 98.61%.
- All four MVP epics verified locally.
- Admin authorization verified.
- Automatic waiting-list promotion verified.
- Public deployment security review is pending.
## Project Management

- Jira: 20 completed user stories across four MVP epics.
- All 37 work items have assigned team members.
- GitHub release: v1.0.
