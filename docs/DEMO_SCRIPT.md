# 3-minute demo script
1. (20 s) Problem: customers book repairs, mechanics log jobs. Show roles: admin, mechanic, customer.
2. (20 s) Architecture: `public/index.php` -> Controller -> Validator/Model (PDO) -> View. Show folder tree.
3. (40 s) CRUD: create, edit, delete a vehicle; log a repair job.
4. (30 s) Validation failure: duplicate plate -> errors shown, input preserved. Refresh after save -> no duplicate (PRG).
5. (30 s) Live search on Vehicles; show the JSON response in the Network tab.
6. (20 s) Security: CSRF token in a form + prepared statement in `Models/Vehicle.php`; one test that failed and how you fixed it.
7. (10 s) Show the new rows in phpMyAdmin.
8. (10 s) Trade-offs / limitations (README section 8) and next improvements.
