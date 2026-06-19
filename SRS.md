# CafePOS - Software Requirements Specification (SRS)

Version: 1.0

---

# 1. Introduction

## 1.1 Purpose

Dokumen ini menjelaskan kebutuhan fungsional dan non-fungsional dari aplikasi CafePOS.

Dokumen digunakan sebagai acuan pengembangan, pengujian, dan deployment sistem.

---

## 1.2 Scope

CafePOS adalah aplikasi Point of Sale berbasis web untuk cafe yang mencakup:

* Manajemen User
* Manajemen Menu
* Manajemen Meja
* Transaksi Pesanan
* Kitchen Display System
* Pembayaran
* Laporan Penjualan

---

## 1.3 Definitions

| Term    | Description              |
| ------- | ------------------------ |
| POS     | Point of Sale            |
| KDS     | Kitchen Display System   |
| Owner   | Pemilik usaha            |
| Cashier | Kasir                    |
| Kitchen | Staff dapur atau barista |
| Order   | Pesanan pelanggan        |

---

# 2. Overall Description

## 2.1 Product Perspective

CafePOS merupakan aplikasi web yang digunakan oleh:

* Owner
* Cashier
* Kitchen Staff

Aplikasi dapat diakses menggunakan:

* Desktop
* Laptop
* Tablet
* Smartphone

---

## 2.2 User Characteristics

### Owner

Kemampuan:

* Dasar penggunaan komputer

Kebutuhan:

* Dashboard
* Laporan
* Monitoring

---

### Cashier

Kemampuan:

* Operasional kasir

Kebutuhan:

* Membuat pesanan
* Menerima pembayaran

---

### Kitchen Staff

Kemampuan:

* Mengoperasikan layar dapur

Kebutuhan:

* Melihat pesanan
* Mengubah status pesanan

---

# 3. Functional Requirements

---

# FR-001 Authentication

## Description

Pengguna dapat login ke sistem.

## Actors

* Owner
* Cashier
* Kitchen

## Acceptance Criteria

* User memasukkan email.
* User memasukkan password.
* Sistem memvalidasi kredensial.
* Sistem mengarahkan ke dashboard sesuai role.

---

# FR-002 Logout

## Description

Pengguna dapat keluar dari sistem.

## Acceptance Criteria

* Session dihapus.
* User diarahkan ke halaman login.

---

# FR-003 User Management

## Description

Owner dapat mengelola user.

## Actors

* Owner

## Actions

* Create User
* Update User
* Delete User
* Activate User
* Deactivate User

---

# FR-004 Category Management

## Description

Owner dapat mengelola kategori menu.

## Actors

* Owner

## Actions

* Create Category
* Update Category
* Delete Category

---

# FR-005 Menu Management

## Description

Owner dapat mengelola menu cafe.

## Actors

* Owner

## Actions

* Create Menu
* Update Menu
* Delete Menu
* Upload Photo
* Change Status

## Validation

* Nama wajib diisi.
* Harga wajib lebih besar dari 0.

---

# FR-006 Table Management

## Description

Owner dapat mengelola meja.

## Actors

* Owner

## Actions

* Create Table
* Update Table
* Delete Table

## Status

* Available
* Occupied
* Reserved

---

# FR-007 Create Order

## Description

Kasir membuat pesanan baru.

## Actors

* Cashier

## Flow

1. Pilih meja.
2. Pilih menu.
3. Tentukan quantity.
4. Simpan pesanan.

## Result

Order tersimpan dengan status:

Pending

---

# FR-008 Manage Order Item

## Description

Kasir dapat mengelola item pesanan.

## Actions

* Add Item
* Update Quantity
* Delete Item
* Add Notes

---

# FR-009 Order Calculation

## Description

Sistem menghitung nilai transaksi.

## Formula

Subtotal = Σ(item subtotal)

Total = Subtotal + Tax - Discount

---

# FR-010 Kitchen Display

## Description

Kitchen melihat pesanan masuk.

## Actors

* Kitchen

## Information

* Order Number
* Table
* Items
* Notes

---

# FR-011 Update Order Status

## Description

Kitchen mengubah status pesanan.

## Status

Pending

Processing

Ready

Completed

Cancelled

---

# FR-012 Payment Processing

## Description

Kasir menerima pembayaran.

## Actors

* Cashier

## Methods

* Cash
* Transfer
* QRIS

## Result

Status Order = Completed

---

# FR-013 Receipt Generation

## Description

Sistem menghasilkan struk transaksi.

## Content

* Order Number
* Date
* Items
* Quantity
* Total
* Payment Method

---

# FR-014 Transaction History

## Description

Kasir dan owner dapat melihat riwayat transaksi.

## Filter

* Date
* Order Number
* Payment Method

---

# FR-015 Dashboard

## Description

Owner melihat ringkasan bisnis.

## Widgets

* Sales Today
* Sales This Month
* Total Transactions
* Best Selling Menus

---

# FR-016 Reports

## Description

Owner melihat laporan.

## Reports

### Sales Report

* Daily
* Weekly
* Monthly
* Yearly

### Product Report

* Best Selling
* Least Selling

---

# 4. Non Functional Requirements

# NFR-001 Performance

Response halaman:

≤ 2 detik

---

# NFR-002 Security

* Authentication Required
* Role Based Access Control
* CSRF Protection
* Password Hashing

---

# NFR-003 Reliability

* Data transaksi tidak boleh hilang.
* Sistem harus mendukung rollback database.

---

# NFR-004 Availability

Target uptime:

99%

---

# NFR-005 Scalability

Sistem harus mampu menangani:

* 10 User Aktif Bersamaan
* 1.000 Transaksi per Hari

---

# 5. Permissions Matrix

| Module          | Owner | Cashier | Kitchen |
| --------------- | ----- | ------- | ------- |
| Dashboard       | ✓     | ✗       | ✗       |
| User Management | ✓     | ✗       | ✗       |
| Categories      | ✓     | ✗       | ✗       |
| Menus           | ✓     | ✗       | ✗       |
| Tables          | ✓     | ✓       | ✗       |
| POS             | ✗     | ✓       | ✗       |
| Kitchen Display | ✗     | ✗       | ✓       |
| Payment         | ✗     | ✓       | ✗       |
| Reports         | ✓     | ✗       | ✗       |

---

# 6. Technical Requirements

## Backend

Laravel 12

---

## Frontend

Blade + Alpine.js

---

## Database

MySQL 8+

---

## Authentication

Laravel Breeze

---

## Authorization

Spatie Permission

---

## Deployment

Linux VPS

Nginx

PHP 8.4+

MySQL 8+

---

# 7. MVP Definition

Produk dianggap MVP apabila:

* Login berjalan
* User Management berjalan
* Menu Management berjalan
* Table Management berjalan
* Order Management berjalan
* Kitchen Display berjalan
* Payment berjalan
* Receipt berjalan
* Dashboard berjalan
* Reports berjalan

Status:

Ready for Pilot Testing
