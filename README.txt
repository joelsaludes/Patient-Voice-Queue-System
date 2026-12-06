<div align="center">



# 🎙️ Patient Voice Queue System



### Real-Time Clinic & Service Queue Management with Automated Voice Announcements



A database-driven patient queuing platform built with **PHP (PDO)**, **MySQL**, **JavaScript (Web Speech API)**, and **SweetAlert2** to organize patient flow, call queue numbers aloud, and track service status in real time.



<br>



![PHP](https://img.shields.io/badge/PHP-8%2B_PDO-112335?style=for-the-badge&logo=php&logoColor=white)

![MySQL](https://img.shields.io/badge/MySQL-MariaDB-193653?style=for-the-badge&logo=mysql&logoColor=white)

![JavaScript](https://img.shields.io/badge/JavaScript-Web_Speech_API-e67e22?style=for-the-badge&logo=javascript&logoColor=white)

![SweetAlert2](https://img.shields.io/badge/UI-SweetAlert2-4285F4?style=for-the-badge)

![Status](https://img.shields.io/badge/Status-Active-2ecc71?style=for-the-badge)



</div>



---



## 📖 Overview



The **Patient Voice Queue System** streamlines patient waiting lines by replacing manual number calling with an automated, real-time queue monitor and browser-based voice announcements. Staff can issue queue tickets, call or recall patients, and update service statuses while waiting patients view and hear live updates clearly.



---



## ✨ Key Features



* **🎟️ Sequential Queue Ticket Generation:** Generates unique queue numbers categorized by service, department, or consultation counter.

* **🔊 Automated Browser Voice Announcements:** Uses the built-in **Web Speech API** (`window.speechSynthesis`) to speak called queue numbers and counter/room assignments aloud with zero external audio hardware required.

* **📺 Real-Time Queue Monitor:** Displays the currently serving ticket, active counter/window, and waiting queue list dynamically.

* **⚡ Interactive Staff Controls:** Call next, recall, complete, or skip queue tickets with responsive **SweetAlert2** alerts and seamless updates.

* **🗄️ Secure Database Persistence:** Built on **PHP PDO** prepared statements with **MySQL / MariaDB** to reliably store daily queue transactions and service logs.



---



## 🔄 Queue Workflow



```mermaid

flowchart LR

    A[Generate Queue Ticket] --> B[Waiting Queue]

    B --> C[Staff Calls Next Number]

    C --> D[Display Updates & Voice Announces]

    D --> E{Service Outcome}

    E -->|Completed| F[Marked Served]

    E -->|No Show| G[Recall or Skip Ticket]

```



---



## 🛠️ Tech Stack



| Layer | Technology |

| :--- | :--- |

| **Backend** | PHP 8+ (PDO) |

| **Database** | MySQL / MariaDB |

| **Frontend** | HTML5, CSS3, JavaScript |

| **Voice Engine** | Browser Web Speech API (`speechSynthesis`) |

| **Alerts & Modals** | SweetAlert2 |

| **Local Server** | XAMPP (Apache & MySQL) |



---



## 🚀 Setup Instructions (Local XAMPP)



1. **Clone the Repository**

   ```bash

   git clone https://github.com/joelsaludes/Patient-Voice-Queue-System.git

   ```

2. **Move to XAMPP Root**

   Place the project folder inside `C:\xampp\htdocs\` and start **Apache** and **MySQL** in the XAMPP Control Panel.

3. **Import the Database**

   Open `http://localhost/phpmyadmin`, create the project database, and import the `.sql` schema file included in the repository.

4. **Configure Database Connection**

   Update your MySQL host, database name, username, and password inside your PDO database configuration file.

5. **Launch the Application**

   Open `http://localhost/Patient-Voice-Queue-System/` in **Google Chrome** or **Microsoft Edge** (recommended for reliable Web Speech API voice output).



---



<div align="center">



### 👨‍💻 Developed by **Joel P. Saludes Jr.**

**BS Information Technology • Southern Leyte State University (SLSU)**



![Made with PHP](https://img.shields.io/badge/Made%20with-PHP_%26_MySQL-112335?style=flat-square)

![Voice Queue](https://img.shields.io/badge/Feature-Web_Speech_API-e67e22?style=flat-square)

![Year](https://img.shields.io/badge/Year-2026-193653?style=flat-square)



</div>
