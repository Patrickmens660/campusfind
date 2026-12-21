# CampusFind – Claims Management Module

**Developer:** Joel Odartey Lamptey  
**Index Number:** BC/ITS/24/138  
**Role:** Member 5 – Claims Management

## 1. Overview

The Claims Management Module allows students to submit claims for found items, track their claim statuses, and receive decisions from authorised reviewers.

## 2. Features

### Student Features

- View available found items.
- Submit claims for found items.
- Provide explanations to support claims.
- View submitted claims and their statuses.

### Reviewer and Administrator Features

- View submitted claims.
- Review claim details.
- Approve or reject pending claims.
- Automatically mark approved items as Claimed.
- Automatically reject other pending claims for the same item after approval.

## 3. Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Fetch API

## 4. Database Setup

The module uses the shared `campusfind` database.

1. Ensure the `users` and `found_items` tables exist.
2. Open phpMyAdmin.
3. Select the `campusfind` database.
4. Execute the SQL script in `database/claims.sql`.

## 5. Authentication Requirements

The module depends on the shared authentication system.

- Students require `$_SESSION['user_id']`.
- Reviewers and administrators require `$_SESSION['user_id']` and `$_SESSION['user_role']`.
- Accepted reviewer roles are `admin` and `reviewer`.

## 6. Accessing the Module

Student Claims Page:

`http://localhost/campusfind/member-5-claims/claims.php`

Reviewer Dashboard:

`http://localhost/campusfind/member-5-claims/manage-claims.php`

## 7. Database Configuration

The module connects through the shared database configuration:

`ANDY KOFI ESHUN BC-ITS-24-186/config/database.php`

## 8. Integration Note

The authentication developer must ensure that the final login system provides the session variables required by this module.

## 9. Developer Information

**Name:** Joel Odartey Lamptey  
**Index Number:** BC/ITS/24/138  
**Contribution:** Claims Management Module
