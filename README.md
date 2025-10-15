# Small Restaurant Ordering System

A simple, XAMPP‑friendly PHP + MySQL project with HTML5/CSS3/JS frontend. Uses PDO and a minimal session-based admin area.

## Quick Start (XAMPP)
1. Copy the folder `small-restaurant-ordering-system` into `htdocs`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open **phpMyAdmin** and import `sql/db.sql`.
4. Update `config/config.php` DB credentials if needed (defaults assume XAMPP: user `root`, no password).
5. Visit:
   - Public site: `http://localhost/small-restaurant-ordering-system/public/`
   - Admin area: `http://localhost/small-restaurant-ordering-system/admin/`

**Admin Login**  
- Username: `admin`  
- Password: `admin123`

## Features
- Public pages: Home, About, Menu, Place Order, Order Status, Contact.
- Admin pages: Login, Dashboard, Add Menu Item, Manage Menu (edit/delete), Manage Orders (update status), Customers.
- Simple schema per brief (single item per order row): Each selected item becomes a separate order ID.
- Status flow: Pending → Preparing → Ready → Completed (or Cancelled).

## Tech
- Frontend: HTML5, CSS3, JavaScript
- Backend: PHP (PDO)
- DB: MySQL
- Local server: XAMPP

## Version Control
A `.gitignore` is provided. Initialize a repo in this folder:
```
git init
git add .
git commit -m "Initial commit"
```
