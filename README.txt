TURFBOOK - PHP + MYSQL TURF MANAGEMENT SYSTEM

REQUIREMENTS
- XAMPP with Apache + MySQL
- PHP 8.x recommended

INSTALLATION
1. Copy TurfManagement folder into C:\xampp\htdocs\
2. Start Apache and MySQL from XAMPP.
3. Open http://localhost/phpmyadmin
4. Create/import database using database/turf_management.sql
5. Open http://localhost/TurfManagement/

USER
Register a new account and book a turf.

ADMIN
URL: http://localhost/TurfManagement/admin/admin_login.php
Username: admin
Password: password123

NOTE
The database contains a bcrypt hash for the default admin password. Payment methods are demo/local booking methods; Razorpay is not integrated yet.

IMAGE FILES
The SQL seed references turf1.jpg, turf2.jpg and turf3.jpg. Add your own turf photos with these names under assets/images/.
