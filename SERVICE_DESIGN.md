# CafePOS - Service Design Document

Version: 1.0

---

# Service Architecture

```text
Controllers
    ↓
Services
    ↓
Models
    ↓
Database
```

Controller hanya menerima request.

Service menangani business logic.

Model menangani data access.

---

# Authentication Service

File:

```text
app/Services/AuthService.php
```

Responsibilities:

* Login User
* Logout User

Methods:

```php
login(string $email, string $password)

logout()
```

---

# User Service

File:

```text
app/Services/UserService.php
```

Responsibilities:

* Kelola User

Methods:

```php
create(array $data)

update(User $user, array $data)

delete(User $user)

activate(User $user)

deactivate(User $user)
```

---

# Category Service

File:

```text
app/Services/CategoryService.php
```

Responsibilities:

* Kelola kategori menu

Methods:

```php
create(array $data)

update(Category $category, array $data)

delete(Category $category)
```

---

# Menu Service

File:

```text
app/Services/MenuService.php
```

Responsibilities:

* Kelola menu

Methods:

```php
create(array $data)

update(Menu $menu, array $data)

delete(Menu $menu)

changeStatus(Menu $menu)

uploadImage(Menu $menu, UploadedFile $file)
```

---

# Table Service

File:

```text
app/Services/TableService.php
```

Responsibilities:

* Kelola meja cafe

Methods:

```php
create(array $data)

update(Table $table, array $data)

delete(Table $table)

occupy(Table $table)

release(Table $table)

reserve(Table $table)
```

---

# Order Service

File:

```text
app/Services/OrderService.php
```

Responsibilities:

* Membuat pesanan
* Mengelola item pesanan
* Mengubah status pesanan

Methods:

```php
createOrder(array $data)

addItem(
    Order $order,
    int $menuId,
    int $qty,
    ?string $notes
)

updateItem(
    OrderItem $item,
    int $qty
)

removeItem(OrderItem $item)

calculate(Order $order)

cancel(Order $order)
```

---

# Kitchen Service

File:

```text
app/Services/KitchenService.php
```

Responsibilities:

* Workflow dapur

Methods:

```php
processing(Order $order)

ready(Order $order)

completed(Order $order)

cancel(Order $order)
```

Valid Flow:

```text
pending
    ↓
processing
    ↓
ready
    ↓
completed
```

---

# Payment Service

File:

```text
app/Services/PaymentService.php
```

Responsibilities:

* Pembayaran transaksi

Methods:

```php
pay(
    Order $order,
    string $paymentMethod,
    float $amountPaid
)

calculateChange(
    float $total,
    float $amountPaid
)

generateReceipt(Order $order)
```

Rules:

* Tidak boleh membayar order yang sudah selesai.
* Amount paid harus >= total.

---

# Receipt Service

File:

```text
app/Services/ReceiptService.php
```

Responsibilities:

* Generate struk

Methods:

```php
generate(Order $order)

downloadPdf(Order $order)

print(Order $order)
```

---

# Dashboard Service

File:

```text
app/Services/DashboardService.php
```

Responsibilities:

* Statistik dashboard

Methods:

```php
salesToday()

salesThisMonth()

totalTransactions()

bestSellingMenus()

leastSellingMenus()
```

---

# Report Service

File:

```text
app/Services/ReportService.php
```

Responsibilities:

* Laporan bisnis

Methods:

```php
dailySales(
    Carbon $date
)

monthlySales(
    int $month,
    int $year
)

yearlySales(
    int $year
)

bestSellingMenus()

leastSellingMenus()

exportPdf()

exportExcel()
```

---

# Order Number Service

File:

```text
app/Services/OrderNumberService.php
```

Responsibilities:

* Generate nomor transaksi

Methods:

```php
generate()
```

Output:

```text
ORD-20260701-0001
ORD-20260701-0002
ORD-20260701-0003
```

---

# Order Status Log Service

File:

```text
app/Services/OrderStatusLogService.php
```

Responsibilities:

* Audit status pesanan

Methods:

```php
log(
    Order $order,
    string $status,
    User $user
)
```

---

# Service Dependencies

```text
OrderService
 ├── OrderNumberService
 └── OrderStatusLogService

KitchenService
 └── OrderStatusLogService

PaymentService
 ├── ReceiptService
 └── OrderStatusLogService

DashboardService
 └── ReportService
```

---

# Transaction Rules

Menggunakan Database Transaction.

Modules:

* Create Order
* Payment
* Status Update

Example:

```php
DB::transaction(function () {

    // create order

    // create items

    // calculate total

});
```

---

# MVP Services

Required:

✓ AuthService

✓ UserService

✓ CategoryService

✓ MenuService

✓ TableService

✓ OrderService

✓ KitchenService

✓ PaymentService

✓ ReceiptService

✓ DashboardService

✓ ReportService

✓ OrderStatusLogService

✓ OrderNumberService

Status:

Ready For Development
