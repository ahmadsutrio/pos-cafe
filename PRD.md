# CafePOS - Product Requirement Document (PRD)

## Product Information

| Item              | Value                               |
| ----------------- | ----------------------------------- |
| Product Name      | CafePOS                             |
| Version           | 1.0                                 |
| Type              | Web Application                     |
| Target Market     | Cafe, Coffee Shop, Restaurant Kecil |
| Development Stage | MVP                                 |

---

# Product Overview

CafePOS adalah aplikasi Point of Sale berbasis web yang membantu operasional cafe mulai dari pencatatan pesanan, pengelolaan meja, komunikasi dengan dapur, pembayaran, hingga pelaporan penjualan.

Sistem dirancang untuk menggantikan proses manual yang menggunakan kertas sehingga operasional menjadi lebih cepat, akurat, dan terukur.

---

# Problem Statement

Permasalahan yang sering terjadi pada cafe:

* Pesanan ditulis manual.
* Kesalahan pencatatan pesanan.
* Dapur terlambat menerima pesanan.
* Sulit melihat laporan penjualan.
* Sulit mengetahui menu terlaris.
* Tidak ada monitoring performa usaha.

---

# Goals

## Business Goals

* Membantu digitalisasi operasional cafe.
* Mengurangi kesalahan pesanan.
* Mempermudah monitoring bisnis.

## User Goals

Kasir:

* Membuat transaksi lebih cepat.

Kitchen:

* Menerima pesanan secara real-time.

Owner:

* Mendapat laporan otomatis.

---

# User Roles

## Owner

Hak Akses:

* Dashboard
* User Management
* Menu Management
* Category Management
* Table Management
* Transaction Management
* Reports
* Settings

---

## Cashier

Hak Akses:

* POS
* Table Management
* Payment
* Transaction History

---

## Kitchen Staff

Hak Akses:

* Kitchen Display System
* Update Order Status

---

# Business Flow

Customer Datang
↓
Kasir Memilih Meja
↓
Kasir Membuat Pesanan
↓
Pesanan Masuk Ke Kitchen
↓
Kitchen Memproses Pesanan
↓
Kitchen Menandai Pesanan Selesai
↓
Kasir Menerima Pembayaran
↓
Struk Dicetak
↓
Laporan Terbentuk

---

# Features

## Authentication

### Login

* Login menggunakan email
* Login menggunakan password

### Logout

* Logout sistem

---

## User Management

* Create User
* Update User
* Delete User
* Activate User
* Deactivate User
* Assign Role

---

## Category Management

* Create Category
* Update Category
* Delete Category

Contoh:

* Coffee
* Non Coffee
* Food
* Dessert

---

## Menu Management

* Create Menu
* Update Menu
* Delete Menu
* Upload Photo
* Search Menu
* Activate Menu
* Deactivate Menu

Field:

* Name
* Category
* Price
* Description
* Image

---

## Table Management

* Create Table
* Update Table
* Delete Table

Status:

* Available
* Occupied
* Reserved

---

## POS

### Order Creation

* Select Table
* Select Order Type
* Add Menu
* Remove Menu
* Update Quantity
* Add Notes

### Calculation

* Subtotal
* Tax
* Discount
* Total

---

## Kitchen Display System

### View Orders

* Pending Orders
* Processing Orders
* Ready Orders

### Update Status

* Pending
* Processing
* Ready
* Completed
* Cancelled

---

## Payment

### Payment Method

* Cash
* Transfer
* QRIS

### Features

* Calculate Change
* Save Payment

---

## Receipt

* Print Receipt
* Download PDF

---

## Reports

### Sales Reports

* Daily
* Weekly
* Monthly
* Yearly

### Menu Reports

* Best Selling Menu
* Least Selling Menu

### Export

* PDF
* Excel

---

# MVP Scope

Fitur yang wajib tersedia:

* Authentication
* User Management
* Category Management
* Menu Management
* Table Management
* POS
* Kitchen Display System
* Payment
* Receipt
* Reports

---

# Non Functional Requirements

## Performance

* Response Time < 2 Seconds

## Security

* Authentication Required
* Authorization Based Access

## Availability

* 99% Uptime

---

# Future Roadmap

## Inventory Management

* Ingredients
* Stock
* Supplier

## Recipe Management

* Menu Recipes
* Automatic Stock Reduction

## Membership

* Customer Data
* Reward Points

## QR Menu

* Scan Menu
* Digital Menu

## Self Ordering

* Customer Order From Table

## Multi Branch

* Branch Management

## SaaS

* Subscription
* Billing
