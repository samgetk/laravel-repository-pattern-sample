# Laravel Clean CRUD Starter

This is a minimal, clone-and-run Laravel project demonstrating **Clean Architecture** for a standard CRUD application. 

It is designed for experienced teams who want to decouple business logic from HTTP layers without introducing the complexity of full Domain-Driven Design (DDD).

## 🛑 The Problem This Project Solves

In standard Laravel applications, controllers often become "fat" over time. They begin to accumulate:
-   Validation logic
-   Database queries
-   Business rules (e.g., "hash the password", "send the email")
-   Response formatting

### Why This is a Risk
1.  **Hard to Test**: Testing a controller requires mocking the entire HTTP request/response cycle.
2.  **Hard to Reuse**: You cannot call a controller method from a CLI command or a background job.
3.  **Hard to maintain**: As logic grows, the controller becomes a dumping ground for "everything that happens when the user clicks save".

## 🏗 Architecture Overview

This project enforces a strict separation of concerns using three layers:

### 1. Controllers (HTTP Layer)
**Responsibility**: Transport only.
-   Accepts the `Request`.
-   Validates input (via FormRequests).
-   Delegates execution to a **Service**.
-   Returns a JSON `Response`.
-   **Rule**: No business logic. No Eloquent queries.

### 2. Services (Business Layer)
**Responsibility**: The "What".
-   Contains the "Use Cases" (e.g., `RegisterUser`, `UpdateProfile`).
-   Handles all business logic (hashing, logging, events).
-   Injects **Repositories** to handle data.
-   **Rule**: Agnostic of HTTP. Receives standard Arrays, returns Models/Collections.

### 3. Repositories (Data Layer)
**Responsibility**: The "How".
-   Wrapper around Eloquent.
-   Handles `create`, `update`, `find`, `delete`.
-   **Rule**: No business logic. Just data access.

### Why No DTOs?
This project specifically **avoids** Data Transfer Objects (DTOs). Data is passed between layers as native PHP **Arrays**.

**Trade-off**:
-   **Benefit**: drastically reduced boilerplate. No mapping layers (`Request -> DTO -> Array -> Model`). Simpler for 90% of CRUD apps.
-   **Drawback**: Loose typing. You must rely on request validation and array keys.

## 📂 Folder Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   └── UserController.php     # Pure HTTP transport.
│   └── Requests/
│       └── StoreUserRequest.php   # Validation rules here.
├── Services/
│   └── UserService.php            # Business logic. The heart of the app.
├── Repositories/
│   └── UserRepository.php         # Database interactions.
```

## 🚀 Getting Started

### 1. Clone
```bash
git clone https://github.com/your-org/laravel-clean-crud.git
cd laravel-clean-crud
```

### 2. Install
```bash
composer install
cp .env.example .env
php artisan key:generate
```

### 3. Migrate & Run
```bash
# Set DB_CONNECTION=sqlite in .env for zero-config setup
touch database/database.sqlite
php artisan migrate
php artisan serve
```

## ⚖️ When to Use / When Not to Use

### Use This Structure If:
-   You are building a standard REST API.
-   Your team is growing and you need standardized patterns.
-   You want code that is testable (unit testing Services is easier than Controllers).
-   You want to avoid "Spaghetti Code" in controllers.

### Do Not Use This Structure If:
-   You are building a tiny prototype (Controller-only is fine).
-   You are building a massive enterprise system with complex domain rules (Use fully typed DTOs and DDD).

## 💡 Design Philosophy

1.  **Clarity over Cleverness**: We use simple Arrays and concrete Classes. No magic.
2.  **Simplicity over Overengineering**: No Repository Interfaces. No intricate DTO mappers. 
3.  **Scale**: This structure works for 5 routes or 500 routes. It provides a dedicated place for every piece of logic.

---
*Opinionated, practical, and clean.*

Created by **Samuel Getachew**
