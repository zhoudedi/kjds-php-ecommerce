# ShopFlow — PHP E-Commerce Platform

> 🛍️ A full-stack e-commerce web application built with **PHP 8 + MySQL**, featuring AI-assisted development via Claude Code and OpenClaw.

[![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?logo=mysql)](https://mysql.com)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)

---

## ✨ Features

| Module | Description |
|--------|-------------|
| 🛍️ Product Catalog | Browse by category, full-text search, pagination |
| 🛒 Shopping Cart | Add/update/remove items, real-time stock check |
| 📦 Order Management | Checkout flow, order history, status tracking |
| 🔐 Authentication | Register, login, session-based auth, route protection |
| 🗂️ Database | Normalized schema with foreign keys, seed data included |
| 📱 Responsive UI | Mobile-friendly layout with modern CSS |

---

## 🏗️ Project Structure

```
php-ecommerce/
├── public/              # Web root (index.php + .htaccess)
│   └── index.php        # Front controller / router
├── src/
│   ├── Controllers/     # Business logic (Auth, Product, Cart, Order)
│   ├── Models/          # Data layer (PDO, CRUD wrappers)
│   ├── Views/           # PHP templates (auth, products, cart, orders)
│   └── Middleware/      # Auth guard
├── config/
│   └── database.php     # App config & constants
├── database/
│   └── schema.sql       # DDL + seed data
└── assets/
    ├── css/style.css    # Main stylesheet
    └── js/main.js       # Client-side enhancements
```

---

## 🚀 Quick Start

### Prerequisites
- PHP 8.1+
- MySQL 8.0+
- Apache with `mod_rewrite` **or** PHP built-in server

### 1. Clone & Configure

```bash
git clone https://github.com/YOUR_USERNAME/php-ecommerce.git
cd php-ecommerce
```

Edit `config/database.php` or set environment variables:

```bash
export DB_HOST=localhost
export DB_NAME=ecommerce
export DB_USER=root
export DB_PASS=your_password
```

### 2. Import Database

```bash
mysql -u root -p < database/schema.sql
```

### 3. Run (Development)

```bash
# PHP built-in server
php -S localhost:8080 -t public/

# Or point Apache/Nginx document root to public/
```

Open `http://localhost:8080`

### Default Admin Account
| Field | Value |
|-------|-------|
| Email | `admin@shopflow.dev` |
| Password | `Admin@123` |

---

## 🤖 AI-Assisted Development

This project was built using an **AI-driven development workflow**:

- **Claude Code** — Architecture design, multi-file code generation, refactoring
- **OpenClaw** — Automated code review, bug detection, and test generation
- **Multi-Agent Coordination** — Requirement decomposition → code generation → integration testing

> Daily token consumption: ~150,000–200,000 tokens across the development cycle.

---

## 📸 Screenshots

| Page | Preview |
|------|---------|
| Product Listing | Responsive grid with category filter & search |
| Product Detail | Image, description, stock status, add to cart |
| Shopping Cart | Item list with inline quantity update |
| Checkout | Address form with order summary |
| Order History | Status badges and order details |

---

## 🛣️ Roadmap

- [ ] Payment gateway integration (Stripe / WeChat Pay)
- [ ] Admin dashboard (product/order management)
- [ ] Product reviews & ratings
- [ ] Coupon & discount system
- [ ] Email notifications

---

## 📄 License

MIT © 2025 ShopFlow
