# Inkspire

<p align="center">
  <img src="inkspire-html/images/favicon.png" alt="Inkspire logo" width="220">
</p>

<p align="center">
  <strong>A PHP/MySQL e-commerce web application for a creative stationery store.</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-backend-777BB4?logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-database-4479A1?logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/JavaScript-frontend-F7DF1E?logo=javascript&logoColor=black" alt="JavaScript">
  <img src="https://img.shields.io/badge/SCSS-styling-CC6699?logo=sass&logoColor=white" alt="SCSS">
</p>

---

## Overview

**Inkspire** is a full-stack e-commerce web application developed with a traditional PHP backend, a MySQL database, and an HTML/CSS/JavaScript frontend.

The project models a small online stationery store with two main areas:

- a **customer-facing storefront**, where users can browse products, manage their cart, place simulated orders, manage their account, use a wishlist, and open support tickets;
- an **admin back office**, where administrators can manage products, variants, promotions, orders, returns, vendors, support tickets, and production requests.

The application is intended as an educational web development project and as a practical example of a classic PHP/MySQL e-commerce platform.

---

## Screenshots

The following screenshots are stored in the [`imgs/`](imgs/) directory.

<p align="center">
  <img src="imgs/Screenshot%20%2815%29.png" alt="Inkspire screenshot 15" width="90%">
</p>

<details>
<summary>Open screenshot gallery</summary>

<br>

| | |
|---|---|
| <img src="imgs/Screenshot%20%2815%29.png" alt="Inkspire screenshot 15" width="100%"> | <img src="imgs/Screenshot%20%2816%29.png" alt="Inkspire screenshot 16" width="100%"> |
| <img src="imgs/Screenshot%20%2817%29.png" alt="Inkspire screenshot 17" width="100%"> | <img src="imgs/Screenshot%20%2818%29.png" alt="Inkspire screenshot 18" width="100%"> |
| <img src="imgs/Screenshot%20%2819%29.png" alt="Inkspire screenshot 19" width="100%"> | <img src="imgs/Screenshot%20%2820%29.png" alt="Inkspire screenshot 20" width="100%"> |
| <img src="imgs/Screenshot%20%2821%29.png" alt="Inkspire screenshot 21" width="100%"> | <img src="imgs/Screenshot%20%2822%29.png" alt="Inkspire screenshot 22" width="100%"> |
| <img src="imgs/Screenshot%20%2823%29.png" alt="Inkspire screenshot 23" width="100%"> | <img src="imgs/Screenshot%20%2824%29.png" alt="Inkspire screenshot 24" width="100%"> |
| <img src="imgs/Screenshot%20%2825%29.png" alt="Inkspire screenshot 25" width="100%"> | <img src="imgs/Screenshot%20%2826%29.png" alt="Inkspire screenshot 26" width="100%"> |

</details>

---

## Main Features

### Customer Area

- User registration and login
- Product browsing and filtering
- Product detail pages
- Product variants
- Shopping cart management
- Wishlist management
- Simulated checkout flow
- Order summary and order tracking
- Return request management
- User profile management
- Address management
- Payment card management
- Support ticket creation and visualization
- Product reviews and ratings

### Admin Area

- Product management
- Product variant management
- Promotion management
- Order management
- Return management
- Vendor management
- Content management
- Support ticket management and replies
- Production request management

---

## Tech Stack

| Layer | Technologies |
|---|---|
| Backend | PHP |
| Database | MySQL |
| Frontend | HTML, CSS, SCSS, JavaScript |
| Architecture | Server-rendered PHP pages with reusable includes |
| Database schema | `db/db.sql` |

---

## Project Structure

```text
Inkspire/
├── db/                  # Database schema and seed data
├── docs/                # Documentation assets, including ER diagram
├── imgs/                # Application screenshots used in this README
├── include/             # Shared PHP includes and configuration
├── inkspire-html/       # Static frontend assets and HTML prototypes
│   ├── css/
│   ├── images/
│   ├── js/
│   └── *.html
├── *.php                # Main PHP application pages
├── README.md
└── TODO.md
```

---

