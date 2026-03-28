# 🛍️ Felt Store — E-Commerce Website

A full-stack e-commerce website developed as a 6th Semester Practical Board Exam Project for CSIT.

---

## 🔧 Technologies Used

| Layer      | Technology            |
|------------|-----------------------|
| Frontend   | HTML, CSS, JavaScript |
| Backend    | PHP                   |
| Database   | MySQL (via XAMPP)     |
| Server     | Apache (XAMPP)        |

---

## 📄 Pages Overview

| Page            | File                | Description                |
|-----------------|---------------------|----------------------------|
| Home            | index.php           | Landing page with products |
| Products        | products.php        | All products listing       |
| Product Details | product_details.php | Single product view        |
| Cart            | cart.php            | Shopping cart              |
| Checkout        | checkout.php        | Order placement            |
| Contact         | contact.php         | Contact form               |
| Success         | success.php         | Order success page         |
| Admin Panel     | admin/              | Admin dashboard            |

---

## ⚙️ How to Run Locally

1. Clone the repository
   git clone https://github.com/sangyaaa/felt_store.git

2. Move folder to XAMPP
   Copy the folder to → C:/xampp/htdocs/felt_store

3. Setup Database
   - Open phpMyAdmin at http://localhost/phpmyadmin
   - Create a new database named felt_store
   - Click Import → select database.sql → click Go

4. Configure Database Connection
   - Copy includes/dbsample.php → rename to db.php
   - Edit your credentials inside db.php

5. Start XAMPP
   - Open XAMPP Control Panel
   - Start Apache and MySQL

6. Open in Browser
   http://localhost/felt_store

---

## 📁 Folder Structure

felt_store/
├── admin/               → Admin panel files
├── assets/              → Images, CSS, JS files
├── includes/            → DB config and reusable components
├── cart.php
├── checkout.php
├── contact.php
├── index.php
├── product_details.php
├── products.php
├── success.php
├── database.sql         → Database export file
├── README.md            → Project documentation
└── .gitignore           → Ignored sensitive files

---

## ✨ Features

- Product listing and detail view
- Add to cart functionality
- Checkout process
- Product filter and search function
- Admin panel for product management
- Responsive design

---

## 📌 Security Note

Database credentials are stored in includes/db.php
which is excluded from this repo via .gitignore for security.
Use dbsample.php as a reference to set up your own db.