# Smart Event Notification System (SENS)

A university-level event management prototype built with **PHP 8+**, **MySQL**, and **Tailwind CSS**.
Designed to run directly on **XAMPP** — no special configuration needed.

## Features

- **Role-Based Login** — Admin and Student with bcrypt password hashing
- **Admin Dashboard** — Create, view, delete events + RSVP analytics
- **Student Portal** — Browse upcoming events, filter by category, RSVP (Going / Interested / Not Going)
- **Mock Notifications** — Toast alerts + notification history log
- **Responsive UI** — Tailwind CSS (CDN, no build step)

## Setup on XAMPP (Windows)

### 1. Copy the project

Copy or clone this folder into your XAMPP `htdocs` directory:
```
C:\xampp\htdocs\eventsystem\
```

### 2. Start Apache and MySQL

Open **XAMPP Control Panel** and start both **Apache** and **MySQL**.

### 3. Import the database

1. Open **phpMyAdmin** at [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Click **Import** tab
3. Choose the file `event.sql` from this project
4. Click **Go** — this creates the `event_db` database with all tables and demo data

### 4. Open the app

Go to: **[http://localhost/eventsystem/](http://localhost/eventsystem/)**

That's it! The login page will appear.

## Demo Accounts

| Role    | Email                  | Password     |
|---------|------------------------|--------------|
| Admin   | admin@university.edu   | admin123     |
| Student | ali@student.edu        | student123   |
| Student | sara@student.edu       | student123   |
| Student | usman@student.edu      | student123   |

## Database Configuration

If your MySQL uses a different username/password, edit `includes/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'event_db');
define('DB_USER', 'root');    // your MySQL username
define('DB_PASS', '');        // your MySQL password
```

## Project Structure

```
eventsystem/
├── index.php              # Login page (start here)
├── logout.php             # Logout handler
├── event.sql              # Database schema + demo data
├── includes/
│   ├── config.php         # Database connection settings
│   ├── auth.php           # Authentication helpers
│   ├── header.php         # Shared HTML header + toast notifications
│   └── footer.php         # Shared HTML footer
├── admin/
│   └── dashboard.php      # Admin dashboard (create/delete events, analytics)
├── student/
│   └── portal.php         # Student portal (events, filtering, RSVP)
├── api/
│   ├── login.php          # Login API
│   ├── events.php         # Events API (list, upcoming, create, delete)
│   ├── rsvp.php           # RSVP API (update, counts)
│   ├── stats.php          # Dashboard statistics API
│   └── notifications.php  # Notifications API
└── uploads/               # Event poster uploads
```

## Tech Stack

| Layer      | Technology                    |
|------------|-------------------------------|
| Frontend   | HTML5, Tailwind CSS (CDN), Vanilla JavaScript |
| Backend    | PHP 8.x (OOP)                |
| Database   | MySQL 8.0                    |
| Auth       | bcrypt password hashing, PHP sessions |

---

&copy; 2025 SENS — Smart Event Notification System
