# Store Order & Inventory Management

A mini-system for placing store orders and tracking inventory, built with **Laravel 12**, **MySQL**, **Blade** and **Bootstrap 5**.

- Place orders from a web form or a JSON API
- Stock is checked and deducted inside a database transaction, with row locking
- Every stock change is recorded in a stock movement log, with the stock level before and after
- Tax is calculated per line from each product's tax percentage
- A confirmation email is queued for each new order
- API endpoints for listing products, finding low-stock products and viewing a customer's order history

---

## Requirements

| Tool            | Version                                                                                        |
| --------------- | ---------------------------------------------------------------------------------------------- |
| PHP             | 8.2 or newer, with the `pdo_mysql` and `pdo_sqlite` extensions (SQLite is only used for tests) |
| Composer        | 2.x                                                                                            |
| MySQL / MariaDB | MySQL 8 or MariaDB 10.6+ (XAMPP works)                                                         |

Node.js is **not** needed. Bootstrap is loaded from a CDN, so the pages need internet access to be styled.

---

## Setup

### 1. Install dependencies

```bash
cd store-inventory
composer install
```

### 2. Create the environment file

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Create the database

Start MySQL (for XAMPP, start **MySQL** in the XAMPP Control Panel), then create an empty database:

```sql
CREATE DATABASE store_inventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

You can run this in phpMyAdmin or with `mysql -u root -e "..."`.

### 4. Check `.env`

The defaults match a local XAMPP install. Change them if your setup is different:

```dotenv
APP_URL=http://127.0.0.1:8000      # used for links in emails

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=store_inventory
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database          # confirmation emails are sent by a queue worker
MAIL_MAILER=log                    # emails are written to storage/logs/laravel.log

LOW_STOCK_THRESHOLD=5              # stock at or below this counts as "low stock"
```

### 5. Create the tables and sample data

```bash
php artisan migrate --seed
```

This creates all tables and adds 1 test user, 20 customers and 30 products. Some products are low on stock or out of stock, so you can see stock checks working.

To start again from a clean database at any time:

```bash
php artisan migrate:fresh --seed
```

### 6. Run the app

Open two terminals in the project folder:

```bash
# Terminal 1: web server
php artisan serve

# Terminal 2: queue worker (sends the order confirmation emails)
php artisan queue:work
```

Open **http://127.0.0.1:8000**. It goes straight to the orders list.

If the queue worker is not running, orders are still saved. Their confirmation emails wait in the `jobs` table and are sent once a worker starts.

---

## Using the web pages

| Page                                           | URL              |
| ---------------------------------------------- | ---------------- |
| Orders list (search by customer name or email) | `/orders`        |
| New order form                                 | `/orders/create` |
| Order details (items, totals, stock movements) | `/orders/{id}`   |

On the new order form, products that are out of stock can't be selected. The totals on the form are a preview; the server recalculates them when the order is saved.

---

## API

All endpoints return JSON. Validation errors return **422** with an `errors` object. A record that isn't found returns **404** with a message such as `"Customer not found."`

| Method | Endpoint                         | Description                                                  |
| ------ | -------------------------------- | ------------------------------------------------------------ |
| `POST` | `/api/orders`                    | Create an order                                              |
| `GET`  | `/api/customers/{email}/history` | A customer's orders and spending summary                     |
| `GET`  | `/api/products`                  | List products (`?search=`, `?per_page=`)                     |
| `GET`  | `/api/products/low-stock`        | Products at or below the low-stock threshold (`?threshold=`) |

### Create an order

```http
POST /api/orders
Content-Type: application/json

{
  "customer_name": "Ravi Kumar",
  "customer_email": "ravi@example.com",
  "items": [
    { "product_id": 1, "quantity": 2 },
    { "product_id": 8, "quantity": 3 }
  ]
}
```

- The customer is found by email (ignoring upper/lower case) or created if new.
- Prices and tax always come from the `products` table. Any prices the client sends are ignored.
- The same product can't be listed twice in one order.
- If any item doesn't have enough stock, the request returns 422 and nothing is saved.

Response: **201 Created** with the order, its items and totals (`subtotal`, `tax_amount`, `grand_total`).

### Customer order history

```http
GET /api/customers/ravi@example.com/history?per_page=10&page=1
```

The response contains:

- `customer`
- `summary`: total orders, units bought, total tax, total spent, first and last order dates
- `data`: the customer's orders, newest first and paginated

---

## How an order is processed

All of the following happens inside a single database transaction in `App\Services\OrderService`:

1. Find or create the customer by email.
2. Lock the ordered product rows (`SELECT ... FOR UPDATE`), so two orders placed at the same time can't sell the same stock.
3. Check stock again against the locked rows.
4. Create the order and its items, calculating each line as
   `amount = price × qty`, `tax = amount × tax% / 100`, `line total = amount + tax`.
5. Reduce each product's `stock_on_hand` and write an `out` stock movement with the stock level before and after.
6. Queue the `SendOrderConfirmation` job. The job is queued only once the transaction commits, so a failed order never sends an email.

If any step fails, the whole order is rolled back.

---

## Database tables

| Table             | Purpose                                                                                      |
| ----------------- | -------------------------------------------------------------------------------------------- |
| `customers`       | name, email (unique)                                                                         |
| `products`        | name, code (unique), price, tax_percentage, stock_on_hand                                    |
| `orders`          | customer, subtotal, tax_amount, grand_total, status                                          |
| `order_items`     | product, quantity, unit_price, tax_percentage, tax_amount, line_total                        |
| `stock_movements` | product, order (nullable), movement_type (`in` / `out`), quantity, stock_before, stock_after |

Delete rules: a customer or product that has orders can't be deleted. Deleting an order deletes its items, and its stock movements are kept with `order_id` set to null.

---

## Running the tests

Tests use an **in-memory SQLite database**. They never touch MySQL.

```bash
php artisan config:clear
php artisan test
```

`tests/Unit/OrderCreationTest.php` covers order totals and tax, stock deduction, stock movements, customer lookup, rejection when stock is short (with a full rollback) and queuing of the confirmation email.

> **Clear the config cache before running tests.** If the config is cached (`php artisan optimize` or `config:cache`), Laravel ignores the test database settings in `phpunit.xml`. The tests would then run against your real MySQL database and wipe it. A guard in `tests/TestCase.php` stops the tests in that case and tells you to run `php artisan config:clear`.

---

## Troubleshooting

| Problem                                                   | Fix                                                                                         |
| --------------------------------------------------------- | ------------------------------------------------------------------------------------------- |
| `SQLSTATE[HY000] [2002]` / connection refused             | MySQL isn't running. Start it in XAMPP.                                                     |
| A new route returns 404, or a `.env` change has no effect | Routes or config are cached. Run `php artisan optimize:clear`.                              |
| Confirmation emails never appear                          | Start `php artisan queue:work`. With `MAIL_MAILER=log`, look in `storage/logs/laravel.log`. |
| Failed email jobs                                         | See `php artisan queue:failed`, then retry with `php artisan queue:retry all`.              |
| `db:seed` fails with a duplicate product code             | The seeders expect an empty database. Use `php artisan migrate:fresh --seed`.               |
