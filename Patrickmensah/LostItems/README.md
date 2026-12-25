# Lost Items Module (CampusFind)

This module lets users **report** and **manage** lost items on campus.

## Features
- Report a lost item (with optional photo upload)
- View all reported lost items
- Search/filter by keyword, category, and status
- View item details and reporter contact info
- Edit item reports
- Update item status (`Pending`, `Found`, `Returned`)
- Delete reports

## Tech Stack
- HTML, CSS, Bootstrap 5
- JavaScript (vanilla)
- PHP (MySQLi)
- MySQL

## Setup
1. Copy the `campusfind` project folder into your web server directory (e.g. XAMPP `htdocs`).
2. Start **Apache** and **MySQL**.
3. Create/import the database:
   - Open phpMyAdmin
   - Import `database.sql` (located in this folder)
4. Check database credentials in `db.php`:
   - `DB_HOST` (default: `localhost`)
   - `DB_USER` (default: `root`)
   - `DB_PASS` (default: empty)
   - `DB_NAME` (default: `campusfind`)
5. Open in your browser:
   - `http://localhost/campusfind/Patrickmensah/LostItems/`

## Files
- `index.php` - List/manage lost items
- `report.php` - Report a lost item
- `view.php` - View item details
- `edit.php` - Edit an item report
- `delete.php` - Delete an item report
- `update_status.php` - Update item status
- `db.php` - Database connection
- `database.sql` - Database/table schema + sample data
- `assets/css/style.css` - Custom styles
- `assets/js/script.js` - Client-side validation/interactions
- `uploads/` - Uploaded item photos
