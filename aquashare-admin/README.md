# AquaShare Buea — Admin Module (PHP/MySQL)

A self-contained LAMP-stack admin dashboard for the **AquaShare Buea**
community water-supply platform. Scope: **Dirty-South, Buea**.

## Stack
- PHP 7.4+ (PDO_MySQL, password_hash/bcrypt)
- MySQL 5.7+ / MariaDB 10.3+
- Plain HTML5 + responsive CSS (no JS framework, no build step)
- Works out of the box on **XAMPP**, **WAMP**, **MAMP**, or any LAMP host.

## Folder layout
```
aquashare-admin/
├── index.php              redirects to dashboard
├── login.php              admin sign in
├── logout.php             ends session
├── dashboard.php          KPIs + weekly chart + recent activity
├── users.php              search / suspend / activate / delete users
├── suppliers.php          approve / reject / delete suppliers
├── requests.php           filter by status, change status, delete
├── feedback.php           moderate reviews + resolve complaints
├── assets/css/style.css   sidebar layout, cards, tables, badges
├── includes/
│   ├── config.php         DB credentials (EDIT THIS)
│   ├── db.php             PDO singleton
│   ├── auth.php           session, CSRF, helpers
│   ├── header.php         sidebar + topbar
│   └── footer.php
└── sql/schema.sql         tables + seed data (incl. default admin)
```

## Setup (XAMPP example)

1. Copy the `aquashare-admin/` folder into `htdocs/`
   (so the URL becomes `http://localhost/aquashare-admin/`).
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Open **phpMyAdmin** → Import → choose `sql/schema.sql` → Go.
4. If your MySQL root password is not blank, edit `includes/config.php`
   and update `DB_USER` / `DB_PASS`.
5. Visit `http://localhost/aquashare-admin/` in your browser.

## Default admin login
```
Email:    admin@aquashare.cm
Password: admin123
```
**Change this immediately in production** (run the SQL below with a
hash generated via `php -r "echo password_hash('your-new-pass', PASSWORD_BCRYPT);"`):
```sql
UPDATE admins SET password_hash = '$2y$10$...' WHERE email = 'admin@aquashare.cm';
```

## Features
| Module | Capabilities |
|---|---|
| **Authentication** | Email/password, bcrypt hashing, session-based, CSRF tokens, logout |
| **Dashboard Overview** | Total users / suppliers / requests / completed; weekly request bar chart; recent activity feed |
| **User Management** | Search; suspend / reactivate; delete |
| **Supplier Management** | Search; approve / reject / reset / delete |
| **Requests** | Filter by status; inline status change; delete |
| **Reviews & Complaints** | Hide / show / delete reviews; advance complaint status; delete |
| **UI/UX** | Sidebar nav, mobile burger menu, responsive cards & tables, badge system |

## Security notes
- All forms protected by CSRF tokens (`includes/auth.php`).
- All queries use **PDO prepared statements** (no SQL injection).
- All output escaped with `e()` (no XSS).
- Passwords hashed with **bcrypt** via `password_hash`.
- For production: enable HTTPS, set `session.cookie_secure=1`,
  `session.cookie_httponly=1`, and restrict DB user privileges.

## Integration with other AquaShare modules
This module **only** ships the admin schema and admin UI. The same MySQL
database (`aquashare_buea`) is intended to be shared with:
- the **user-facing module** (request water, browse suppliers, leave reviews)
- the **supplier module** (accept/fulfill requests, view ratings)

Those modules read from / write to the same `users`, `suppliers`,
`requests`, `reviews`, `complaints` tables defined here.
