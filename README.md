# Laravel API Example — Authentication + Product CRUD

A compact, production-ready Laravel API demonstrating:

- User registration & authentication via **Laravel Sanctum**
- Protected CRUD endpoints for products
- Testing structure with `Pest`/`PHPUnit`
- Separation of concerns (validation → controller → model)
- Clean, maintainable backend architecture

---

## 🚀 Features

- User registration & login
- Token-based authentication (Bearer token)
- Full Product CRUD (`/api/products`)
- Request validation
- Global exception handling
- Feature tests for core flows
- REST‑first, scalable folder structure

---

## 🔐 Authentication Flow

1. **Register**
   ```
   POST /api/auth/register
   ```

2. **Login** → receive Bearer Token
   ```
   POST /api/auth/login
   ```
   Response:
   ```json
   {
     "token": "xxxx",
     "type": "Bearer"
   }
   ```

3. Use token for all requests:
   ```
   Authorization: Bearer {token}
   ```

---

## 📦 Product Endpoints

### List products
```
GET /api/products
```

### Create product
```
POST /api/products
```

### Get one product
```
GET /api/products/{id}
```

### Update product
```
PUT /api/products/{id}
```

### Delete product
```
DELETE /api/products/{id}
```

Example JSON body:
```json
{
  "sku": "TEST-001",
  "name": "Test Product",
  "description": "Optional",
  "price": 99.99,
  "is_active": true
}
```

---

## 🧪 Running Tests

```
php artisan test
```

Laravel uses an **in‑memory test database**, so data resets on every run.

---

## 🏗️ Project Structure

```
app/
  Http/
    Controllers/
    Requests/
  Models/
tests/
  Feature/
routes/
  api.php
```

---

## 🔧 Tech Stack

- PHP 8+
- Laravel 11
- MySQL / SQLite (tests)
- Laravel Sanctum
- PHPUnit / Pest
- Docker‑ready structure

---

## 🧑‍💻 About This Repository

This repo demonstrates:

- clean architecture
- readable & testable code
- real‑world API patterns
- production‑ready auth flow
- modern Laravel best practices

Perfect as:
- a backend engineering showcase
- a coding test submission
- boilerplate for real projects

---

## 📩 Contact

Created by **Khusam Alfas**  
GitHub: https://github.com/khusamalfas  
Email: halfas@bk.ru
