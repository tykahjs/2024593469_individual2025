# STRATOS - Smart Digital Petrol Station System

## Project Description
STRATOS is a modern web-based petrol station management system designed to simulate a self-service digital experience for customers and a comprehensive dashboard for administrators. The system emphasizes user convenience, gamification (points/rewards), and secure transaction simulation.

## Features
### Customer Interface
- **Secure Authentication**: Login & Registration with password hashing and brute-force protection.
- **Dashboard**: Overview of spending, points, and fuel trends (Chart.js).
- **Digital Refueling**: Simulated fueling interface for RON95, RON97, and Diesel. Includes BUDI95 subsidy simulation.
- **Shop & Ordering**: E-commerce interface to purchase oils, merchandise, and snacks.
- **Rewards System**: Redeem accumulated points for vouchers or discounts.
- **Transaction History**: View past orders and status.

### Admin Interface
- **Dashboard**: Sales analytics and quick insights.
- **Product Management**: Add or remove shop products (CRUD).
- **Order Management**: Update status of customer shop orders.

## Technical Details
- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript (Chart.js).
- **Backend**: Native PHP (Procedural).
- **Database**: MySQL.
- **Security**: `password_hash()` for credentials, Prepared Statements for SQL injection prevention, Brute-force lockout mechanism.

## Setup Instructions (XAMPP)
1. **Clone/Download** the repository to your `htdocs` folder.
2. **Start Apache & MySQL** in XAMPP Control Panel.
3. Access `http://localhost/phpmyadmin` and Create a new database named `stratos_db`.
4. Import the provided `database.sql` file into the `stratos_db`.
5. Open `conn/config.php` and verify database credentials (default: root, empty password).
6. Access the application at `http://localhost/stratos_petrol/`.

## Default Credentials
- **Admin**: `admin@stratos.com` / `password`
- **Customer**: `user@demo.com` / `password`

## Disclaimer
This system is developed for academic purposes only. All data and transaction processes are simulated.
