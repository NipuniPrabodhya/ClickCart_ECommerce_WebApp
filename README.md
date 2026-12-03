# ClickCart – E-Commerce Web Application

ClickCart is a full-stack e-commerce web application developed using HTML, CSS, JavaScript, PHP and MySQL. The application provides a user-friendly online shopping experience, allowing customers to browse products, manage shopping carts, place orders and submit customer inquiries.

## Project Background

ClickCart is an independently reconstructed and enhanced version of a first-year undergraduate group project originally completed in 2023.

The application demonstrates full-stack web development, responsive user interface design, relational database management and the implementation of core e-commerce functionalities using HTML, CSS, JavaScript, PHP and MySQL.

![Homepage](screenshots/HomePage.png)

## Technologies Used

- **HTML5** – Web page structure
- **CSS3** – User interface design and responsive layouts
- **JavaScript** – Client-side interactions and form validation
- **PHP** – Server-side application development
- **MySQL** – Database management and data storage
- **phpMyAdmin** – Database administration
- **XAMPP** – Local development environment

## Key Features

### Product Management

- Browse products across multiple categories.
- Search and filter available products.
- View product information, prices and availability.
- Display featured products on the homepage.

### Shopping Cart

- Add products to the shopping cart.
- Update product quantities.
- Remove unwanted products.
- Automatically calculate subtotals and order totals.
- Validate product stock availability.
- Maintain shopping cart data using PHP sessions.

### Checkout and Order History

- Enter customer delivery information.
- Place orders using cash on delivery.
- Store order information in the database.
- Update product stock after order placement.
- View previous orders and their details.

### Customer Authentication

- Customer account registration.
- User login and logout.
- Password hashing and verification.
- Session-based authentication.

### Contact Us

- Submit customer inquiries through a contact form.
- Validate customer input.
- Store inquiries in the MySQL database.
- Display submission confirmation and error messages.

## Application Screenshots

### Homepage

![Homepage](screenshots/HomePage.png)

### Product Catalogue

![Product Catalogue](screenshots/Products.png)

### Shopping Cart

![Shopping Cart](screenshots/ShoppingCart.png)

### Contact Us

![Contact Us](screenshots/ContactUs.png)

## System Architecture

The application follows a traditional three-layer web architecture.

- **Presentation Layer:** HTML, CSS and JavaScript.
- **Application Layer:** PHP for server-side processing and business logic.
- **Data Layer:** MySQL for persistent data storage.

## Database Design

The application uses a relational database named `clickcart_db`.

| Table | Description |
|---|---|
| users | Customer account information |
| categories | Product categories |
| products | Product details, prices and inventory |
| orders | Customer order records |
| order_items | Individual products within orders |
| order_shipping | Delivery and payment information |
| contact_messages | Customer inquiries |

## Project Structure

```text
ClickCart/
├── assets/
├── config/
│   └── db.php
├── database/
│   └── clickcart.sql
├── includes/
├── screenshots/
├── index.php
├── shop.php
├── product.php
├── cart.php
├── handle_cart.php
├── checkout.php
├── process_order.php
├── orders.php
├── contact.php
├── login.php
├── register.php
├── logout.php
├── .gitignore
└── README.md
```

## Installation and Setup

### Prerequisites

- XAMPP
- PHP
- MySQL or MariaDB
- Web browser

### Setup Instructions

**1. Clone the repository into the XAMPP htdocs directory.**

```bash
git clone https://github.com/NipuniPrabodhya/ClickCart_ECommerce_WebApp.git ClickCart
```

**2. Start Apache and MySQL using the XAMPP Control Panel.**

**3. Configure the database.**

- Open phpMyAdmin at `http://localhost/phpmyadmin/`.
- Import the `database/clickcart.sql` file.
- Ensure the `clickcart_db` database is available.

**4. Configure the database connection.**

Update the database connection settings in `config/db.php` according to your local development environment.

**5. Run the application.**

Open the following URL in your browser:

```text
http://localhost/ClickCart/
```

## Future Enhancements

- Admin dashboard for product and inventory management.
- Customer order status tracking.
- Online payment gateway integration.
- Customer product reviews and ratings.
- Email notifications for orders and customer inquiries.

## Academic Information

- **Original Project:** First-Year Undergraduate Group Project (2023)
- **Current Version:** Independent Project Reconstruction (2026)
- **Domain:** Full-Stack Web Development
- **Application Type:** E-Commerce Web Application

---

Developed as an academic and portfolio project to demonstrate practical web development and database management skills.