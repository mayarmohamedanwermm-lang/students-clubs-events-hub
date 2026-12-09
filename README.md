# CampusConnect - Students Clubs & Events Hub

A PHP and MySQL web application for discovering university clubs, joining clubs, browsing events, and registering for events.

## Live Deployment

- Live Website: https://students-clubs-events-hub.onrender.com
- Hosting: Render (Docker)
- Database: TiDB Cloud (MySQL-compatible)
- Backend: PHP 8.2
- Database Connection: TLS encryption
- Latest Release: v1.0.1

## Requirements

- PHP 8.1+
- MySQL 8+
- XAMPP
- Git
- Composer for automated testing

## Run Locally with XAMPP

1. Copy the project into the XAMPP htdocs folder.
2. Start Apache and MySQL.
3. Open phpMyAdmin.
4. Import database/schema.sql.
5. Copy config/database.example.php to config/database.php.
6. Configure your local database credentials.
7. Open the project through localhost.

## Demo Accounts

Register a student account through the website.
An authorized database administrator can assign the admin role to a dedicated demo account.

Log out and log back in after changing the role.

## Implemented MVP Features

- Student registration, login and logout.
- Password hashing and CSRF protection.
- PDO prepared statements.
- Browse and search student clubs.
- Join and leave clubs.
- Browse and search events.
- Register and cancel event registrations.
- Prevent duplicate registrations.
- Event capacity enforcement.
- Automatic waiting-list promotion.
- Admin event creation.
- Student dashboard.
- Responsive user interface.

## Automated Testing and CI

The project uses PHPUnit, HTTP integration tests,
Gherkin scenarios and GitHub Actions.

## Final Testing Results

- PHPUnit: 39 passing tests.
- Assertions: 73 passed.
- Gherkin: 5 scenarios and 17 steps passed.
- HTTP integration: 154 requests.
- Reported combined code coverage: 98.61%.
- GitHub Actions: Successful.
- All four MVP epics verified locally.
- Main application features manually tested on Render.
- Admin event creation verified.
- Automatic waiting-list promotion verified.

## Security

- Password hashing.
- Prepared SQL statements.
- CSRF protection.
- Role-based authorization.
- TLS database connection.
- Database credentials stored in environment variables.

A full production security audit is outside the current project scope.

## Project Management

- Jira: 20 user stories across four MVP epics.
- Four development sprints.
- 37 assigned work items.
- Sprint goals and velocity reporting.
- Definition of Done.
- Sprint 4 retrospective.
- User feedback documentation.
- AI usage log.

## Releases

- v1.0: First official release.
- v1.0.1: Final deployment release.

## Team

- Fady Adel - Scrum Master
- Lydia Meshil - Product Owner
- Mayar Mohamed - Developer
- Anas Nameer - Developer
