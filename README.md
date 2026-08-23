# 🏥 LifeCare Hospital Management System

<div align="center">

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)

**A fully functional Hospital Management System built with Core PHP, MySQL, HTML5, CSS3, and JavaScript.**

*BCA Semester-5 College Project*

[🌐 Live Demo](#) · [📷 Screenshots](#-screenshots) · [⚙️ Installation](#%EF%B8%8F-installation) · [📁 Project Structure](#-project-structure)

</div>

---

## 📋 Overview

**LifeCare HMS** is a beginner-friendly yet fully functional **Hospital Management System** built using **procedural PHP** and **MySQL** — no frameworks. It features a clean, modern blue-and-white UI, admin authentication, and complete **CRUD operations** for Doctors, Patients, and Appointments.

> 💡 Built as a BCA Semester-5 academic project — designed to be simple to understand, easy to explain during a viva, and showcase full-stack PHP/MySQL skills.

---

## ✨ Features

### 🌐 Public Website
| Feature | Description |
|---------|-------------|
| 🏠 **Home Page** | Hero section, live hospital stats, about section |
| 👨‍⚕️ **Our Doctors** | Live doctor directory pulled from the database |
| 📷 **Photo Gallery** | Hospital facility photos with hover effects |
| 📅 **Book Appointment** | Public appointment booking — no login required |
| 🩺 **Services** | Medical departments overview |
| 📞 **Contact Info** | Address, phone, email, working hours |

### 🔐 Admin Panel
| Feature | Description |
|---------|-------------|
| 🔑 **Secure Login** | Session-based authentication with MD5 hashing |
| 📊 **Dashboard** | Live stats — total doctors, patients, appointments |
| 👨‍⚕️ **Doctor CRUD** | Add, View, Edit, Delete doctors with modal forms |
| 🧑‍🤝‍🧑 **Patient CRUD** | Full patient management with gender, age, address |
| 📅 **Appointment CRUD** | Book, Edit, Cancel appointments with status tracking |

### 🛡️ Smart Features
- **Duplicate slot prevention** — same doctor + same date + time is blocked
- **Delete protection** — doctors/patients with linked appointments cannot be deleted
- **Auto patient registration** — public booking auto-registers new patients
- **Returning patient detection** — recognised by phone number on re-booking
- **Status tracking** — Pending / Confirmed / Cancelled with colour badges

---

## 📁 Project Structure

```
LifeCare-HMS/
│
├── 📁 frontend/                    ← All UI / client-side assets
│   ├── css/
│   │   └── style.css               ← Complete blue/white theme (custom, no Bootstrap)
│   ├── js/
│   │   └── main.js                 ← Common JS — modals, auto-hide alerts
│   └── images/
│       ├── hospital_exterior.jpg
│       ├── hospital_reception.jpg
│       ├── hospital_operation.jpg
│       ├── hospital_patient_room.jpg
│       └── doctor_consulting.jpg
│
├── 📁 backend/                     ← All server-side PHP
│   ├── config/
│   │   └── db.php                  ← DB connection + BASE_URL constant
│   ├── includes/
│   │   ├── header.php              ← Common navbar (uses BASE_URL)
│   │   └── footer.php              ← Common footer
│   └── admin/
│       ├── dashboard.php           ← Admin overview with live stats
│       ├── doctors.php             ← Doctor management CRUD
│       ├── patients.php            ← Patient management CRUD
│       └── appointments.php        ← Appointment management CRUD
│
├── 📁 database/
│   └── hospital.sql                ← DB schema + seed data (import this first)
│
├── 📄 index.php                    ← Public home page
├── 📄 login.php                    ← Admin login
├── 📄 logout.php                   ← Session logout
├── 📄 book_appointment.php         ← Public appointment booking
├── 📄 .gitignore
└── 📄 README.md
```

---

## ⚙️ Installation

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP 8.x)
- [Git](https://git-scm.com/)

### Steps

**1. Clone the repository**
```bash
git clone https://github.com/YOUR_USERNAME/LifeCare-HMS.git
```

**2. Move to XAMPP's htdocs folder**
```
Move the cloned folder to:  C:\Xampp\htdocs\HMS\
```

**3. Start XAMPP**
- Open **XAMPP Control Panel**
- Start **Apache** and **MySQL**

**4. Import the Database**
- Open `http://localhost/phpmyadmin`
- Click **Import** → Choose `database/hospital.sql` → Click **Go**

**5. Open the Website**

| Page | URL |
|------|-----|
| 🏠 Home | `http://localhost/HMS/` |
| 📅 Book Appointment | `http://localhost/HMS/book_appointment.php` |
| 🔐 Admin Login | `http://localhost/HMS/login.php` |
| 📊 Admin Dashboard | `http://localhost/HMS/backend/admin/dashboard.php` |

---

## 🔐 Default Admin Credentials

```
Username : admin
Password : admin123
```

> ⚠️ Change these credentials after deployment for security.

---

## 🗄️ Database Schema

**Database name:** `hospital_db`

| Table | Key Columns |
|-------|------------|
| `admin` | id, username, password, created_at |
| `doctors` | doctor_id, name, department, phone, email, created_at |
| `patients` | patient_id, name, age, gender, phone, address, created_at |
| `appointments` | appointment_id, patient_id (FK), doctor_id (FK), appointment_date, appointment_time, status, created_at |

> Foreign keys maintain referential integrity between appointments ↔ patients ↔ doctors.

---

## 💻 Tech Stack

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| Backend | PHP 8.x (Procedural — no frameworks) |
| Database | MySQL 8.x |
| Server | Apache via XAMPP |
| Auth | PHP Sessions + MD5 password hashing |
| Styling | 100% Custom CSS (no Bootstrap / Tailwind) |

---

## 📚 Concepts Demonstrated

| Concept | Where Used |
|---------|-----------|
| ✅ CRUD Operations | Doctors, Patients, Appointments pages |
| ✅ PHP Sessions | Admin login/logout authentication |
| ✅ SQL JOIN Queries | Appointments display (3-table join) |
| ✅ Foreign Keys | appointments → patients, doctors |
| ✅ SQL Injection Prevention | `mysqli_real_escape_string()` on all inputs |
| ✅ Responsive Design | CSS Grid + Flexbox + media queries |
| ✅ Form Validation | Server-side PHP + client-side HTML5 |
| ✅ Modular Code | Separated frontend / backend / database |
| ✅ Constants | `BASE_URL` in `db.php` for portable paths |

---

## 🎓 Academic Info

- **Project Type:** BCA Semester-5 College Project
- **Subject:** Web Technology / Database Management Systems
- **Stack:** PHP (Procedural), MySQL, HTML5, CSS3, JavaScript
- **Server:** XAMPP (Apache + MySQL)

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

---

<div align="center">

Made with ❤️ for BCA Semester-5 &nbsp;|&nbsp; LifeCare Hospital Management System

⭐ **Star this repo if it helped you!** ⭐

</div>
