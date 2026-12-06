<div align="center">

# 🎙️ Patient Voice Queue System

### 🏥 Real-Time Patient Queue & Voice Announcement Platform

A database-driven web queuing application built with **PHP**, **MySQL**, **JavaScript**, and **HTML5/CSS3** to organize queue slots, assign offices to visit, announce called numbers aloud via browser voice synthesis, track patient and YAKAP counts, generate reports, and safeguard data with SQL backups[cite: 17, 18, 20].

<br>

![PHP](https://img.shields.io/badge/PHP-PDO_&_Prepared-112335?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-193653?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Voice_&_AJAX-e67e22?style=for-the-badge&logo=javascript&logoColor=white)
![Security](https://img.shields.io/badge/Auth-CSRF_&_BCrypt-2ecc71?style=for-the-badge)
![XAMPP](https://img.shields.io/badge/Server-XAMPP_&_Web-4285F4?style=for-the-badge&logo=xampp&logoColor=white)

</div>

---

## 📖 Overview

Manual patient queuing can slow down front-desk flow, cause missed turns, and leave daily logs scattered. **Patient Voice Queue System** brings live slot tracking, office routing, spoken announcements, patient records, reporting, and SQL backup/recovery into one organized interface[cite: 17, 18, 20].

| Portal / Role | Core Capabilities |
| :--- | :--- |
| 🛡️ **Super Admin / Staff** | Manage queue slots and active visits, register/update/move/finish patients, assign offices to visit, trigger voice announcements, view records and reports, manage staff users, and run backups/recovery[cite: 18, 20]. |
| 👤 **Authenticated User** | Sign in securely, monitor live queue status and assigned offices, review visit records and reports, and manage account profile details[cite: 18, 20]. |

---

## ✨ Key Features

### 📊 Live Dashboard & Queue Slots (`dashboard.php` • `api.php`)
* **Daily Counters:** Tracks `Patients today`, `YAKAP patients today`, and configurable `Number of queue slots` with direct links to today's transactions, YAKAP views, and slot adjustments[cite: 18, 20].
* **Interactive Slot Grid:** Displays available and occupied queue slots with quick search across active patients (`Search active patient`) and one-click slot registration[cite: 18, 20].
* **Visit Lifecycle Controls:** Supports adding visits, updating patient details, moving slots, assigning offices, and completing visits while freeing queue slots.

### 🔊 Voice Announcements & Offices (`offices.php` • `api.php`)
* **Offices to Visit:** Configures active offices and custom `announcement_script` messages mapped to `visit_offices` assignments[cite: 18, 20].
* **Browser Voice Output:** Uses browser speech synthesis and JavaScript controls to announce queue numbers and destination offices clearly[cite: 17, 18, 20].

### 📋 Records, Reports, Security & Backups
* **Patients & Reports (`patients.php` • `records.php` • `reports.php`):** Tracks patient queue entries, PhilHealth and YAKAP flags, completed visit history, and summary reports[cite: 18, 20].
* **Access Control & Activity Log (`config/auth.php` • `users.php` • `activity_log.php`):** Enforces CSRF protection, `password_hash()` / `password_verify()`, login rate limiting, staff user management, and audit logging[cite: 18, 20].
* **Backup & Recovery (`backup_api.php` • `backup_recovery.php`):** Supports SQL database backups and recovery workflows alongside `database/havila_queue.sql`[cite: 17, 18, 20].

---

## 🔄 System Workflow

```mermaid
flowchart LR
    A[User / Staff Login] --> B[View Dashboard & Queue Slots]
    B --> C[Register Patient in Available Slot]
    C --> D[Assign Offices to Visit]
    D --> E[Announce via Voice & Process Visit]
    E --> F[Complete Visit, Log Activity & Backup SQL]
