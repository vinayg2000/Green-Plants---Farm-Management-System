# Green Plants - Farm Management System

## Overview

Green Plants is a web-based farm management application designed to help farmers store and manage their plantation details digitally. Features include user registration/login, farmer profiles, land records, seeding/seasonal crop data, and tips.

## Tech Stack

- **Backend**: PHP 7+ with MySQLi
- **Database**: MySQL (port 3308 recommended)
- **Frontend**: HTML5, CSS3, JavaScript, Google Fonts
- **Server**: Apache (XAMPP recommended)

## Database Schema

Database name: `farmpr`
Tables:

- `logs`: Users (user_id, username, email, pass-md5)
- `farmer`: Farmer details (user_id, fname, lname, gender, age, phone, address...)
- `land`: Land records (id, farmername, land_own acres, district, taluk...)
- `seeding`: Crop/seeding (id, year, season, acres, crops, fertilizer, prices...)

SQL scripts in `/sql/` folder.

## File Structure

```
p2php/
├── index.php                 # Landing page
├── style.css                 # Global styles
├── Assets/                   # Images (plant icons, etc.)
├── Login_Signup/             # login.php, signup.php, CSS
├── Main/                     # Main app pages (account.php, plantation.php, register.php, etc.)
└── php/                      # Backend logic
│   ├── connect.php           # DB connection (localhost:3308, root/ShahulNoor@123, farmpr)
│   ├── login.php             # Auth
│   ├── reg.php               # User reg
│   ├── profile.php           # View profile
│   ├── farmer.php            # Add farmer details
│   ├── land.php              # Add land
│   ├── seeding.php           # Add seeding data
│   ├── *.php                 # Updates, deletes
└── sql/                      # DB schemas (*.sql)
```

## Setup & Run

1. **Install XAMPP**: https://apachefriends.org
2. Start **Apache** & **MySQL** in XAMPP Control Panel.
3. Copy project to `C:\xampp\htdocs\p2php`.
4. Open phpMyAdmin (`localhost/phpmyadmin`):
   - Create DB `farmpr`.
   - Import all `/sql/*.sql`.
5. Verify `php/connect.php` credentials.
6. Open **http://localhost/p2php/index.php**.
7. Register → Login → Manage data.

**Dev Server Alternative** (if PHP in PATH): `php -S localhost:8000` then localhost:8000/index.php.

## Features

- User authentication (MD5 - update to secure hash in prod).
- CRUD for farmer, land, seeding records.
- Forms for updates/deletes.
- Responsive design with plant-themed UI.

## Usage

- **Home**: index.php - Intro & nav.
- **Login/Register**: Authenticate.
- **Dashboard**: Main/ pages - Register farmer/land, add seasonal data.
- **Tips**: Main/tips.php - Farming tips.

## Notes

- Passwords use MD5 (insecure; use password_hash()).
- MySQL port 3308 (XAMPP default sometimes).
- No Composer; plain PHP.

## Troubleshooting

- DB connection fail: Check creds/port.
- No PHP: Add to PATH or use XAMPP.
- Errors: Enable `error_reporting(E_ALL);` in PHP.

Built for finalfarmproject - 5th sem.
