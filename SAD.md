# CafePOS - System Architecture Document (SAD)

Version: 1.0

---

# 1. Architecture Overview

CafePOS menggunakan arsitektur Monolithic Web Application.

Semua komponen berjalan dalam satu aplikasi Laravel.

```text
Client Browser
       |
       v
+----------------+
| Laravel App    |
+----------------+
       |
       v
+----------------+
| MySQL Database |
+----------------+
```

---

# 2. Technology Stack

## Backend

* PHP 8.4+
* Laravel 12

---

## Frontend

* Blade
* Alpine.js
* Tailwind CSS

---

## Database

* MySQL 8+

---

## Authentication

* Laravel Breeze

---

## Authorization

* Spatie Permission

---

## Server

* Nginx
* Linux Ubuntu

---

# 3. High Level Modules

## Authentication Module

Responsibilities:

* Login
* Logout
* Session Management

---

## User Management Module

Responsibilities:

* User CRUD
* Role Assignment

---

## Category Module

Responsibilities:

* Category CRUD

---

## Menu Module

Responsibilities:

* Menu CRUD
* Upload Images

---

## Table Module

Responsibilities:

* Manage Cafe Tables

---

## Order Module

Responsibilities:

* Create Order
* Update Order
* Order Status

---

## Kitchen Module

Responsibilities:

* Display Incoming Orders
* Update Order Status

---

## Payment Module

Responsibilities:

* Record Payments
* Generate Receipts

---

## Reporting Module

Responsibilities:

* Sales Reports
* Product Reports

---

# 4. Application Layers

## Presentation Layer

Responsibilities:

* Blade Views
* UI Components

Examples:

* Login Page
* Dashboard Page
* POS Page

---

## Controller Layer

Responsibilities:

* Receive HTTP Requests
* Validate Requests
* Call Services

Examples:

```php
AuthController
OrderController
PaymentController
MenuController
```

---

## Service Layer

Responsibilities:

* Business Logic

Examples:

```php
OrderService
PaymentService
ReportService
KitchenService
```

---

## Repository Layer (Optional)

Responsibilities:

* Database Abstraction

Examples:

```php
OrderRepository
MenuRepository
```

---

## Data Layer

Responsibilities:

* Eloquent Models

Examples:

```php
User
Menu
Order
Payment
```

---

# 5. Folder Structure

```text
app
├── Http
│   ├── Controllers
│   ├── Requests
│   └── Middleware
│
├── Models
│
├── Services
│
├── Policies
│
├── Enums
│
└── Helpers

resources
├── views
├── js
└── css

database
├── migrations
├── seeders
└── factories
```

---

# 6. User Flow

## Login Flow

User
↓
Login Form
↓
Authentication
↓
Redirect Based On Role

---

## Order Flow

Customer
↓
Cashier Creates Order
↓
Order Saved
↓
Kitchen Receives Order
↓
Kitchen Updates Status
↓
Cashier Receives Payment
↓
Receipt Generated
↓
Report Updated

---

# 7. Security Design

## Authentication

Laravel Session Authentication

---

## Password Storage

Hash Password menggunakan:

```php
Hash::make()
```

---

## Authorization

Role Based Access Control

Roles:

* Owner
* Cashier
* Kitchen

---

## Protection

* CSRF Protection
* SQL Injection Protection
* XSS Protection

---

# 8. Reporting Architecture

Reports generated from:

orders
order_items
payments

Aggregations:

* SUM()
* COUNT()
* GROUP BY()

---

# 9. Deployment Architecture

```text
Internet
    |
    v
Nginx
    |
    v
Laravel Application
    |
    v
MySQL Database
```

---

# 10. Future Architecture

Phase 2:

Inventory Module

Phase 3:

Recipe Management

Phase 4:

QR Ordering

Phase 5:

Multi Branch

Phase 6:

SaaS Multi Tenant

---

# 11. MVP Architecture Scope

Modules Included:

✓ Authentication

✓ User Management

✓ Categories

✓ Menus

✓ Tables

✓ Orders

✓ Kitchen Display

✓ Payments

✓ Reports

Modules Excluded:

✗ Inventory

✗ Customer Management

✗ Loyalty Program

✗ Multi Branch

✗ SaaS

Status:

Architecture Approved For Development
