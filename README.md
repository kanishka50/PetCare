# PetCare

A Laravel-based pet shop e-commerce platform with integrated veterinary clinic appointment booking, prescription management, and pharmacy dispensing system.

## Features

- **E-Commerce Shop** - Browse and purchase pet food, toys, accessories, and grooming supplies
- **Appointment Booking** - Book veterinary appointments with queue management
- **Prescription Management** - Vets can write prescriptions during consultations
- **Pharmacy Dispensing** - Track and dispense medicines with stock management
- **Multi-Role System** - Admin, Vet, Cashier, Pharmacy, and Customer roles

## Tech Stack

- **Backend:** Laravel 12.x, PHP 8.2+
- **Admin Panel:** Filament PHP v3.3
- **Database:** MySQL 8.0+
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **Payment:** Stripe

## Requirements

- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js & NPM

## Developer Setup

### 1. Clone & Install

```bash
git clone <repo-url>
cd pet-shop
composer install
npm install
```

### 2. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` with your database credentials:

```
DB_DATABASE=pet_shop_db
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Database Setup

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

This will create all tables and seed sample data including users, products, services, medicines, and pets.

### 4. Build Assets & Run

```bash
npm run build
php artisan serve
```

Visit `http://localhost:8000`

---

## Seeded Test Accounts

All accounts use password: **`password`**

### Staff Accounts

| Role | Email | Panel URL |
|------|-------|-----------|
| Admin | admin@petcareshop.lk | /admin |
| Pharmacy | pharmacy@petcareshop.lk | /pharmacy |
| Cashier | cashier@petcareshop.lk | /cashier |

### Veterinarian Accounts

| Name | Email | Specialization | Panel URL |
|------|-------|----------------|-----------|
| Dr. Amal Perera | dr.amal@petcare.lk | Small Animal Medicine | /vet |
| Dr. Kumari Silva | dr.kumari@petcare.lk | Veterinary Surgery | /vet |
| Dr. Rashid Fernando | dr.rashid@petcare.lk | Veterinary Dentistry | /vet |
| Dr. Nishani Jayawardena | dr.nishani@petcare.lk | Diagnostic Medicine & Imaging | /vet |

### Customer Accounts

| Name | Email | Pets |
|------|-------|------|
| Dilshan Wickramasinghe | dilshan@example.com | Bruno (Dog), Milo (Cat) |
| Sachini Ratnayake | sachini@example.com | Luna (Dog) |
| Kasun Bandara | kasun@example.com | Simba (Cat), Rocky (Dog) |
| Nimali Perera | nimali@example.com | Bella (Dog), Coco (Bird) |

---

## Seeded Sample Data

| Data | Count |
|------|-------|
| Product Categories | 7 |
| Brands | 7 |
| Products (with variants & images) | 12 |
| Service Types | 26 (across 8 categories) |
| Medicine Categories | 8 |
| Medicines (with variants) | 19 |
| Pets | 7 |
| System Settings | 11 |

---

## Database Migrations

19 clean migration files in correct FK-dependency order. Run `php artisan migrate:fresh --seed` to reset everything.

## Storage Images

Product, category, brand, service, and vet images are stored in `storage/app/public/`. Run `php artisan storage:link` to make them publicly accessible.
