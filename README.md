# Django Girls Sierra Leone Community Platform

A PHP and MySQL community management system that continues the Django Girls authentication project from Assignment 1. The platform brings member accounts, learning progress, workshops, discussions, mentoring and administrator reporting into one responsive app.

## Run with XAMPP

1. Copy this folder to `C:\xampp\htdocs\dg-auth`.
2. In the XAMPP Control Panel, start **Apache** and **MySQL**.
3. Review `config.php`. The default XAMPP database connection is `localhost`, user `root`, and a blank password. Change it if your local MySQL setup differs.
4. Visit `http://localhost/dg-auth/`. On first use, the app creates the database and tables, upgrades an existing Assignment 1 `users` table in place, and adds starter resources and sample events when those lists are empty. Alternatively, import `database.sql` through phpMyAdmin first.
5. Create the first administrator using **XAMPP Shell**:

   ```text
   cd C:\xampp\htdocs\dg-auth
   php create-admin.php
   ```

   The script asks for an email, name and password. Existing members can be promoted by entering their email. No default administrator password is included.

6. Create a member account from the home page and sign in. Administrators can use the dedicated `admin-login.php` page or the existing member login; successful administrator sign-in opens `admin.php`.

## Features

- Secure registration and login with password hashing, prepared statements, CSRF tokens, session ID rotation, idle timeout and temporary failed-login lockout.
- Personal dashboard with interest-aware resource suggestions, learning progress, upcoming bookings and participation totals.
- Editable member profiles, optional mentor listing and validated profile-picture upload (JPG, PNG or WebP, maximum 2 MB).
- Event discovery, registration and cancellation; administrators can record attendance and member participation.
- Resource library with categories and member-specific completion tracking.
- Community discussion board with replies, mentor requests and a mentor inbox.
- Role-protected administration with a dedicated administrator sign-in, member search and pagination, account/role management, event and resource publishing/editing, attendance tracking, discussion/reply moderation and mentorship request decisions.
- Administrator account controls include password resets and safeguards that prevent removing the last active administrator.
- Admin analytics with 30-day, 90-day and 12-month monthly activity breakdowns for new members, event sign-ups and attendance, resource completions, discussions, replies and mentorship requests; export the selected activity report or download event and member CSV reports.
- Responsive layout with accessible labels, focus states and mobile navigation.

## Main routes

| Page | Purpose |
|---|---|
| `index.php` | Organisation landing page |
| `register.php`, `login.php`, `logout.php` | Member access |
| `dashboard.php`, `profile.php` | Personal account and progress |
| `events.php`, `resources.php` | Workshops and learning |
| `community.php` | Discussions and mentorship |
| `admin-login.php` | Dedicated administrator sign-in |
| `admin.php` | Administrator dashboard, management and reports |

## Database model

`users` connects to `event_registrations`, `resource_progress`, `discussions`, `replies` and `mentorship_requests`. `events` connect to registrations. `resources` connect to member progress. Foreign keys cascade safely when dependent content is removed. The app upgrades existing databases in place with event/resource publication fields, resource difficulty and distinct mentorship statuses; existing mentorship records are mapped from their previous statuses without deleting data. The schema is in `database.sql`.

## Project details

- PHP 8.1+ with PDO MySQL; MySQL or MariaDB.
- Assignment 1 database: `djangogirls_auth`.
- Student: Jonathan Moriwah, BSEM, Semester 5, ID 905005058.
- Assignment 1 GitHub repository: [jmstAr001/db-auth](https://github.com/jmstAr001/db-auth).
- System URL for local demonstration: `http://localhost/dg-auth/`.

The local URL works only on a computer running this XAMPP project. A public server URL must be configured separately before presenting the app to remote users. Change database credentials and enable HTTPS before deployment. The bundled student identity is carried forward from the Assignment 1 project and should be checked before submission.
