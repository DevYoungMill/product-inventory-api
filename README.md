# product-inventory-api

This Project is a Laravel 12 product inventory application with a versioned REST API, Sanctum token authentication, Scribe documentation, SQLite/XAMPP-friendly setup, and a React/Vite dashboard for managing products.

## Stack

- Laravel 12 and PHP 8.2
- React with Vite
- Laravel Sanctum for API tokens
- Laravel Scribe for API documentation
- SQLite by default, with MySQL/XAMPP configuration supported
- PHPUnit feature coverage for the product API

## Main Features

- Product CRUD using UUID primary keys
- Soft deletes through `deleted_at`
- Paginated product listing
- Search by product name or description
- Filter by price range and stock availability
- Sort by price or creation date
- Form Request validation for create and update
- API Resources for consistent response shape
- Product policy rules matching the assessment:
    - `viewAny`: public
    - `view`: public
    - `create`: authenticated
    - `update`: authenticated
    - `delete`: authenticated
- Scribe documentation at `/docs`
- React dashboard for browsing, filtering, creating, editing and deleting products

## Project Structure

```text
app/
  Http/
    Controllers/Api/
      AuthController.php
      ProductController.php
    Requests/
      StoreProductRequest.php
      UpdateProductRequest.php
    Resources/
      ProductResource.php
  Models/
    Product.php
  Policies/
    ProductPolicy.php
database/
  factories/
    ProductFactory.php
  migrations/
    create_products_table.php
    create_personal_access_tokens_table.php
  seeders/
    DatabaseSeeder.php
resources/
  js/app.jsx
  css/app.css
  views/app.blade.php
routes/
  api.php
  web.php
tests/
  Feature/ProductApiTest.php
```

## Environment Example

The application is ready to run with SQLite:

```env
APP_NAME="Product Inventory API"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
```

For XAMPP MySQL, create a database such as `product_inventory_api` in phpMyAdmin, then use:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=product_inventory_api
DB_USERNAME=rootnp
DB_PASSWORD=
```

## Setup Instructions

From this folder:

```bash
cd C:\xampp\htdocs\product-inventory-api
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run build
```

## Migration & Seeding Steps

The seeder creates:

- 1 demo user: `manager@example.com` / `password`
- 75 realistic product records

## Running Locally

Recommended development command:

```bash
php artisan serve
```

Open:

```text
http://localhost:8000
```

The API docs are available at:

```text
http://localhost:8000/docs
```

For XAMPP Apache, keep the folder directly inside `C:\xampp`. The safest Apache setup is a virtual host or alias pointing to:

```text
C:\xampp\product-inventory-api\public
```

Laravel must be served from `public` so routing, assets, and `.htaccess` work correctly.

## API Endpoints

Base URL:

```text
/api/v1
```

| Method | Endpoint         | Auth         | Purpose               |
| ------ | ---------------- | ------------ | --------------------- |
| POST   | `/auth/register` | Public       | Create user and token |
| POST   | `/auth/login`    | Public       | Create token          |
| POST   | `/auth/logout`   | Bearer token | Revoke current token  |
| GET    | `/products`      | Public       | List products         |
| GET    | `/products/{id}` | Public       | Show product          |
| POST   | `/products`      | Bearer token | Create product        |
| PUT    | `/products/{id}` | Bearer token | Update product        |
| DELETE | `/products/{id}` | Bearer token | Soft delete product   |

## API Usage Examples

Login:

```bash
curl -X POST http://localhost:8000/api/v1/auth/login ^
  -H "Accept: application/json" ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"manager@example.com\",\"password\":\"password\"}"
```

List products with search, filters and sorting:

```bash
curl "http://localhost:8000/api/v1/products?search=chair&min_price=10&max_price=500&in_stock=1&sort=-created_at&per_page=10" ^
  -H "Accept: application/json"
```

Create a product:

```bash
curl -X POST http://localhost:8000/api/v1/products ^
  -H "Accept: application/json" ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer YOUR_TOKEN" ^
  -d "{\"name\":\"Ergonomic Office Chair\",\"description\":\"Adjustable chair with lumbar support.\",\"price\":349.99,\"stock\":42}"
```

Update a product:

```bash
curl -X PUT http://localhost:8000/api/v1/products/PRODUCT_UUID ^
  -H "Accept: application/json" ^
  -H "Content-Type: application/json" ^
  -H "Authorization: Bearer YOUR_TOKEN" ^
  -d "{\"name\":\"Ergonomic Office Chair Pro\",\"price\":399.99,\"stock\":36}"
```

Soft delete a product:

```bash
curl -X DELETE http://localhost:8000/api/v1/products/PRODUCT_UUID ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Response Format

Single product:

```json
{
    "data": {
        "id": "8f637f2f-6f62-441b-ae63-5d599f5f18e2",
        "name": "Ergonomic Office Chair",
        "description": "Adjustable chair with lumbar support.",
        "price": 349.99,
        "stock": 42,
        "in_stock": true,
        "created_at": "2026-05-03T08:30:00.000000Z",
        "updated_at": "2026-05-03T08:30:00.000000Z",
        "deleted_at": null
    }
}
```

Validation errors return HTTP `422` with:

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "name": ["The name field is required."]
    }
}
```

## Architecture Notes

The API keeps responsibilities separated:

- Migrations define storage, UUID primary keys, indexes and soft deletes.
- The `Product` model owns fillable fields, casts, UUID creation and soft-delete behavior.
- Factories create realistic test and seed data.
- The seeder keeps the application immediately testable with a demo user and 75 products.
- Form Requests keep validation outside the controller.
- Policies centralize access rules.
- API Resources control the public response structure.
- Controllers coordinate validation, authorization, persistence and JSON responses.
- React consumes the API as a client, without bypassing authentication rules.

## React Interface Design Rules

The frontend is designed as an operational dashboard, not a marketing page:

- First screen is the working product inventory interface.
- Layout prioritizes scanning, filtering, editing and repeated use.
- Form controls are grouped by task: access, product editing and catalogue browsing.
- Tables are used for comparison-heavy inventory data.
- Status labels show product count and authentication state.
- The palette uses neutral surfaces with green action states for clarity.
- Cards are limited to functional panels only.
- Inputs, filters and action buttons use consistent radius, spacing and focus states.
- Mobile layout collapses into a single-column workflow without hiding core actions.

## Documentation

Scribe documentation is generated with:

```bash
php artisan scribe:generate
```

Generated outputs:

- HTML docs: `/docs`

## Testing

Run:

```bash
php artisan test
```

Covered behavior:

- Public product listing with search and pagination
- Guest protection for create requests
- Authenticated create, update and soft delete
- JSON validation errors

## Build Commands

```bash
npm run dev
npm run build
php artisan migrate:fresh --seed
php artisan test
php artisan scribe:generate
```
