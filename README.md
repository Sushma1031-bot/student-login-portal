# 🎓 Student Login Portal

## 📌 Project Overview

The Student Login Portal is a web-based application developed using HTML, CSS, PHP, and MySQL. The project allows students to register, log in securely, and access a personalized dashboard containing academic information and announcements.

This project demonstrates the implementation of user authentication, database connectivity, session management, and CRUD operations using PHP and MySQL.

---

## 🚀 Features

### User Authentication
- Student Registration
- Student Login
- Session Management
- Logout Functionality

### Student Dashboard
- Welcome Message
- Student Profile Information
- Student ID Display
- Course Details
- Semester Information
- Attendance Overview
- Academic Results Table
- Announcements Section

### Database Integration
- MySQL Database Connectivity
- Data Storage and Retrieval
- Server-Side Validation

---

## 🛠️ Technologies Used

- HTML5
- CSS3
- PHP
- MySQL
- XAMPP Server
- Visual Studio Code
- Git & GitHub

---

## 📂 Project Structure

```text
Student-Login-Portal/
│
├── index.html
├── register.html
├── style.css
├── register.php
├── login.php
├── dashboard.php
├── logout.php
├── database.sql
└── README.md
```

---

## ⚙️ Installation & Setup

### Step 1: Install Required Software

- Visual Studio Code
- XAMPP

### Step 2: Start XAMPP

Start the following services:

```text
Apache
MySQL
```

---

### Step 3: Create Database

Open:

```text
http://localhost/phpmyadmin
```

Create a database:

```sql
CREATE DATABASE student_portal;
```

Create table:

```sql
CREATE TABLE students(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
password VARCHAR(255)
);
```

---

### Step 4: Place Project Folder

Copy the project folder into:

```text
C:\xampp\htdocs\
```

Example:

```text
C:\xampp\htdocs\Student-Login-Portal
```

---

### Step 5: Run the Project

Open your browser and visit:

```text
http://localhost/Student-Login-Portal/register.html
```

Register a new student account.

Then login using:

```text
http://localhost/Student-Login-Portal/index.html
```

---

## 🎯 Functionalities

### Registration Module
- Collects student information.
- Stores data in MySQL database.

### Login Module
- Verifies student credentials.
- Creates user session upon successful login.

### Dashboard Module
- Displays student information.
- Shows academic details and announcements.

### Logout Module
- Ends user session securely.

---

## 💡 Learning Outcomes

Through this project, I learned:

- Frontend Development using HTML and CSS
- Backend Development using PHP
- MySQL Database Management
- Form Handling in PHP
- Session Management
- User Authentication Systems
- Client-Server Architecture
- Git and GitHub Version Control

---

### Login Page

```md
![Login Page](screenshots/login.png)
```

### Dashboard Page

```md
![Dashboard](screenshots/dashboard.png)
```

---

## 🔮 Future Enhancements

- Password Hashing and Encryption
- Forgot Password Feature
- Email Verification
- Student Profile Editing
- Admin Dashboard
- Attendance Management
- Result Management System
- Course Registration Module
- Responsive Mobile Design

---

## 👨‍💻 Author

Developed as an Academic Project using HTML, CSS, PHP, and MySQL.

---

## ⭐ Conclusion

The Student Login Portal is a beginner-friendly full-stack web application that demonstrates user authentication, database connectivity, and session management. The project provides a strong foundation for developing advanced student management and educational portal systems.
