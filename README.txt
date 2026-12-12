TASTYBITE - BCA PHP/MySQL project
1) Extract folder TastyBite into C:\xampp1\htdocs\
2) Start Apache and MySQL in XAMPP.
3) Open phpMyAdmin and Import database.sql. It creates database food_ordering.
4) config.php is pre-set to MySQL port 3307, username root, blank password. Change if needed.
5) Open http://localhost/TastyBite/
6) Register a customer to use checkout.
7) Admin: open http://localhost/TastyBite/setup_admin.php ONCE.
   Login at http://localhost/TastyBite/admin/login.php with admin / admin123.
   Delete setup_admin.php after creating admin.
8) COD orders are functional. Online payment selection currently saves an order as pending and shows setup instructions.
   To activate real test checkout, configure Razorpay test keys and add Razorpay order creation + signature verification.
   Do not use live keys for a college demo.
Pizza customizer: Paneer, mushroom, capsicum and olives are visually layered; price updates; ingredient pills update.
This is an academic starter, not production-ready. Add CSRF protection, server-side validation, payment verification,
admin food management, and HTTPS before deployment.
