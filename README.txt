TOURISM DESTINATION GUIDE AND BOOKING SYSTEM (PHP + MySQL / XAMPP)

INSTALL:
1. Copy the tourism_destination_guide folder into C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open http://localhost/phpmyadmin
4. Click Import, choose database.sql from this folder, and click Import/Go.
5. Open http://localhost/tourism_destination_guide/
6. Register a regular account to submit booking requests and reviews.

ADMIN ACCOUNT:
Register an account normally first. In phpMyAdmin, select tourism_guide > users.
Edit that user's role field from user to admin. Then log in again and open Admin.

Database defaults in includes/config.php: host localhost, username root, password blank.
If your XAMPP MySQL password differs, edit includes/config.php.

Includes: Home, destination gallery/search, destination detail, registration/login,
booking requests, user booking history, reviews, admin dashboard and booking status.
This is a student prototype; do not use it for real payment or sensitive information.
