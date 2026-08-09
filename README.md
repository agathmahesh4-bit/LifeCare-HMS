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
| 👨‍⚕️ **Our Doctors** | Live doctor directory from database with department filters |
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
- **Duplicate appointment prevention** — same doctor, same slot blocked
- **Delete protection** — doctors/patients with linked appointments cannot be deleted
- **Auto patient registration** — public booking auto-registers new patients
- **Returning patient detection** — recognized by phone number on re-booking
- **Status tracking** — Pending / Confirmed / Cancelled with color badges

---

## 🖼️ Screenshots

> **Home Page** — Hero, Stats, Services  
> **Admin Dashboard** — Live stats cards, recent appointments  
> **Doctor Management** — CRUD with modal popups  
> **Book Appointment** — Public booking form with OPD info panel  
> **Photo Gallery** — Hospital facility showcase  

*(Run locally via XAMPP to see the full interface)*

---

## 🗂️ Project Structure

```
LifeCare-HMS/
│
├── 📄 index.php                  ← Public home page
├── 📄 login.php                  ← Admin login
├── 📄 logout.php                 ← Session logout
├── 📄 book_appointment.php       ← Public appointment booking
├── 📄 hospital.sql               ← Database schema + seed data
│
├── 📁 css/
│   └── style.css                 ← Complete blue/white theme
│
├── 📁 images/
│   ├── hospital_exterior.jpg
│   ├── hospital_reception.jpg
│   ├── hospital_operation.jpg
│   ├── hospital_patient_room.jpg
│   └── doctor_consulting.jpg
│
├── 📁 includes/
│   ├── db.php                    ← Database connection
│   ├── header.php                ← Common navbar
│   └── footer.php                ← Common footer
│
└── 📁 admin/
    ├── dashboard.php             ← Admin dashboard
    ├── doctors.php               ← Doctor management (CRUD)
    ├── patients.php              ← Patient management (CRUD)
    └── appointments.php          ← Appointment management (CRUD)
```

---

## ⚙️ Installation

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP)
- Git

### Steps

**1. Clone the repository**
```bash
git clone https://github.com/YOUR_USERNAME/LifeCare-HMS.git
```

**2. Move to XAMPP's htdocs folder**
```bash
# Windows
move LifeCare-HMS C:\Xampp\htdocs\HMS

# Or simply copy the folder to:
C:\Xampp\htdocs\HMS\
```

**3. Start XAMPP**
- Open **XAMPP Control Panel**
- Start **Apache** and **MySQL**

**4. Import the Database**
- Open `http://localhost/phpmyadmin`
- Click **Import** → Choose `hospital.sql` → Click **Go**

*Or via command line:*
```bash
mysql -u root -e "source C:/Xampp/htdocs/HMS/hospital.sql"
```

**5. Open the Website**

| Page | URL |
|------|-----|
| 🏠 Home | `http://localhost/HMS/` |
| 📅 Book Appointment | `http://localhost/HMS/book_appointment.php` |
| 🔐 Admin Login | `http://localhost/HMS/login.php` |

---

## 🔐 Default Admin Credentials

```
Username: admin
Password: admin123
```

> ⚠️ Change these after deployment for security.

---

## 🗄️ Database Schema

**Database name:** `hospital_db`

| Table | Columns |
|-------|---------|
| `admin` | id, username, password, created_at |
| `doctors` | doctor_id, name, department, phone, email, created_at |
| `patients` | patient_id, name, age, gender, phone, address, created_at |
| `appointments` | appointment_id, patient_id (FK), doctor_id (FK), appointment_date, appointment_time, status, created_at |

> Foreign keys ensure referential integrity between appointments ↔ patients ↔ doctors.

---

## 💻 Tech Stack

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| Backend | PHP 8.x (Procedural — no frameworks) |
| Database | MySQL 8.x |
| Server | Apache (via XAMPP) |
| Auth | PHP Sessions + MD5 hashing |
| Styling | Custom CSS (no Bootstrap / Tailwind) |

---

## 📚 Concepts Demonstrated

This project demonstrates the following academic concepts:

- ✅ **CRUD Operations** — Create, Read, Update, Delete via SQL
- ✅ **PHP Sessions** — Secure admin authentication
- ✅ **MySQL JOINs** — Appointments display patient + doctor names
- ✅ **Foreign Keys** — Referential integrity across tables
- ✅ **SQL Injection Prevention** — `mysqli_real_escape_string()`
- ✅ **Responsive Design** — CSS Grid, Flexbox, media queries
- ✅ **Form Validation** — Server-side PHP + client-side HTML5
- ✅ **Modular Code** — Reusable includes (header, footer, db)

---

## 🎓 Academic Info

- **Project Type:** BCA Semester-5 College Project
- **Subject:** Web Technology / Database Management
- **Language:** PHP (Procedural), SQL, HTML, CSS, JavaScript
- **Server:** XAMPP (Apache + MySQL)

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

---

<div align="center">

Made with ❤️ for BCA Semester-5 | LifeCare Hospital Management System

⭐ **If this project helped you, please give it a star!** ⭐

</div>
