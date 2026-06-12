# Layered Architecture — نظام إدارة مصنع النسيج
## Fabric Factory Management System

> **مشروع تخرج** | Graduation Project  
> Architecture: **5-Layer (N-Tier) PHP Architecture**

---

## 1. Overview

The system follows a strict 5-Layer Architecture:

```
┌─────────────────────────────────────────────────────┐
│   PRESENTATION LAYER                                 │
│   /public/*.php   /views/**/*.php                    │
├─────────────────────────────────────────────────────┤
│   CONTROLLER LAYER                                   │
│   /app/Controllers/*.php                             │
├─────────────────────────────────────────────────────┤
│   SERVICE LAYER  (Business Logic)                    │
│   /app/Services/*.php                                │
├─────────────────────────────────────────────────────┤
│   REPOSITORY LAYER  (Data Access)                    │
│   /app/Repositories/*.php                            │
├─────────────────────────────────────────────────────┤
│   MODEL LAYER           │  CORE / INFRA LAYER        │
│   /app/Models/*.php     │  /core/*.php               │
│   (Data Transfer Obj.)  │  /config/*.php             │
└─────────────────────────┴────────────────────────────┘
```

---

## 2. Layer Responsibilities

### Layer 1 — Presentation Layer
- **Location:** `/public/` (entry points) + `/views/` (templates)
- **Rule:** Zero SQL. Zero business logic. Only render data passed from Controller.

### Layer 2 — Controller Layer
- **Location:** `/app/Controllers/`
- **Rule:** Handle HTTP request → call Service → render View. No SQL allowed.

### Layer 3 — Service Layer
- **Location:** `/app/Services/`
- **Rule:** All business logic, validation, coordination. Never executes SQL directly.

### Layer 4 — Repository Layer
- **Location:** `/app/Repositories/`
- **Rule:** All SQL lives here. Returns Models or arrays. No business logic.

### Layer 5a — Model Layer
- **Location:** `/app/Models/`
- **Rule:** Plain data objects. `fromArray()` factory + `toArray()` serializer. No SQL.

### Layer 5b — Core / Infrastructure Layer
- **Location:** `/core/`, `/config/`, `/app/Helpers/`
- **Rule:** Cross-cutting concerns only (DB connection, autoloading, session, helpers).

---

## 3. Data Flow

```
HTTP Request
     │
     ▼
/public/inventory/fabrics.php          ← Presentation entry
     │ new FabricController()->index()
     ▼
FabricController::index()              ← Controller
     │ $this->service->getAll()
     ▼
FabricService::getAll()                ← Service (business logic)
     │ $this->repo->findAll()
     ▼
FabricRepository::findAll()            ← Repository (SQL)
     │ SELECT ... FROM fabrics
     ▼
Database::connection()                 ← Core Infrastructure
     │ returns rows
     ▼
Fabric::fromArray($row)                ← Model (data object)
     │
     ▼
FabricService (enriches data)
     │ View::render('fabrics/index', $data)
     ▼
views/fabrics/index.php                ← Presentation template
     │
     ▼
HTML Response
```

---

## 4. Dependency Rule

```
Presentation → Controller → Service → Repository → Model / Core
```

Each layer may ONLY depend on the layer directly below it.

---

## 5. Module Inventory (15 Modules)

| Module            | Controller | Service | Repository | Model |
|-------------------|-----------|---------|------------|-------|
| Auth              | ✅        | ✅      | ✅         | ✅    |
| Dashboard         | ✅        | ✅      | ✅         | —     |
| Fabrics           | ✅        | ✅      | ✅         | ✅    |
| Suppliers         | ✅        | ✅      | ✅         | ✅    |
| Fabric-Suppliers  | ✅        | ✅      | ✅         | ✅    |
| Stock Movements   | ✅        | ✅      | ✅         | ✅    |
| Production Lines  | ✅        | ✅      | ✅         | ✅    |
| Production Orders | ✅        | ✅      | ✅         | ✅    |
| Finished Products | ✅        | ✅      | ✅         | ✅    |
| Waste Tracking    | ✅        | ✅      | ✅         | ✅    |
| Returns           | ✅        | ✅      | ✅         | ✅    |
| Notifications     | ✅        | ✅      | ✅         | ✅    |
| Reports           | ✅        | ✅      | ✅         | —     |
| Settings          | ✅        | ✅      | ✅         | —     |
| Users             | ✅        | ✅      | ✅         | ✅    |

**Total: 17 Controllers · 18 Services · 15 Repositories · 11 Models**

---

## 6. Security Measures

| Concern         | Implementation |
|-----------------|----------------|
| SQL Injection   | All queries use `bind_param()` prepared statements |
| Authentication  | `isLoggedIn()` checked on every protected page |
| Authorization   | `checkRole()` in Controllers |
| Passwords       | `password_hash()` / `password_verify()` bcrypt |
| XSS             | `h($value)` = `htmlspecialchars()` in all views |
| Directory Access| `.htaccess` deny-all in `/app`, `/views`, `/core` |

---

## 7. File Structure

```
fabric_factory_human/
├── bootstrap.php
├── config/          app.php  database.php
├── core/            Autoloader.php  Database.php  View.php  ...
├── app/
│   ├── Controllers/ (17 files)
│   ├── Services/    (18 files)
│   ├── Repositories/(15 files)
│   ├── Models/      (11 files)
│   └── Helpers/     (7 files)
├── views/           (15 sub-directories, ~50 template files)
├── public/          (entry point files)
├── assets/          (CSS, JS, images)
├── database/        (SQL schema + migrations)
└── docs/            (this file)
```
