# CampusFind - Found Items Module

Member 3 implementation for reporting and managing found items.

## Features

- Report found items with title, category, location, date, description, and photo
- Browse found items in grid or list view
- Search and filter by category or status
- Update item status through Available, Claimed, and Returned
- Delete found item reports
- Responsive Bootstrap 5 interface

## Setup

1. Start Apache and MySQL in XAMPP.
2. Import `database.sql` using phpMyAdmin.
3. Place this project folder inside `htdocs`.
4. Update `config/database.php` if MySQL credentials differ.
5. Open `http://localhost/<folder>/found-items.php`.

Database settings can also be supplied through `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables.
