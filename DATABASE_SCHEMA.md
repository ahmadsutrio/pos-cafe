# CafePOS - Database Schema Detail

Version: 1.0

---

# Database Information

Database Name:

```text
cafepos
```

Database Engine:

```text
MySQL 8+
```

Charset:

```text
utf8mb4
```

Collation:

```text
utf8mb4_unicode_ci
```

---

# Naming Convention

## Tables

Format:

```text
snake_case
plural
```

Contoh:

```text
users
categories
menus
orders
order_items
payments
```

---

## Columns

Format:

```text
snake_case
```

Contoh:

```text
created_at
updated_at
table_number
order_number
```

---

## Foreign Keys

Format:

```text
{table_singular}_id
```

Contoh:

```text
category_id
order_id
menu_id
cashier_id
```

---

# Table: users

Purpose:

Menyimpan akun pengguna sistem.

| Column     | Type         | Nullable | Default           |
| ---------- | ------------ | -------- | ----------------- |
| id         | bigint       | no       | auto increment    |
| name       | varchar(255) | no       | -                 |
| email      | varchar(255) | no       | unique            |
| password   | varchar(255) | no       | -                 |
| role       | enum         | no       | cashier           |
| is_active  | boolean      | no       | true              |
| created_at | timestamp    | no       | current_timestamp |
| updated_at | timestamp    | no       | current_timestamp |

---

## Enum

role

```text
owner
cashier
kitchen
```

---

## Index

```sql
PRIMARY KEY (id)

UNIQUE (email)

INDEX (role)
```

---

# Table: categories

Purpose:

Kategori menu.

| Column      | Type         | Nullable |
| ----------- | ------------ | -------- |
| id          | bigint       | no       |
| name        | varchar(100) | no       |
| description | text         | yes      |
| created_at  | timestamp    | no       |
| updated_at  | timestamp    | no       |

---

## Index

```sql
PRIMARY KEY (id)

UNIQUE (name)
```

---

# Table: menus

Purpose:

Data menu cafe.

| Column      | Type          | Nullable |
| ----------- | ------------- | -------- |
| id          | bigint        | no       |
| category_id | bigint        | no       |
| name        | varchar(255)  | no       |
| description | text          | yes      |
| price       | decimal(12,2) | no       |
| image       | varchar(255)  | yes      |
| status      | enum          | no       |
| created_at  | timestamp     | no       |
| updated_at  | timestamp     | no       |

---

## Enum

status

```text
active
inactive
```

---

## Foreign Key

```sql
category_id
REFERENCES categories(id)
```

---

## Index

```sql
PRIMARY KEY (id)

INDEX (category_id)

INDEX (status)

INDEX (name)
```

---

# Table: tables

Purpose:

Data meja cafe.

| Column       | Type        | Nullable |
| ------------ | ----------- | -------- |
| id           | bigint      | no       |
| table_number | varchar(50) | no       |
| capacity     | integer     | no       |
| status       | enum        | no       |
| created_at   | timestamp   | no       |
| updated_at   | timestamp   | no       |

---

## Enum

status

```text
available
occupied
reserved
```

---

## Index

```sql
PRIMARY KEY (id)

UNIQUE (table_number)

INDEX (status)
```

---

# Table: orders

Purpose:

Header transaksi pesanan.

| Column       | Type          | Nullable |
| ------------ | ------------- | -------- |
| id           | bigint        | no       |
| order_number | varchar(50)   | no       |
| table_id     | bigint        | yes      |
| cashier_id   | bigint        | no       |
| order_type   | enum          | no       |
| status       | enum          | no       |
| subtotal     | decimal(12,2) | no       |
| tax          | decimal(12,2) | no       |
| discount     | decimal(12,2) | no       |
| total        | decimal(12,2) | no       |
| notes        | text          | yes      |
| ordered_at   | datetime      | no       |
| created_at   | timestamp     | no       |
| updated_at   | timestamp     | no       |

---

## Enum

order_type

```text
dine_in
take_away
```

status

```text
pending
processing
ready
completed
cancelled
```

---

## Foreign Key

```sql
table_id
REFERENCES tables(id)

cashier_id
REFERENCES users(id)
```

---

## Index

```sql
PRIMARY KEY (id)

UNIQUE (order_number)

INDEX (status)

INDEX (ordered_at)

INDEX (cashier_id)

INDEX (table_id)
```

---

# Table: order_items

Purpose:

Detail item pesanan.

| Column     | Type          | Nullable |
| ---------- | ------------- | -------- |
| id         | bigint        | no       |
| order_id   | bigint        | no       |
| menu_id    | bigint        | no       |
| price      | decimal(12,2) | no       |
| qty        | integer       | no       |
| subtotal   | decimal(12,2) | no       |
| notes      | text          | yes      |
| created_at | timestamp     | no       |
| updated_at | timestamp     | no       |

---

## Foreign Key

```sql
order_id
REFERENCES orders(id)

menu_id
REFERENCES menus(id)
```

---

## Index

```sql
PRIMARY KEY (id)

INDEX (order_id)

INDEX (menu_id)
```

---

# Table: payments

Purpose:

Data pembayaran transaksi.

| Column         | Type          | Nullable |
| -------------- | ------------- | -------- |
| id             | bigint        | no       |
| order_id       | bigint        | no       |
| payment_method | enum          | no       |
| total_bill     | decimal(12,2) | no       |
| amount_paid    | decimal(12,2) | no       |
| change_amount  | decimal(12,2) | no       |
| paid_at        | datetime      | no       |
| created_at     | timestamp     | no       |
| updated_at     | timestamp     | no       |

---

## Enum

payment_method

```text
cash
transfer
qris
```

---

## Foreign Key

```sql
order_id
REFERENCES orders(id)
```

---

## Index

```sql
PRIMARY KEY (id)

INDEX (order_id)

INDEX (paid_at)

INDEX (payment_method)
```

---

# Table: order_status_logs

Purpose:

Audit perubahan status pesanan.

| Column     | Type        | Nullable |
| ---------- | ----------- | -------- |
| id         | bigint      | no       |
| order_id   | bigint      | no       |
| changed_by | bigint      | no       |
| status     | varchar(50) | no       |
| created_at | timestamp   | no       |

---

## Foreign Key

```sql
order_id
REFERENCES orders(id)

changed_by
REFERENCES users(id)
```

---

## Index

```sql
PRIMARY KEY (id)

INDEX (order_id)

INDEX (changed_by)

INDEX (status)
```

---

# Relationship Summary

```text
User
 ├── Has Many Orders
 └── Has Many Order Status Logs

Category
 └── Has Many Menus

Menu
 └── Has Many Order Items

Table
 └── Has Many Orders

Order
 ├── Belongs To User
 ├── Belongs To Table
 ├── Has Many Order Items
 ├── Has Many Payments
 └── Has Many Status Logs

Payment
 └── Belongs To Order

Order Item
 ├── Belongs To Order
 └── Belongs To Menu
```

---

# Order Number Format

```text
ORD-20260701-0001
ORD-20260701-0002
ORD-20260701-0003
```

---

# Seed Data

## Roles

```text
owner
cashier
kitchen
```

---

## Categories

```text
Coffee
Non Coffee
Food
Dessert
```

---

## Tables

```text
A01
A02
A03
A04
A05
```

---

# Future Tables (Phase 2)

Tidak dibuat pada MVP.

```text
ingredients
ingredient_stocks
suppliers
purchases
purchase_items
recipes
recipe_items
customers
memberships
branches
subscriptions
```

Status:

Approved For Development
