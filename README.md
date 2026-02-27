# 🗳️ Election Management Website

A complete Election Management Website developed using **PHP, MySQL, HTML, CSS, JavaScript, and NodeMailer**.  
This system allows voters to register, verify via email, and securely participate in the voting process.

---

## 🚀 Features

- 🧑‍💼 User Registration & Login System
- 📧 Email Verification using NodeMailer
- 🔐 Secure Authentication
- 🗳️ Online Voting System
- 📊 Admin Panel for Managing Candidates
- 📈 Real-time Vote Counting
- 🛡️ Session Management & Validation
- 📱 Responsive Design (Mobile Friendly)

---

## 🛠️ Technologies Used

| Technology | Purpose |
|------------|----------|
| PHP | Backend Logic |
| MySQL | Database Management |
| HTML5 | Structure |
| CSS3 | Styling |
| JavaScript | Client-side Validation |
| NodeMailer | Email Verification System |
| XAMPP / Apache | Local Server |

---

## 📂 Project Structure


Election/
│── admin/
│── user/
│── config/
│── assets/
│── database/
│── index.php
│── login.php
│── register.php
│── vote.php
│── results.php
│── README.md


---

## ⚙️ Installation Guide

### 1️⃣ Clone the Repository


git clone https://github.com/harshvishwakarm07/Election.git


### 2️⃣ Move to Project Folder


cd Election


### 3️⃣ Setup Database

- Open phpMyAdmin
- Create a new database (e.g., `election_db`)
- Import the provided SQL file

### 4️⃣ Configure Database Connection

Update `config.php`:


$host = "localhost";
$user = "root";
$password = "";
$database = "election_db";


### 5️⃣ Setup NodeMailer

- Install Node.js
- Install dependencies:


npm install nodemailer


- Configure email credentials in mail configuration file.

---

## 🔐 Security Features

- Password Hashing
- Session Protection
- Input Validation
- Email Verification
- Duplicate Vote Prevention

---

## 📸 Screenshots

(Add screenshots of your homepage, login page, admin panel here)

---

## 📌 Future Improvements

- OTP Based Login
- Aadhaar / ID Verification
- Blockchain-based Vote Security
- Live Analytics Dashboard
- Multi-language Support

---

## 👨‍💻 Developer

**Harsh Vishwakarma**  
GitHub: https://github.com/harshvishwakarm07

---

## 📜 License

This project is developed for educational purposes.