## Database

The database schema and seed data are available in:

```text
db/db.sql
```

The schema creates and populates the main entities required by the application, including users, groups, products, variants, promotions, carts, wishlists, orders, returns, support tickets, reviews, vendors, carousel entries, and testimonials.

The ER diagram is available here:

<p align="center">
  <img src="docs/er_techweb.png" alt="Inkspire ER diagram" width="90%">
</p>

---

## Local Setup

A typical local setup requires:

- PHP
- MySQL
- a local web server, or the PHP built-in development server

The following instructions are suitable for Ubuntu/WSL.

### 1. Clone the repository

Using SSH:

```bash
git clone git@github.com:Mik1810/Inkspire.git
cd Inkspire
```

Using HTTPS:

```bash
git clone https://github.com/Mik1810/Inkspire.git
cd Inkspire
```

### 2. Install PHP and MySQL

```bash
sudo apt update
sudo apt install php php-cli php-mysql mysql-server
```

Check the installation:

```bash
php -v
mysql --version
```

### 3. Start MySQL

```bash
sudo service mysql start
```

Check the service status:

```bash
sudo service mysql status
```

### 4. Create the database and local user

Enter MySQL as root:

```bash
sudo mysql
```

Then run:

```sql
CREATE DATABASE IF NOT EXISTS `Inkspire`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'inkspire'@'localhost' IDENTIFIED BY 'inkspire';

GRANT ALL PRIVILEGES ON `Inkspire`.* TO 'inkspire'@'localhost';

SET GLOBAL log_bin_trust_function_creators = 1;

FLUSH PRIVILEGES;

EXIT;
```

The `log_bin_trust_function_creators` setting is useful in local development because the SQL dump defines functions, procedures, and triggers.

### 5. Import the database dump

From the repository root:

```bash
mysql -u inkspire -p Inkspire < db/db.sql
```

Password:

```text
inkspire
```

To verify the import:

```bash
mysql -u inkspire -p Inkspire
```

Then:

```sql
SHOW TABLES;
EXIT;
```

### 6. Configure the PHP database connection

The database configuration is stored in:

```text
include/config.inc.php
```

For the local setup above, use:

```php
<?php

    $config['skin'] = "inkspire-html";
    $config['dashboard'] = "admin";

    $config['user'] = "inkspire";
    $config['password'] = "inkspire";
    $config['host'] = "localhost";
    $config['dbname'] = "Inkspire";

?>
```

### 7. Run the application

From the repository root:

```bash
php -S 0.0.0.0:8000
```

Then open:

```text
http://localhost:8000
```

Useful entry points:

```text
http://localhost:8000/index.php
http://localhost:8000/shop.php
http://localhost:8000/cart.php
http://localhost:8000/login.php
http://localhost:8000/login_admin.php
```

---

## Demo Accounts

The SQL dump includes some demo users.

### Admin

```text
email: admin@example.com
password: admin
```

### Standard User

```text
email: michael@example.com
password: password123
```

These credentials are intended only for local testing.

---

## Security Notes

This project is an educational application and should not be deployed as-is in a production environment.

Before any real deployment, the project would require additional hardening, including:

- stronger authentication and session handling;
- complete input validation and sanitization review;
- CSRF protection on state-changing requests;
- stricter SQL injection protection review;
- stricter XSS protection review;
- improved password and credential management;
- safer handling of payment-related data;
- environment-based configuration for secrets;
- removal of development/debug files;
- HTTPS and secure cookie configuration.

The checkout and payment flow should be considered simulated and educational.

---

## Roadmap

Possible future improvements:

- add Docker support for easier local deployment;
- move configuration to environment variables;
- add automated tests;
- improve authentication and authorization checks;
- improve frontend responsiveness;
- add a more structured routing layer;
- separate business logic from presentation logic;
- improve error handling;
- add installation screenshots;
- document the admin workflows more extensively.

---

## Disclaimer

Inkspire is a university/educational project. It demonstrates the structure and behavior of a small e-commerce system, but it is not production-ready without additional security, testing, and architectural work.

---

## License

No license has been specified yet.
