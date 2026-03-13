# AquaWatch Portal

Professional water management portal built with PHP, MySQL, HTML/CSS/JS.  This repository contains a working local example suitable for XAMPP/WAMP/MAMP development.

## Features

* User registration & login with password hashing (bcrypt)
* Session management with `httponly` cookies and session fixation protection
* CSRF tokens on all forms
* Simple reporting system (submit, track, view solved)
* Responsive professional UI using blue/white palette and card grid
* Navigation shows/hides `Dashboard` and `Logout` links depending on authentication state
* Idle detection hides private links after 5 minutes of inactivity
* Database access via PDO prepared statements

## Project structure

```text
aquawatch-portal/
├── public/                # public web root
│   ├── assets/            # css & JS
│   ├── includes/          # reusable header/footer
│   ├── index.php
│   ├── login.php
│   ├── register.php
│   ├── dashboard.php
│   ├── report.php
│   ├── track.php
│   ├── solved.php
│   ├── logout.php
├── src/                  # backend libraries
│   ├── config.php        # environment loader / session start
│   ├── db.php            # PDO connection helper
│   ├── auth.php          # login/register/logout logic
│   ├── utils.php         # helpers (CSRF, sanitize, redirect)
├── sql/
│   └── aquawatch_schema.sql
├── .env.example
└── README.md
```

## Getting started

1. Copy `.env.example` to `.env` and set your database credentials and `APP_URL`.
2. Execute the SQL in `sql/aquawatch_schema.sql` to create the database and tables.
   ```sh
   mysql -u root -p < sql/aquawatch_schema.sql
   ```
3. Place the `aquawatch-portal` directory inside your web server's document root (`htdocs` for XAMPP).
4. Start Apache and MySQL, then navigate to `http://localhost/aquawatch-portal/public`.
5. Register a new account and start using the portal.

## Security notes

* Passwords are hashed with `password_hash()`.
* All SQL queries use prepared statements to prevent injection.
* Forms include CSRF tokens and input is sanitized via `htmlspecialchars`.
* Session cookies are `httponly` and `use_strict_mode` is enabled.
* On login the session ID is regenerated; logout destroys the session completely.

## Extending the application

- Add more fields or tables in the schema and update corresponding PHP logic.
- Create API endpoints in `src/` (e.g. `dashboard_data.php`) and call them via AJAX.
- Enhance UI/UX using the existing CSS or by integrating a framework like Tailwind or Bootstrap.

Contributions are welcome — feel free to open issues or pull requests.

---

© 2025 AquaWatch – professional water issue portal. All rights reserved.
