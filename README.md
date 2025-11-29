<h1 align="center">🛒 MoonShine – Laravel Game Shop & Payment System</h1>

<p align="center">
  <strong>A lightweight Laravel-based digital shop for selling game items, VIP packages, and Steam-related services.</strong><br>
  <em>Published as a portfolio project. Not licensed for commercial or production use.</em>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Framework-Laravel-red?style=for-the-badge">
  <img src="https://img.shields.io/badge/Language-PHP%20%7C%20MySQL-blue?style=for-the-badge">
  <img src="https://img.shields.io/badge/Frontend-Blade%20%7C%20Bootstrap-blueviolet?style=for-the-badge">
  <img src="https://img.shields.io/badge/Payments-Zarinpal-success?style=for-the-badge">
  <img src="https://img.shields.io/badge/Status-Showcase%20Only-yellow?style=for-the-badge">
</p>

---

## 📌 Overview

**MoonShine** is a lightweight web shop built with Laravel, designed for selling digital gaming items, VIP subscriptions, and Steam-related services.  
The platform includes a full shop flow, cart system, order management, payment integration, and an admin dashboard.

This repository is released **exclusively as a portfolio project** to demonstrate Laravel development, backend structure, and payment gateway integration.  
It is **not licensed for commercial or production use**.

---

## ✨ Features

### 🛒 Shop System
- Product listing with price, description, and images  
- Product categories  
- Single product page  
- Add to cart  
- Update item quantity  
- User-specific shopping cart  

### 🧺 Cart System
- Add items with validation  
- Remove items  
- Update quantity  
- User-protected operations  

### 📦 Order System
- Create orders  
- Price calculation  
- Store payment authority ID  
- Order status (paid / unpaid)  
- User order history  
- Prevent users from accessing others’ orders  

### 💳 Payment Gateway (Zarinpal)
- Create payment request  
- Callback handling  
- Payment verification  
- Update order status  
- Clear cart after successful payment  

### 🔐 Authentication
- Login / Register  
- User profile page  
- Password update  
- VIP system using a dedicated model  

### 🛠 Admin Panel
- Manage users  
- Manage products  
- Manage categories  
- Manage orders  
- Update user status, VIP, balance, etc.  

### 🔔 Notifications
- System notifications using `laravel-notify`  
- Success / error messages across the shop  

---

## 🛠 Tech Stack

| Category | Technology |
|----------|------------|
| Backend | Laravel 9 (PHP 8) |
| Frontend | Blade + Bootstrap |
| Database | MySQL |
| Payment | Zarinpal REST API |
| Packages | laravel-notify, zarinpal |
| Auth | Laravel UI |
| Encoding | UTF8MB4 (Persian-friendly) |

---

## 🧱 Architecture (Simplified)

```text
MoonShine/
 ├── app/
 │   ├── Models/
 │   │   ├── Product.php
 │   │   ├── Category.php
 │   │   ├── Order.php
 │   │   ├── Cart.php
 │   │   ├── Admin.php
 │   │   └── CasVipBuyers.php
 │   ├── Http/
 │   │   └── Controllers/
 │   │       ├── Shop/
 │   │       ├── Admin/
 │   │       └── Auth/
 ├── resources/
 │   └── views/
 │       ├── shop/
 │       ├── admin/
 │       └── auth/
 ├── public/
 ├── routes/
 │   └── web.php
 ├── database/
 │   ├── migrations/
 │   └── seeders/
 ├── README.md
 └── .env.example
```

---

## 🚀 Getting Started (Local Development)

> This project is intended for local development and review only.  
> Not suitable for production deployment.

### Requirements
- PHP 8  
- Composer  
- MySQL  
- Git  

---

### 1️⃣ Clone the repository

```bash
git clone https://github.com/alirezabehnamnik/moonshine.git
cd moonshine
```

---

### 2️⃣ Create a new `.env` file

```bash
cp .env.example .env
```

---

### 3️⃣ Install dependencies

```bash
composer install
```

---

### 4️⃣ Generate application key

```bash
php artisan key:generate
```

---

### 5️⃣ Run migrations

```bash
php artisan migrate
```

---

### 6️⃣ Seed optional data (if available)

```bash
php artisan db:seed
```

---

### 7️⃣ Start the development server

```bash
php artisan serve
```

```
http://localhost:8000
```

---

## 🧹 Useful Artisan Commands

```bash
php artisan migrate:fresh
php artisan optimize
php artisan config:clear
php artisan route:list
```

---

## ⚠ License & Usage Restrictions

This project is **NOT open-source** and is provided strictly for **portfolio and educational purposes**.

You MAY NOT:
- Use commercially  
- Deploy publicly  
- Resell or redistribute  
- Use in real-world products  

You MAY:
- Read the code  
- Learn from it  
- Use for interviews  

---

## 👤 Author

**Alireza Behnamnik**  
Full Stack Developer  
Email: info@Alirezabehnamnik.com  
Portfolio: https://Alirezabehnamnik.com
