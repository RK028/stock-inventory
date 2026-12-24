# Prompt Log

This project was built with an AI coding assistant, **Claude Code (Claude Opus 5.5)**, working in VS Code. This log lists every prompt in the order it was given, quoted exactly as typed, with a short note on what each one produced.

- **Project:** Store Order & Inventory Management Mini-System
- **Stack:** Laravel 12, MySQL (MariaDB via XAMPP), Blade, Bootstrap 5
- **Dates:** 22–24 December 2026

The assistant tested each step before moving on: it used database transactions that were rolled back, throwaway test databases, PHPUnit and Newman, so the real `store_inventory` database was never changed by its testing.

---

## 1. Project brief

> Build a Store Order & Inventory Management Mini-System using Laravel 12, MySQL, Blade and Bootstrap.

**Result:** Checked the environment (a fresh Laravel 12 project, PHP 8.4, XAMPP MariaDB), started MySQL, created the `store_inventory` database and switched `.env` / `.env.example` from SQLite to MySQL. Code generation was stopped by the developer at this point so that detailed requirements could be given first.

## 2. Hold for requirements

> i will share the requirement  details

**Result:** Paused and summarised the setup done so far. No code was written.

## 3. Database migrations

> create a migration
> for customers->
> - id() – Auto-increment primary key.
> - name – Customer name.
> - email()->unique() – Duplicate email allow panna koodadhu.
> - timestamps() – Created date and updated date.
>
> ,products->
> -id() ,
> -name- product name,
> -code
> -price (float),
> -tax_percentage default(0),
> -stock_on_hand default(0)
>
> ,orders->
> -id,-cus_id (foreignId) ,(constrained) and restrictondelete(),
> subtotal,
> tax_amt
> grand_total
> status
>
> ,order_items->
> id,
> order_id (foreignId) constranined and cascadeOndelete
> product_id (foreignId) constranined and restrictOnDelete,
> quantity,
> unit_price,
> tax_percentage,
> tax_amount,
> line_total
>
> ,stock_movements->
> id,
> product_id foreignId ,Constranined and restrictonDelete(),
> order_id foreingnId,nullable,constrained and nullOnDelete,
> movement_type,
> quantity,
> stock_before,
> stock_after

**Result:** Five migrations (`customers`, `products`, `orders`, `order_items`, `stock_movements`) with the requested foreign key delete rules. Naming choices made by the assistant:
- `cus_id` became `customer_id` and `tax_amt` became `tax_amount`, to follow Laravel conventions.
- `products.code` was made unique.
- Money columns were made `decimal`.

A set of empty stub migrations for the same tables was found already in the folder.

## 4. Remove duplicate migrations

> yes delete the empty stub migrations

**Result:** Deleted the five empty stub migrations that conflicted with the real ones. `migrate:status` was clean afterwards.

## 5. Models

> create models with relationships for all tables

**Result:** `Customer`, `Product`, `Order`, `OrderItem` and `StockMovement` models with `$fillable`, casts and all relationships (`hasMany`, `belongsTo`, and `belongsToMany` between orders and products through `order_items`). Every relationship was checked against MySQL.

## 6. Re-run migrations

> yes run migrate:fresh

**Result:** Rebuilt all tables, so a composite index the developer had added to `order_items` took effect.

## 7. Seeders and factories

> create seeders and factories  for customers and products

**Result:**
- `CustomerFactory` and `ProductFactory`, with `outOfStock()` and `lowStock()` states.
- `CustomerSeeder` creates 20 customers.
- `ProductSeeder` creates 12 named store products, including low-stock and out-of-stock items, plus 18 random ones.

## 8. API install and order form request

> installl api  and create a from  requests store order rules

**Result:**
- `php artisan install:api`, which installed Sanctum and created `routes/api.php`.
- `StoreOrderRequest` with rules for `items` and each item's `product_id` and `quantity` (product must exist and can't be repeated), plus a stock check after the basic rules pass.

## 9. Identify customers by name and email

> remove cus_id and add cus_name and cus_email valitation

