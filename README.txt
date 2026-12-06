<div align="center">

# 🎙️ Havilah Patient Voice Queue System

### 🏥 Real-Time Patient Queue & Voice Announcement Platform

A database-driven web queuing system built for **Havilah Polymedic** in Sogod, Southern Leyte to manage daily queue slots, assign offices/departments, announce called queue numbers aloud via browser voice synthesis, track patient records, and safeguard data with SQL backups.

<br>

![PHP](https://img.shields.io/badge/PHP-PDO_&_Prepared-112335?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-havila__queue-193653?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Voice_&_AJAX-e67e22?style=for-the-badge&logo=javascript&logoColor=white)
![Security](https://img.shields.io/badge/Auth-CSRF_&_BCrypt-2ecc71?style=for-the-badge)
![XAMPP](https://img.shields.io/badge/Server-XAMPP_Local-4285F4?style=for-the-badge&logo=xampp&logoColor=white)

</div>

---

## 📖 Overview

Manual patient line management can cause confusion, missed turns, and unorganized daily logs. **Havilah Patient Voice Queue System** centralizes queue slot control, office assignments, spoken announcements, patient visit records, reporting, and database backup/recovery into a clean web interface.

| Role | Core Capabilities |
| :--- | :--- |
| 🛡️ **Super Admin / Staff** | Manage queue slots & active visits, register/update/move/finish patients, assign offices, trigger voice announcements, view records & reports, manage users, and run SQL backups/recovery. |
| 👤 **Authenticated User** | Sign in securely, monitor queue status & assigned offices, review visit records/reports, and update profile settings. |

---

## ✨ Key Features

### 🎙️ Queue & Voice Announcement Engine (`api.php` • `offices.php`)
* **Queue Slot & Visit Control:** Configures `queue_slots`, tracks `today` and `active` visits in `patient_visits`, and supports adding, updating, moving slots, and finishing active visits.
* **Multi-Office Assignment (`visit_offices`):** Assigns one or more active offices (`offices`) to a patient visit with office name snapshots and custom `announcement_script` text.
* **Browser Voice Announcements:** Uses JavaScript and browser speech synthesis (`Web Speech API`) to speak queue numbers, patient/visit details, and office assignments clearly.

### 👥 Patient, Records, Reporting & User Management
* **Patient & Visit Tracking (`patients.php` • `records.php` • `reports.php`):** Logs patient details (including `is_yakap` and `philhealth_number` fields), tracks active vs. completed visits, and compiles operational reports.
* **Account Security & Audit Trail (`config/auth.php` • `users.php` • `activity_log.php`):** Enforces CSRF tokens (`check_csrf()`), `password_verify()` / `password_hash()`, failed-login rate limiting (`login_block_until`), first-run setup protection, and `audit()` action logging.
* **Database Backup & Recovery (`backup_api.php` • `backup_recovery.php`):** Provides SQL backup creation and recovery workflows alongside `database/havila_queue.sql`.

---

## 🔄 System Workflow

```mermaid
flowchart LR
    A[Staff / User Login] --> B[Check Queue Slots & Active Visits]
    B --> C[Register Patient & Assign Offices]
    C --> D[Trigger Voice Announcement]
    D --> E[Move Slot / Update / Finish Visit]
    E --> F[Log Audit, Records & SQL Backups]
