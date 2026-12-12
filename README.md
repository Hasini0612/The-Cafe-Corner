# ☕ The Cafe Corner

A responsive coffee-themed web application built with PHP, MySQL, HTML, CSS, and JavaScript.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

## 🌐 Live Demo

**[Visit The Cafe Corner](https://thecafecorner.site.je/)**

The application is hosted on InfinityFree with PHP and MySQL database integration.

> **Portfolio demonstration only — not production-ready.**
> Please use fictional information when testing the order form.
> Do not submit real customer or sensitive personal information.

## 📖 Project Overview

The Cafe Corner is a coffee-themed website demonstration that presents café information, a coffee menu, and an online order form.

The project combines a responsive frontend with PHP backend functionality and MySQL database integration. It also includes a basic login page and database configuration templates.

This project demonstrates practical skills in full-stack web development, database management, responsive design, and web application deployment.

## ✨ Features

- Responsive website design
- Home and About Us pages
- Coffee menu and offers
- Online order form
- MySQL database integration
- Server-side form validation
- Prepared MySQL statements
- One-time order-form token
- Post/Redirect/Get submission flow
- Password hash verification using `password_verify()`
- Separate local database configuration
- Live web hosting
- Mobile-friendly navigation

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and responsive design |
| JavaScript | Frontend interactions |
| PHP | Backend development |
| MySQL | Database management |
| Apache | Web server |
| XAMPP | Local development environment |
| InfinityFree | Live website hosting |
| Git & GitHub | Version control |

## 📋 Requirements

- PHP 8.0 or later with the `mysqli` extension
- MySQL 5.7+ or compatible MariaDB
- Apache 2.4+ or another PHP-capable web server
- XAMPP or a similar local development environment

## ⚙️ Local Setup

### 1. Clone the repository

```bash
git clone https://github.com/Hasini0612/The-Cafe-Corner.git
```

Copy the project folder into your web server's document root.

For XAMPP, use:

```text
C:\xampp\htdocs\The-Cafe-Corner
```

### 2. Start the local server

Open the XAMPP Control Panel and start:

- Apache
- MySQL

### 3. Create the database

Open phpMyAdmin or your MySQL client and create the database:

```sql
CREATE DATABASE coffeorder_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;
```

Import the following file:

```text
database/schema.sql
```

Alternatively, use the MySQL command line:

```bash
mysql -u root -p coffeorder_db < database/schema.sql
```

The schema creates table structures only. It does not contain customer records or default login credentials.

For an existing database, create a backup before making changes.

### 4. Create a dedicated database user

Replace the example password with a strong local password.

```sql
CREATE USER 'cafe_app'@'localhost'
IDENTIFIED BY 'replace-with-a-strong-local-password';

GRANT SELECT ON coffeorder_db.account
TO 'cafe_app'@'localhost';

GRANT SELECT, INSERT ON coffeorder_db.order_form
TO 'cafe_app'@'localhost';
```

### 5. Configure the database connection

Use the provided configuration templates to create the required local configuration files.

If `config.php` is not already included, create it from `config.example.php`.

Create `config.local.php` using the local configuration template, if available, and enter your own database connection details.

Never publish actual database passwords or private configuration files.

### 6. Run the application

Open the following URL in your browser:

```text
http://localhost/The-Cafe-Corner/
```

## 🗄️ Database Structure

The application uses two main database tables:

| Table | Purpose |
|---|---|
| `account` | Stores account information and password hashes |
| `order_form` | Stores submitted order information |

The database schema does not include actual customer records, account records, or default credentials.

## 🔐 Security and Login

The project includes basic security measures:

- Prepared SQL statements
- Server-side input validation
- Password hash verification
- One-time order-form tokens
- Separate private database configuration
- Apache access restrictions for local configuration files

No default login account is provided.

To enable login, create an account through a trusted private process and store a password hash generated using PHP's `password_hash()` function.

The login system does not include password recovery or login throttling and is not suitable for production authentication.

## 🎨 Images and Licensing

The public source-code release includes project-created SVG illustrations.

Original raster photographs are excluded because their licenses and permissions have not been verified.

The hosted demonstration may differ visually from the source-code release.

## 🛡️ Privacy and Deployment

This project is intended for academic and portfolio demonstration purposes.

The order form collects contact and address information. Visitors should use fictional information when testing the application.

Production use would require additional security controls, privacy policies, data retention procedures, and authentication improvements.

Some external dependencies are loaded through CDNs, which may receive visitor connection metadata.

## 🚀 Deployment

The live demonstration is hosted using:

- InfinityFree web hosting
- PHP backend
- MySQL database
- HTTPS

Live website:

https://thecafecorner.site.je/

## 📚 Learning Outcomes

Through this project, I developed practical experience in:

- Full-stack web development
- PHP and MySQL integration
- Database design and management
- Responsive web design
- Form validation
- Basic web application security
- Web hosting and deployment
- Debugging and troubleshooting
- Git and GitHub version control

## 👩‍💻 Developer

**G.B. Hasini Kushalya Botheju**

Applied Information Technology Undergraduate

- [GitHub](https://github.com/Hasini0612)
- [LinkedIn](https://www.linkedin.com/in/hasini-kushalya/)
- [Portfolio](https://hasini0612.github.io/)

---

⭐ Thank you for visiting The Cafe Corner project!

Developed as an academic and personal portfolio project.
