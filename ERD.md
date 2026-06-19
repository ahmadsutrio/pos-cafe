# CafePOS - Entity Relationship Diagram (ERD)

## Tables

### users

| Column     | Type                        |
| ---------- | --------------------------- |
| id         | bigint                      |
| name       | varchar                     |
| email      | varchar                     |
| password   | varchar                     |
| role       | enum(owner,cashier,kitchen) |
| is_active  | boolean                     |
| created_at | timestamp                   |
| updated_at | timestamp                   |

---

### categories

| Column      | Type          |
| ----------- | ------------- |
| id          | bigint        |
| name        | varchar       |
| description | text nullable |
| created_at  | timestamp     |
| updated_at  | timestamp     |

---

### menus

| Column      | Type                  |
| ----------- | --------------------- |
| id          | bigint                |
| category_id | bigint                |
| name        | varchar               |
| description | text                  |
| price       | decimal               |
| image       | varchar nullable      |
| status      | enum(active,inactive) |
| created_at  | timestamp             |
| updated_at  | timestamp             |

---

### tables

| Column       | Type                              |
| ------------ | --------------------------------- |
| id           | bigint                            |
| table_number | varchar                           |
| capacity     | integer                           |
| status       | enum(available,occupied,reserved) |
| created_at   | timestamp                         |
| updated_at   | timestamp                         |

---

### orders

| Column       | Type                                               |
| ------------ | -------------------------------------------------- |
| id           | bigint                                             |
| order_number | varchar                                            |
| table_id     | bigint nullable                                    |
| cashier_id   | bigint                                             |
| order_type   | enum(dine_in,take_away)                            |
| status       | enum(pending,processing,ready,completed,cancelled) |
| subtotal     | decimal                                            |
| tax          | decimal                                            |
| discount     | decimal                                            |
| total        | decimal                                            |
| notes        | text nullable                                      |
| ordered_at   | datetime                                           |
| created_at   | timestamp                                          |
| updated_at   | timestamp                                          |

---

### order_items

| Column     | Type          |
| ---------- | ------------- |
| id         | bigint        |
| order_id   | bigint        |
| menu_id    | bigint        |
| price      | decimal       |
| qty        | integer       |
| subtotal   | decimal       |
| notes      | text nullable |
| created_at | timestamp     |
| updated_at | timestamp     |

---

### payments

| Column         | Type                     |
| -------------- | ------------------------ |
| id             | bigint                   |
| order_id       | bigint                   |
| payment_method | enum(cash,transfer,qris) |
| total_bill     | decimal                  |
| amount_paid    | decimal                  |
| change_amount  | decimal                  |
| paid_at        | datetime                 |
| created_at     | timestamp                |
| updated_at     | timestamp                |

---

### order_status_logs

| Column     | Type      |
| ---------- | --------- |
| id         | bigint    |
| order_id   | bigint    |
| changed_by | bigint    |
| status     | varchar   |
| created_at | timestamp |

---

# Relationships

categories (1)
|
|----< menus (N)

tables (1)
|
|----< orders (N)

users (1)
|
|----< orders (N)

users (1)
|
|----< order_status_logs (N)

orders (1)
|
|----< order_items (N)

orders (1)
|
|----< payments (N)

orders (1)
|
|----< order_status_logs (N)

menus (1)
|
|----< order_items (N)

---

# Mermaid ERD

```mermaid
erDiagram

users ||--o{ orders : creates
users ||--o{ order_status_logs : updates

categories ||--o{ menus : contains

tables ||--o{ orders : assigned

orders ||--o{ order_items : contains
orders ||--o{ payments : paid_by
orders ||--o{ order_status_logs : tracked

menus ||--o{ order_items : ordered

users {
    bigint id
    string name
    string email
    string password
    string role
}

categories {
    bigint id
    string name
}

menus {
    bigint id
    bigint category_id
    string name
    decimal price
}

tables {
    bigint id
    string table_number
}

orders {
    bigint id
    string order_number
    bigint table_id
    bigint cashier_id
}

order_items {
    bigint id
    bigint order_id
    bigint menu_id
}

payments {
    bigint id
    bigint order_id
}

order_status_logs {
    bigint id
    bigint order_id
    bigint changed_by
}
```