**Result:** Replaced the `customer_id` rule with `customer_name` and `customer_email` rules.

## 10. Order service

> create a order service
> use db transaction

**Result:** `OrderService::createOrder()`, which does all of the following in one `DB::transaction`:
1. Finds or creates the customer by email.
2. Locks the product rows with `lockForUpdate`.
3. Checks stock again against the locked rows.
4. Calculates prices and tax from the database.
5. Creates the order and its items.
6. Deducts stock and writes `out` stock movements.

If any step fails, everything is rolled back.

## 11. Order API

> create order controller and api route

**Result:**
- `Api\OrderController@store` with `POST /api/orders`, returning 201.
- `OrderResource` and `OrderItemResource` to shape the JSON.
- API errors always come back as JSON.

## 12. Blade views

> create blade views with bootstrap for orders

**Result:**
- Bootstrap 5 layout.
- Orders list with search and pagination.
- New order form with item rows that can be added and removed, and a live total preview.
- Order detail page.

The web controller reuses the same request class and service as the API.

## 13. Customer order history API

> create a customerHistory api function

**Result:** `customerHistory()` returns the customer, a spending summary and their paginated orders.

## 14. Look up customers by email

> customaer get by a email

**Result:**
- The route became `GET /api/customers/{email}/history`.
- Unknown records return a clean 404, for example "Customer not found.".

## 15. Product API

> create a product controller func   index and lowstock

**Result:**
- `Api\ProductController@index`: list with search and pagination.
- `@lowStock`: products at or below a threshold, lowest first.
- `ProductResource` with a `stock_status` field.

## 16. Configurable low-stock threshold

> LOW_STOCK_THRESHOLD  config env

**Result:** Moved the threshold into `config/inventory.php`, read from `LOW_STOCK_THRESHOLD` in `.env`.

## 17. Order confirmation job

> make a SendOrderConfirmation job

**Result:**
- A queued `SendOrderConfirmation` job that tries up to 3 times with a delay between attempts, and logs failures.
- `OrderConfirmationMail` with a Markdown email template.
- The job is dispatched with `afterCommit()`, so it is queued only after the order's transaction succeeds.

## 18. Job logging

> add log info

**Result:** Info log entries before and after the confirmation email is sent, with the order, customer and attempt number.

## 19. Unit tests

> make uint test OrderCreationTest

**Result:**
- 9 tests covering order totals, stock deduction, stock movements, customer lookup, ignoring prices sent by the client, rollback when stock is short, and the queued job.
- A guard in `tests/TestCase.php` that stops tests from running against the real MySQL database when the config is cached.

## 20. README

> create a README with setup steps

**Result:** `README.md` with requirements, setup steps, web pages, API endpoints, how an order is processed, the tables, tests and troubleshooting.

## 21. App URL

> update APP_URL in .env to 127.0.0.1:8000

**Result:** Updated `APP_URL` and rebuilt the config cache, so links in emails point to the local server.

## 22. Low-stock alert and bill

> add blade low stock alert and generate bill

**Result:**
- **Low-stock alert:** a warning banner on the orders list and the new order form, with low-stock markers in the product dropdown.
- **Bill:** a printable page at `/orders/{id}/bill` with a tax summary per rate and Print / Save as PDF.
- 5 feature tests for both.

## 23. Postman collection

> create a postman collection

**Result:** `postman/Store-Inventory-API.postman_collection.json` with 10 requests, success and error cases, test scripts and saved example responses. All 33 checks passed in a Newman run.

## 24. Prompt log

> add promot log file

**Result:** This file.

## 25. Product list and add product (Blade)

> view blade product list and add

**Result:**
- `/products`: a product list with search by name or code, a stock filter (all / low / out), stock status badges and pagination.
- `/products/create`: an add product form (name, code, price, tax %, opening stock) with a live "price incl. tax" preview.
- `StoreProductRequest` validates the form. The code must be unique and is saved in upper case.
- Opening stock above 0 is saved as a stock "in" movement, in the same DB transaction.
- Products and Add Product links in the navbar.
- 6 feature tests.
