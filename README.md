# Laravel Blade Layout Project

A beginner-friendly Laravel project built to understand the core concepts of **Laravel Blade Templating**, **Layouts**, **Routing**, and **Database Connectivity**.

The project consists of **Home**, **About**, and **Contact** pages created using Laravel Blade. A common **Header** and **Footer** are shared across all pages using a master layout. The **Index page automatically redirects users to the Home page**, where **student records are fetched from the MySQL database and displayed in a table format**. This project demonstrates reusable Blade layouts, page navigation, database connectivity, and dynamic data rendering using Laravel.

---

# 📌 Features

- Laravel Blade Templates
- Master Blade Layout
- Shared Header
- Shared Footer
- Home Page
- About Page
- Contact Page
- Index Page Redirects to Home Page
- Display Student Records from Database
- Database Table View
- Reusable Blade Components
- Copyright Footer

---

# 📄 Pages

## 🏠 Home Page

- Displays student records from the MySQL database.
- Shows database records in a table format.
- Uses the common Header and Footer.

## ℹ️ About Page

- Built using Laravel Blade.
- Uses the common Header and Footer.

## 📞 Contact Page

- Built using Laravel Blade.
- Uses the common Header and Footer.

## 🔄 Index Page

- Automatically redirects users to the Home page.

---

# 🛠 Technologies Used

- Laravel 11
- PHP
- MySQL
- Blade Template Engine
- HTML5
- CSS3
- XAMPP
- Git
- GitHub

---

# 📂 Project Structure

```text
LaravelProjCreation/
│
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
│   └── views/
│       ├── layout.blade.php
│       ├── home.blade.php
│       ├── about.blade.php
│       ├── contact.blade.php
│       ├── header.blade.php
│       └── footer.blade.php
├── routes/
├── storage/
├── tests/
├── artisan
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

---

# 🗄 Database

The Home page retrieves student records from the MySQL database and displays them in a table format using Laravel.

---

# ⚙ Installation Guide

## 1️⃣ Clone Repository

```bash
git clone https://github.com/sirajmunirappdeveloper/laravel-blade-layout-project.git
```

## 2️⃣ Open Project

```bash
cd laravel-blade-layout-project
```

## 3️⃣ Install Composer Dependencies

```bash
composer install
```

## 4️⃣ Create Environment File

```bash
copy .env.example .env
```

## 5️⃣ Generate Application Key

```bash
php artisan key:generate
```

## 6️⃣ Configure Database

Open the `.env` file and update your MySQL database credentials.

Example:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=
```

## 7️⃣ Run Migrations (If Required)

```bash
php artisan migrate
```

## 8️⃣ Start Laravel Server

```bash
php artisan serve
```

Open your browser:

```
http://127.0.0.1:8000
```

---

# 📚 Learning Objectives

This project was created to practice:

- Laravel Project Structure
- Blade Templates
- Master Layout
- @extends
- @section
- @yield
- Routes
- Redirects
- Database Connection
- Display Database Records
- Shared Header & Footer
- Dynamic Data Rendering

---

# 📸 Screenshots

### Home Page

(Add Screenshot Here)

### About Page

(Add Screenshot Here)

### Contact Page

(Add Screenshot Here)

---

# 📄 Footer

```
Copyright © 2026
Main Page
```

---

# 👨‍💻 Author

**Siraj Munir**

GitHub: https://github.com/sirajmunirappdeveloper

---

# 📄 License

This project is created for learning purposes.