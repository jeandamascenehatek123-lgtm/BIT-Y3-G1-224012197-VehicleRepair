# Online Vehicle Repair Shop (GarageDesk)

Student: **HATEGEKIMANA Jean Damscene** - RegNo **224012197** - BIT Year 3, Group 1
Course: Web Programming (University of Rwanda, CBE) - Project 24
Repository name: `BIT-Y3-G1-224012197-VehicleRepair` - collaborator: `bemmy2005`

Customers book repairs; mechanics log and update repair jobs. Vanilla PHP 8.0+ / MySQL / HTML / CSS / JavaScript only (no framework, no Bootstrap).

## 1. Setup (XAMPP / WAMP / any PHP + MySQL)
1. Requirements: PHP 8.0+ (with `pdo_mysql` and `mbstring`), MySQL/MariaDB.
2. Copy this folder into `htdocs` (XAMPP) or any location.
3. Import the database (phpMyAdmin *Import*, or CLI):
   ```
   mysql -u root < database/schema.sql
   mysql -u root < database/seed.sql
   ```
4. Database credentials (defaults in `config/config.php`):

   | Setting | Default |
   |---|---|
   | Host | `127.0.0.1` |
   | Port | `3306` |
   | Database | `vehicle_repair` |
   | User | `root` |
   | Password | *(empty)* |

   To change them, set env vars `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, or create `config/config.local.php` (git-ignored) returning `['db' => ['user' => '...', 'pass' => '...']]`.
5. Run:
   - XAMPP: open `http://localhost/BIT-Y3-G1-224012197-VehicleRepair/public/`
   - or built-in server: `php -S localhost:8000 -t public` then open `http://localhost:8000`
6. **Login fails or you see an error page?** Open `http://localhost/<folder>/public/check.php`. It tests PHP, extensions, MySQL, the database, tables and the demo login, and tells you what to fix. (It only answers on localhost; delete it before deployment.)
7. Set `APP_DEBUG=1` only while developing. By default errors are hidden from users and written to `storage/logs/app.log`.

### Demo accounts (password for all: `password`)
| Username | Role |
|---|---|
| `admin` | admin (full access) |
| `mechanic1`, `mechanic2` | mechanic |
| `customer1` | customer |

New users who register get the `customer` role; an admin can edit them (change role, username, email or password) on the Users page.

## 2. Architecture (3-tier / MVC, Day 8)
```
public/index.php        front controller + route table (only public folder)
public/assets/          css/style.css, js/api.js (fetch helper), js/app.js (UI logic)
src/bootstrap.php       autoloader (PSR-4 style), session, error handler, helpers
src/Support/            Database (PDO), Auth, Csrf, Flash, View
src/Models/             User, Customer, Vehicle, RepairJob  (prepared statements only)
src/Services/           Validator (reusable server-side rules)
src/Controllers/        Auth, Dashboard, Customer, Vehicle, RepairJob, User, Api
public/check.php        local setup diagnostic page (delete before deployment)
src/Views/              layout + page templates (escape output with e())
database/               schema.sql, seed.sql
docs/TEST_PLAN.md       test cases and evidence table
storage/logs/           private error log
```
Flow: browser -> `index.php?route=...` -> Controller -> Validator / Model (PDO) -> View (HTML) or JSON.

## 3. Database (3NF)
`users(user_id PK)` - `customers(customer_id PK)` - `vehicles(vehicle_id PK, customer_id FK, plate_no UNIQUE)` - `repair_jobs(job_id PK, vehicle_id FK, mechanic_id FK -> users)`.
One customer has many vehicles; one vehicle has many jobs; one mechanic (user) has many jobs. FK rules: deleting a customer/vehicle that is still referenced is blocked (`RESTRICT`, handled with a friendly message); deleting a mechanic sets `mechanic_id` to NULL.

## 4. Routes
| Route (`?route=`) | Method | Who | Purpose |
|---|---|---|---|
| `login`, `register` | GET/POST | public | Authentication |
| `logout` | POST | logged in | Log out |
| `dashboard` | GET | logged in | Counts per status |
| `customers`, `customer-form` | GET | admin/mechanic (form: any user to create) | List / form |
| `customer-save` | POST | create: any user; update: admin/mechanic | Create / update |
| `customer-delete` | POST | admin | Delete |
| `vehicles`, `vehicle-form`, `vehicle-save`, `vehicle-delete` | GET/POST | same rules as customers | Vehicles CRUD |
| `jobs`, `job-form`, `job-save`, `job-delete` | GET/POST | create/book: any user; update: admin/mechanic; delete: admin | Repair jobs CRUD (`?status=` filter) |
| `users`, `user-form` | GET | admin | List users / edit form |
| `user-save`, `user-delete` | POST | admin | Update (username, email, role, optional new password) / delete users |
| `api-vehicles` | GET | logged in | JSON live search |

### JSON API: `GET index.php?route=api-vehicles&q=toyota`
- `200` -> `{"data":[{"vehicle_id":1,"plate_no":"RAB 123 A","model":"Toyota Corolla","year":2015,"customer_id":1,"owner":"Uwase Marie"}],"meta":{"count":1}}`
- `400` search text longer than 60 characters, `401` not logged in, `405` wrong method, `500` generic server error (details only in the log).
The vehicles page uses it with Fetch: 300 ms debounce, `AbortController`, loading / empty / error states. Without JavaScript the normal search form still works.

## 5. Security controls
| Risk | Control | Where |
|---|---|---|
| SQL injection | PDO prepared statements, native prepares | all Models |
| XSS | `htmlspecialchars()` via `e()`; JS uses `textContent` | Views, `app.js` |
| CSRF | per-session token, `hash_equals`, POST-only mutations | `Support/Csrf.php`, every form |
| Passwords | `password_hash()` / `password_verify()` | `Models/User.php`, `AuthController` |
| Session | HttpOnly + SameSite cookie, `session_regenerate_id` on login, full destroy on logout | `bootstrap.php`, `Auth.php` |
| Validation | server-side rules (client-side is only feedback) | `Services/Validator.php` |
| Authorization | role checks on every action, not only login | `Auth::need()` |
| Info leaks | generic public error, details in `storage/logs/app.log` | `bootstrap.php` |

## 6. Tests and test evidence
Test plan: `docs/TEST_PLAN.md` (15 test cases: happy path + failure path).
Evidence: after running each test, save a screenshot in `docs/evidence/` named `T01.png`, `T02.png`, ... and fill the *Result* / *Evidence* columns of the plan. Summary (update after testing):

| Tests | Passed | Failed | Date | Tester |
|---|---|---|---|---|
| 15 | _ | _ | _ | HATEGEKIMANA Jean Damscene |

## 7. Deployment and rollback checklist
1. Create DB + least-privilege MySQL user (not `root`); import `schema.sql` (+ reviewed seed data; **change demo passwords**).
2. Point the web root at `public/`; set DB credentials through env vars or `config.local.php`.
3. `APP_DEBUG` unset; make `storage/logs` writable but not web-accessible; enable HTTPS.
4. Run the smoke tests (login, create vehicle, search) then the regression tests.
5. Backup first: `mysqldump vehicle_repair > backup.sql`. Roll back: restore the dump and redeploy the previous Git tag.

## 8. Known limitations
- `customers` is not linked to `users` (the required schema has no such column), so a customer-role user can book a repair for any vehicle; a real system would add `users.customer_id`.
- No password reset, no login rate limiting, no pagination.
