# LexGuard — Criminal Management System

A full PHP + MySQL Criminal Management System built for academic submission.

**Project by:** SK. NADIRUL HAQUE NADIR
**ID:** 11230121155
**Semester:** 6th

---

## Features

- **Authentication:** Register, Login, Logout (passwords hashed with bcrypt — never stored in plain text)
- **Two roles:**
  - **Admin** — full access: add, view, search, edit, delete ANY criminal record; manage police officer accounts (promote/demote/delete)
  - **Police Officer** — can add, edit, delete criminal records; can change their own name/station from "My Profile"
- **Full CRUD** on criminal records: Create, Read, Update, Delete
- **Search & filter** criminal records by name/address/description, case status, and crime type
- **Court details:** each record stores court name, judgement date, and punishment/verdict
- **Case statuses:** Under Trial, Guilty, Not Guilty, Bailed
- **Dashboard** with:
  - Live stat cards (total records, guilty, not guilty, bailed, officers)
  - Pie chart: crime type distribution
  - Donut chart: case status breakdown
  - Line chart: arrests over time (trend)
- **Photo upload** for criminal records
- **Theme:** Navy blue / Black / White / Gold — law enforcement styling
- 10 pre-loaded sample criminal records with different crimes, punishments, bail/guilty/not-guilty outcomes

---

## Requirements

- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL/MariaDB + PHP 7.4 or higher, PHP 8 recommended)

---

## Setup Instructions (XAMPP)

### 1. Copy the project folder
Copy the entire `criminal_management` folder into your XAMPP `htdocs` directory:
```
C:\xampp\htdocs\criminal_management        (Windows)
/Applications/XAMPP/htdocs/criminal_management   (Mac)
```

### 2. Start Apache and MySQL
Open the XAMPP Control Panel and click **Start** next to both **Apache** and **MySQL**.

### 3. Create the database
1. Open your browser and go to `http://localhost/phpmyadmin`
2. Click the **Import** tab
3. Choose the file `database.sql` from this project folder
4. Click **Go**

This creates the database `criminal_management_system` with all tables, 10 crime categories, and 10 sample criminal records.

### 4. Create your login accounts
Open your browser and visit:
```
http://localhost/criminal_management/setup_admin.php
```
This safely creates two ready-to-use accounts:

| Role  | Email                  | Password    |
|-------|------------------------|-------------|
| Admin | admin@999              | Admin@999   |
| Police| d.reyes@police.gov     | Police@999  |

**After it runs successfully once, delete `setup_admin.php`** from the folder (or just leave it — running it again only resets those two passwords, it won't duplicate accounts).

You can also just go to `register.php` and create your own accounts from scratch instead.

### 5. Login
Go to:
```
http://localhost/criminal_management/login.php
```
Login with the admin or police account above.

---

## Folder Structure

```
criminal_management/
│
├── index.php              -> redirects to login/dashboard
├── login.php               -> login page
├── register.php             -> create new admin/police account
├── logout.php
├── setup_admin.php          -> one-time script to create default accounts
├── dashboard.php             -> stats + charts
├── criminals.php             -> list/search/filter/delete records
├── add_criminal.php           -> create new record
├── edit_criminal.php          -> update existing record
├── view_criminal.php          -> view single record detail
├── profile.php                -> edit own name/station/password
├── manage_users.php            -> ADMIN ONLY: manage all accounts
├── database.sql                -> import this into phpMyAdmin
│
├── includes/
│   ├── db_connect.php          -> MySQL connection settings
│   ├── auth.php                 -> session/login helper functions
│   ├── header.php                -> shared navbar
│   └── footer.php                -> shared footer
│
├── assets/
│   └── css/style.css             -> all styling (navy/black/white/gold theme)
│
└── uploads/                       -> uploaded criminal photos are stored here
```

---

## Changing Database Credentials

If your MySQL has a username/password other than the XAMPP default (`root` / empty password), edit:
```
includes/db_connect.php
```

---

## Notes on the Sample Data

The 10 sample criminal names used (Victor Marlowe, Selena Crowe, Marcus Doyle, Isabella Kane, Adrian Voss, Camille Foster, Tobias Crane, Aurora Sinclair, Damian Holt, Elena Vance) are original fictional names created for this academic project — they are not drawn from any existing copyrighted book or media.

## Security Notes

- Passwords are hashed using PHP's `password_hash()` (bcrypt) — never stored or displayed in plain text.
- All database queries use prepared statements to prevent SQL injection.
- All output is escaped with `htmlspecialchars()` to prevent XSS.
- The `uploads/` folder blocks execution of script files for safety.
- This project is for **academic/educational demonstration only** and should not be used to store real criminal justice data in production without further hardening (HTTPS, rate-limiting, audit logging, role-based field permissions, etc).
