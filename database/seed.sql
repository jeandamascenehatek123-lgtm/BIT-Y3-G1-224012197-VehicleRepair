USE vehicle_repair;
-- Demo accounts: every password below is "password" (bcrypt hash). Change them after the demo.
INSERT INTO users (username, email, password_hash, role) VALUES
('admin',    'admin@repairshop.rw', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('mechanic1','mech1@repairshop.rw', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mechanic'),
('mechanic2','mech2@repairshop.rw', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mechanic'),
('customer1','cust1@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer');

INSERT INTO customers (full_name, phone, email) VALUES
('Uwase Marie',      '+250788100001', 'marie@example.com'),
('Habimana Eric',    '+250788100002', 'eric@example.com'),
('Mukamana Chantal', '+250788100003', 'chantal@example.com');

INSERT INTO vehicles (customer_id, plate_no, model, year) VALUES
(1, 'RAB 123 A', 'Toyota Corolla', 2015),
(1, 'RAC 456 B', 'Suzuki Swift',   2018),
(2, 'RAD 789 C', 'Toyota RAV4',    2012),
(3, 'RAE 321 D', 'Honda Fit',      2016);

INSERT INTO repair_jobs (vehicle_id, mechanic_id, description, cost, status) VALUES
(1, 2,    'Replace front brake pads and check discs.',                 45000.00, 'completed'),
(2, 2,    'Engine oil and filter change.',                             25000.00, 'in_progress'),
(3, 3,    'Diagnose air-conditioning failure.',                            0.00, 'pending'),
(4, NULL, 'Customer booking: strange noise from rear suspension.',         0.00, 'pending');
