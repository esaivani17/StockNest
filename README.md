# StockNest – Smart Stationery Store Management System

## About the Project

StockNest is a web-based stationery store management system developed using PHP and MySQL. It helps stationery shop administrators manage products, staff, stock availability and sales activities.

The system provides separate Admin and Staff sections to make daily stationery store operations easier and more organized.

## Main Features

### Admin Module
- Admin dashboard
- Add and manage staff
- View and manage products
- Edit product details
- Deactivate products
- Monitor low-stock products
- View sales records

### Staff Module
- Staff dashboard
- Product billing
- Process customer sales
- Generate and view receipts

### Other Features
- Application entry page
- Login and logout
- Initial setup
- User authentication
- Database connectivity
- Stock management during sales

## Technologies Used

- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL
- Local Server: XAMPP

## Project Structure

```text
StockNest/
│
├── admin/
│   ├── add-staff.php
│   ├── dashboard.php
│   ├── deactivate-product.php
│   ├── edit-product.php
│   ├── low-stock.php
│   ├── products.php
│   ├── sales.php
│   ├── staff.php
│   └── toggle-staff.php
│
├── config/
│   └── database.php
│
├── css/
│   └── style.css
│
├── includes/
│   └── auth.php
│
├── js/
│   └── script.js
│
├── staff/
│   ├── billing.php
│   ├── dashboard.php
│   ├── process-sale.php
│   └── receipt.php
│
├── index.php
├── login.php
├── logout.php
├── setup.php
└── README.md
```

## Database

Database name: `stocknest_db`

The database stores user, product and sales information.

## Installation and Setup

1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy the StockNest folder into the `htdocs` directory.
4. Open phpMyAdmin and create the database `stocknest_db`.
5. Import the project's SQL file, if available.
6. Configure the database connection in `config/database.php`.
7. Open the application in your browser:

   `http://localhost/StockNest/`

## Project Purpose

The main objective of StockNest is to provide a simple and organized system for managing stationery store activities, including staff management, product management, stock monitoring and sales processing.

## Author

Developed as a BCA academic project.
