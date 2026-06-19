# CafePOS - WIREFRAME DOCUMENT

Version: 1.0

---

# Sitemap

```text
Authentication
└── Login

Owner
├── Dashboard
├── Users
├── Categories
├── Menus
├── Tables
├── Reports
└── Settings

Cashier
├── POS
├── Transactions
└── Tables

Kitchen
└── Kitchen Display
```

---

# Layout Structure

## Desktop Layout

```text
+---------------------------------------------------------+
| Navbar                                                  |
+-------------+-------------------------------------------+
| Sidebar     | Content Area                              |
|             |                                           |
|             |                                           |
|             |                                           |
+-------------+-------------------------------------------+
```

---

# Authentication

## Login Page

### Purpose

Mengautentikasi pengguna.

### Components

* Logo
* Email Input
* Password Input
* Login Button

### Wireframe

```text
+--------------------------------------+
|              CafePOS                 |
+--------------------------------------+

Email

[____________________]

Password

[____________________]

[ Login ]

+--------------------------------------+
```

### Actions

* Submit Login
* Validation Error

---

# Dashboard

## Dashboard Page

### Purpose

Memberikan ringkasan performa cafe.

### Components

* Sales Today
* Transactions Today
* Revenue This Month
* Best Selling Menu
* Sales Chart

### Wireframe

```text
+---------------------------------------------------+
| Dashboard                                         |
+---------------------------------------------------+

+-----------+-----------+-----------+-----------+
| Sales     | Orders    | Revenue   | Best Menu |
+-----------+-----------+-----------+-----------+

+---------------------------------------------------+
| Sales Chart                                       |
+---------------------------------------------------+

+---------------------------------------------------+
| Top Selling Menus                                 |
+---------------------------------------------------+
```

### Actions

* View Reports

---

# Users

## User List Page

### Components

* Search
* Add User Button
* User Table

### Wireframe

```text
+---------------------------------------------------+
| Users                                [+ Add User] |
+---------------------------------------------------+

[ Search User ]

-----------------------------------------------------

| Name | Email | Role | Status | Action |
|------|-------|------|--------|--------|

-----------------------------------------------------
```

### Actions

* Create User
* Edit User
* Delete User

---

## User Form

### Components

* Name
* Email
* Password
* Role
* Status

### Wireframe

```text
Name

[________________]

Email

[________________]

Password

[________________]

Role

[ Owner ▼ ]

Status

[ Active ▼ ]

[ Save ]
```

---

# Categories

## Category List

```text
+---------------------------------------------------+
| Categories                          [+ Add]       |
+---------------------------------------------------+

| Name | Description | Action |
```

### Actions

* Create
* Edit
* Delete

---

# Menus

## Menu List

### Components

* Search
* Filter Category
* Add Menu

### Wireframe

```text
+---------------------------------------------------+
| Menus                               [+ Add Menu]  |
+---------------------------------------------------+

Search

[____________________]

-----------------------------------------------------

| Photo | Name | Category | Price | Status |
```

### Actions

* Create Menu
* Edit Menu
* Delete Menu
* Activate Menu
* Deactivate Menu

---

## Menu Form

### Components

* Name
* Category
* Description
* Price
* Image
* Status

### Wireframe

```text
Name

[________________]

Category

[ Coffee ▼ ]

Price

[________________]

Description

[________________]

Photo

[ Upload ]

Status

[ Active ▼ ]

[ Save ]
```

---

# Tables

## Table List

### Components

* Add Table
* Table Cards

### Wireframe

```text
+---------------------------------------------------+
| Tables                              [+ Add]       |
+---------------------------------------------------+

[A01]
Available

[A02]
Occupied

[A03]
Reserved

[A04]
Available
```

### Status Colors

Available

* Green

Occupied

* Red

Reserved

* Yellow

---

## Table Form

### Components

* Table Number
* Capacity

### Wireframe

```text
Table Number

[ A01 ]

Capacity

[ 4 ]

[ Save ]
```

---

# POS

## POS Page

### Purpose

Membuat transaksi.

### Layout

```text
+--------------------------------------------------------------+
| Menu List                        | Cart                      |
+--------------------------------------------------------------+

Search Menu

[________________]

--------------------------------------------------------------

Coffee

[ Es Kopi Susu ]
[ Cappuccino ]

Food

[ French Fries ]
[ Nasi Goreng ]

--------------------------------------------------------------

                                Table

                                [A01 ▼]

                                Cart

                                Es Kopi Susu x2

                                French Fries x1

                                ----------------

                                Total

                                Rp 51.000

                                [ Pay ]
```

### Actions

* Add Menu
* Remove Menu
* Change Qty
* Change Table
* Checkout

---

# Payment

## Payment Modal

### Wireframe

```text
------------------------------------

Payment

Total

Rp 51.000

Method

[ Cash ▼ ]

Amount

[100000]

Change

Rp 49.000

[ Confirm Payment ]

------------------------------------
```

### Actions

* Select Payment Method
* Confirm Payment

---

# Transactions

## Transaction History

### Components

* Search
* Date Filter

### Wireframe

```text
+---------------------------------------------------+
| Transactions                                      |
+---------------------------------------------------+

Date

[ Start ] [ End ]

-----------------------------------------------------

| Order | Table | Total | Status |
```

### Actions

* View Detail
* Print Receipt

---

# Kitchen Display

## Kitchen Board

### Purpose

Menampilkan pesanan masuk.

### Layout

```text
+---------------------------------------------------+
| Kitchen Display                                   |
+---------------------------------------------------+

+---------------------+
| ORDER #1001         |
+---------------------+

Table A01

2x Es Kopi Susu

1x French Fries

Notes:
Less Sugar

-----------------------

[ Processing ]

+---------------------+

+---------------------+
| ORDER #1002         |
+---------------------+

Take Away

1x Cappuccino

-----------------------

[ Ready ]

+---------------------+
```

### Actions

* Processing
* Ready
* Completed

---

# Reports

## Sales Report

### Components

* Date Filter
* Export PDF
* Export Excel

### Wireframe

```text
+---------------------------------------------------+
| Sales Report                                      |
+---------------------------------------------------+

Date Range

[ Start ] [ End ]

[ Export PDF ]

[ Export Excel ]

-----------------------------------------------------

Sales Summary

Total Sales

Rp 10.000.000

Transactions

250
```

---

# Settings

## General Settings

### Components

* Cafe Name
* Cafe Address
* Phone
* Logo

### Wireframe

```text
Cafe Name

[________________]

Address

[________________]

Phone

[________________]

Logo

[ Upload ]

[ Save ]
```

---

# MVP Screen Checklist

## Authentication

* [ ] Login

## Dashboard

* [ ] Dashboard

## User

* [ ] User List
* [ ] User Form

## Categories

* [ ] Category List
* [ ] Category Form

## Menus

* [ ] Menu List
* [ ] Menu Form

## Tables

* [ ] Table List
* [ ] Table Form

## POS

* [ ] POS Screen
* [ ] Payment Modal

## Transactions

* [ ] Transaction History
* [ ] Transaction Detail

## Kitchen

* [ ] Kitchen Display

## Reports

* [ ] Sales Report

## Settings

* [ ] General Settings

Total MVP Screens:

14 Screens
