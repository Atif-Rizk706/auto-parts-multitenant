# Auto Parts Multi-Tenant System

## 🚀 Overview
This is a *Laravel project* built with *Modular Architecture, supporting **Multi-Tenant* functionality to manage a car spare parts marketplace.

---

## ✨ Features
- 🔑 User authentication (Register/Login)
- 👥 Multiple user roles (Customer, Vendor, Service Center)
- 🛒 Spare parts management (buying & selling)
- 🚗 Car management (link cars to users/vendors)
- 🛠 Service centers (maintenance, repairs)
- 🚚 Towing (Wench) service

---

## ⚙️ Installation
```bash
# clone repository
git clone https://github.com/your-username/auto-parts-multitenant.git
cd auto-parts-multitenant

# install dependencies
composer install

# copy environment file
cp .env.example .env

# generate application key
php artisan key:generate

# run migrations
php artisan migrate

# serve application
php artisan serve
