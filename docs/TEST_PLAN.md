# Test Plan - Online Vehicle Repair Shop

Tester: HATEGEKIMANA Jean Damscene (224012197). Environment: PHP 8.x, MySQL, Chrome. Seed data loaded (`database/seed.sql`).
Fill **Result** (Pass/Fail) and **Evidence** (screenshot name, HTTP status, SQL query) while you run each test.

| # | Type | Precondition | Action / Input | Expected result | Result | Evidence |
|---|---|---|---|---|---|---|
| 1 | Happy | none | Register `tester1`, `tester1@example.com`, password `Test1234`, same confirm | Redirect to login, flash "Account created"; 1 new `users` row with role `customer` and a bcrypt `password_hash` | | |
| 2 | Failure | user `admin` exists | Register with username `admin` | Form re-shown, error "already taken", typed values kept, no new row | | |
| 3 | Happy | seed loaded | Log in as `admin` / `password` | Redirect to dashboard, flash welcome, "Customers" and "Users" links visible | | |
| 4 | Failure | none | Log in as `admin` with a wrong password | Stay on login, "Invalid username or password.", no session | | |
| 5 | Happy | logged in as `admin` | Create customer: `Test Person`, `+250788555000`, `test@example.com` | Redirect to customers list, success flash, 1 new row; refreshing the page does not add a second row (PRG) | | |
| 6 | Failure | logged in as `admin` | Create customer with email `marie@example.com` (duplicate) and phone `abc` | Both errors shown beside fields, inputs preserved, no row inserted | | |
| 7 | Happy | logged in as `mechanic1` | Create vehicle: owner Uwase Marie, plate `rax 999 z`, model `Mazda 3`, year `2019` | Row saved with plate `RAX 999 Z` (uppercased), appears in list | | |
| 8 | Boundary | logged in | Create vehicle with year `1949` (and again with `2099`) | Error "Enter a year between 1950 and ..."; no row | | |
| 9 | Happy (JSON) | logged in, on Vehicles page | Type `toyota` in search box; open DevTools > Network | One request `route=api-vehicles&q=toyota` after ~300 ms pause, status 200, JSON `{data, meta}`; only Toyota rows shown without page reload | | |
| 10 | Failure (API) | not logged in | Open `index.php?route=api-vehicles&q=a` directly | Status 401 and JSON message; no data | | |
| 11 | Happy | logged in as `mechanic1` | Log repair job for a vehicle: description "Replace battery", cost 80000, status in_progress, mechanic mechanic1 | Job saved; dashboard counts update; cost shown as 80,000 | | |
| 12 | Failure (CSRF) | logged in as `admin` | In DevTools remove/alter the hidden `csrf` input of a delete form, submit | HTTP 403 "Forbidden"; record still in DB | | |
| 13 | Failure (FK) | logged in as `admin` | Delete customer `Uwase Marie` (has vehicles) | Friendly error "still has vehicles"; no crash; row remains | | |
| 14 | Security (XSS + role) | (a) admin; (b) `customer1` | (a) Create customer named `<script>alert(1)</script>`; (b) as `customer1` open `index.php?route=users` | (a) Name shown as text, no alert; (b) "Access denied" page, HTTP 403 | | |
| 15 | Happy / Failure | logged in as `admin` | Users > Edit `customer1`: change role to `mechanic`, new password `Newpass123`; then try username `admin` | First save succeeds (role changed, can log in with the new password); second shows "Another user already has this username", input kept, no change | | |

## Extra checks (optional, for the demo)
- Customer role: booking creates a `pending` job with no mechanic and cost 0 even if the POST is edited by hand.
- Refresh after every successful POST: no duplicate rows.
- Resize the browser below 640 px: menu button appears, tables scroll horizontally.
- JavaScript disabled: forms and the search form still work (server-side validation and results).
- Wrong DB password in `config.local.php`: user sees a generic error page; the cause is only in `storage/logs/app.log`.
