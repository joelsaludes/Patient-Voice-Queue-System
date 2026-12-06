<div align="center">



# 🏥🎙️ Patient Voice Queue System



### Smart Clinic & Hospital Queue Management with Automated Voice Announcements



A real-time, database-driven patient queuing platform built with **PHP (PDO)**, **MySQL**, **JavaScript (Web Speech API)**, and **SweetAlert2** to organize clinic patient flow, announce called queue numbers aloud, and streamline counter operations.



<br>



![PHP](https://img.shields.io/badge/PHP-8%2B_PDO-0f766e?style=for-the-badge&logo=php&logoColor=white)

![MySQL](https://img.shields.io/badge/MySQL-MariaDB-0284c7?style=for-the-badge&logo=mysql&logoColor=white)

![Web Speech API](https://img.shields.io/badge/Voice-Web_Speech_API-f97316?style=for-the-badge&logo=googlechrome&logoColor=white)

![JavaScript](https://img.shields.io/badge/JavaScript-AJAX-eab308?style=for-the-badge&logo=javascript&logoColor=black)



![SweetAlert2](https://img.shields.io/badge/Alerts-SweetAlert2-6366f1?style=for-the-badge)

![XAMPP](https://img.shields.io/badge/Server-XAMPP-fb7a24?style=for-the-badge&logo=xampp&logoColor=white)

![Status](https://img.shields.io/badge/Status-Active_2026-10b981?style=for-the-badge)



</div>



---



## 📖 About the System



Crowded waiting areas and manual shouting of patient names often cause confusion, missed turns, and clinic bottlenecks. The **Patient Voice Queue System** transforms clinic and service counter operations into an organized, accessible digital experience.



The platform connects **Reception / Kiosk Ticket Issuance**, **Service Counter Staff Controls**, and a **Live Waiting Room Voice Monitor** into one unified database-driven system—automatically speaking called queue numbers and assigned rooms/windows clearly using the browser's built-in **Web Speech API**.



---



## 🎯 Core Objectives



- 🎟️ **Eliminate Manual Line Confusion** with sequential, categorized queue ticket numbering

- 🔊 **Automate Audio Calling** via browser-native text-to-speech (`window.speechSynthesis`)—no extra PA hardware required

- 📺 **Provide Real-Time Visibility** on waiting room screens for currently serving and upcoming numbers

- ⚡ **Accelerate Counter Workflow** with one-click *Call Next*, *Recall*, *Complete*, and *Skip* actions

- 🗄️ **Maintain Reliable Queue Records** using secure **PHP PDO** prepared statements and **MySQL**



---



## 👥 System Portals & Roles



| Portal / Role | Primary Responsibilities |

| :--- | :--- |

| 🧾 **Reception / Ticket Kiosk** | Generates sequential patient queue tickets by service type or department and assigns waiting numbers. |

| 🩺 **Counter / Clinic Staff** | Calls the next waiting patient, triggers voice recalls, marks consultations completed, or skips no-shows. |

| 📺 **Live Waiting Room Monitor** | Displays currently serving numbers, counter/room assignments, and announces calls aloud automatically. |

| 🛡️ **System Administrator** | Manages counters/services, user accounts, voice announcement settings, and daily queue logs. |



---



## ✨ Key Features



### 🔊 Automated Voice Announcement Engine

- Uses the HTML5 **Web Speech API (`speechSynthesis`)** to announce ticket numbers and destinations (e.g., *"Now serving patient number A-012, please proceed to Counter 2"*).

- Supports **Voice Recall** when a patient does not immediately respond, re-triggering both visual highlight and audio speech without losing queue order.



### 📺 Live Waiting Area Display Board



```text

┌───────────────────────────────────────────────────────────┐

│  🏥 CLINIC QUEUE MONITOR                     🕒 LIVE      │

├─────────────────────────────┬─────────────────────────────┤

│       NOW SERVING           │       WAITING QUEUE         │

│                             │                             │

│      🔊  A - 012            │     • A - 013  (Waiting)    │

│      ➡️  Counter 2          │     • A - 014  (Waiting)    │

│                             │     • B - 005  (Waiting)    │

└─────────────────────────────┴─────────────────────────────┘

```



### ⚡ Interactive Staff Queue Controls

- **Call Next:** Automatically pulls the next `Waiting` patient in line and switches status to `Serving`.

- **Recall Patient:** Re-announces the active ticket number on the monitor and voice engine.

- **Complete Service:** Marks the visit as `Completed` and logs service timestamps.

- **Skip / No-Show:** Flags unresponsive tickets as `Skipped` so counter flow never stalls.

- **SweetAlert2 Feedback:** Clean, non-intrusive confirmation modals and status notifications for every action.



### 🔐 Security & Data Integrity

- **PHP PDO Prepared Statements** to prevent SQL injection across all queue queries.

- **Session-Based Staff Authentication** separating public monitor views from protected staff/admin controls.

- **Structured Queue Logging** preserving daily ticket statuses (`Waiting`, `Serving`, `Completed`, `Skipped`).



---



## 🔄 Complete Queue & Voice Lifecycle



```mermaid

flowchart TD

    A[Patient Arrives at Clinic] --> B[Generate Queue Ticket]

    B --> C[Status: Waiting]

    C --> D[Staff Clicks Call Next]

    D --> E[Status: Serving]

    E --> F[Live Monitor Updates]

    F --> G[Web Speech API Announces Number & Counter]

    G --> H{Patient Responds?}

    H -->|No| I[Staff Clicks Recall or Skip]

    I -->|Recall| G

    I -->|Skip| J[Status: Skipped]

    H -->|Yes| K[Consultation / Service Conducted]

    K --> L[Staff Clicks Complete]

    L --> M[Status: Completed & Logged]

```



---



## 🗄️ Database Architecture



Powered by **MySQL / MariaDB** with relational tables accessed via **PHP PDO**:



| Table / Module | Purpose |

| :--- | :--- |

| `users` | Stores staff and administrator login credentials and roles |

| `queues` / `tickets` | Tracks ticket numbers, patient details, timestamps, and live statuses |

| `counters` / `services` | Defines clinic windows, consultation rooms, or service categories |

| `queue_logs` | Records call history, recalls, and completed service metrics |



---



## 🛠️ Tech Stack



<div align="center">



| Technology | Role in System |

| :--- | :--- |

| 🐘 **PHP 8+ (PDO)** | Server-side queue logic, ticket generation, and secure database operations |

| 🐬 **MySQL / MariaDB** | Persistent storage for tickets, counters, users, and queue logs |

| 🎙️ **Web Speech API** | Browser-native text-to-speech voice announcements (`speechSynthesis`) |

| ⚡ **JavaScript & AJAX** | Real-time monitor polling and dynamic counter button actions |

| 🎨 **HTML5 & CSS3** | High-contrast, readable waiting room board and staff dashboard UI |

| 🔔 **SweetAlert2** | Interactive staff confirmations, alerts, and status prompts |

| 🖥️ **XAMPP** | Local Apache & MySQL runtime environment |



</div>



---



## 🚀 Getting Started (Local XAMPP Setup)



1. **Clone the Repository**

   ```bash

   git clone https://github.com/joelsaludes/Patient-Voice-Queue-System.git

   ```

2. **Place in XAMPP Server Root**

   Move the project folder into:

   ```text

   C:\xampp\htdocs\Patient-Voice-Queue-System\

   ```

3. **Start Local Services**

   Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.

4. **Import the Database**

   - Open `http://localhost/phpmyadmin` in your browser.

   - Create the project database and import the `.sql` file from the repository.

5. **Configure PDO Connection**

   Update your database host, database name, username, and password in your database connection file (`config` / `db` PHP file).

6. **Launch & Enable Audio**

   Open `http://localhost/Patient-Voice-Queue-System/` in **Google Chrome** or **Microsoft Edge** (click anywhere on the monitor page once so the browser allows automated Web Speech API audio playback).



---



<div align="center">



### 👨‍💻 Developed by **Joel P. Saludes Jr.**

**BS Information Technology • Southern Leyte State University (SLSU)**



<br>



![Made with PHP](https://img.shields.io/badge/Made%20with-PHP_PDO_%26_MySQL-0f766e?style=flat-square)

![Feature](https://img.shields.io/badge/Voice-Web_Speech_API-f97316?style=flat-square)

![Year](https://img.shields.io/badge/Year-2026-0284c7?style=flat-square)



### 🏥🎙️ Patient Voice Queue System

**Organizing Queues • Automating Voice Calls • Improving Patient Experience**



</div>
