# 💬 DevQuery — Developer Q&A Knowledge Engine & Forum

> A community-driven question-and-answer platform modeled after modern developer hubs, featuring real-time voting, author-verified answer acceptance, relational multi-tagging, and member reputation tracking.

![PHP](https://img.shields.io/badge/Language-PHP_8.x-F48024?style=for-the-badge&logo=php&logoColor=white)
![Database](https://img.shields.io/badge/Database-MySQL_InnoDB-00758F?style=for-the-badge&logo=mysql&logoColor=white)
![Frontend](https://img.shields.io/badge/Frontend-Bootstrap_5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Gamification](https://img.shields.io/badge/Engine-Reputation_%26_Votes-10B981?style=for-the-badge)
![License](https://img.shields.io/badge/License-MIT-slate?style=for-the-badge)

---

### 🖥️ Platform Feed & Discussion Showcase

<p align="center">
  <img src="assets/qa-forum.png" alt="DevQuery Forum Showcase" width="100%" style="border-radius: 12px; border: 1px solid #F48024; box-shadow: 0 10px 30px rgba(244, 128, 36, 0.2);" />
</p>

---

## ⚡ Relational Taxonomy & Voting Lifecycle

```text
       [ User Submits Question with Tags ]
                        │
                        ▼
       ┌─────────────────────────────────┐
       │     START MYSQL TRANSACTION     │
       ├─────────────────────────────────┤
       │ 1. Insert Record into `questions│
       │ 2. Parse Comma-Separated Tags   │
       │ 3. Match or Create in `tags`    │
       │ 4. Link IDs in `question_tags`  │
       │ 5. Commit Ledger                │
       └────────────────┬────────────────┘
                        ▼
   ┌─────────────────────────────────────────┐
   │ Real-Time AJAX Voting Engine:           │
   │ Vote (+1 / -1) ──► SUM(vote_value)      │
   │ Author Marks Best ──► accepted_answer_id│
   └─────────────────────────────────────────┘
```

---

## 🔥 Core Capabilities

### 1. 🗳️ Asynchronous Voting & Answer Pinning

- **Dynamic AJAX Scoreboard:** Upvote and downvote questions and answers with instantaneous score updates without full page reloads.
- **Author Solution Pinning:** Question authors can mark a single definitive answer as **Accepted**, which is highlighted and dynamically pinned to the top of the discussion thread.

### 2. 🏷️ Multi-Tagging Taxonomy & Discovery

- **Comma-Separated Tag Parser:** Automatically analyzes string inputs, generates missing tag records, and constructs relational associations via junction tables.
- **Tag Directory:** Dedicated directory cataloging all active tags with usage counters (`question_count`).
- **Instant Keyword Search:** Real-time search engine filtering through titles and post contents.

### 3. 👤 Reputation & Member Profiles

- **Gamified Reputation Score:** Tracks user standing based on community contributions.
- **Activity Ledger:** Tabbed profile views displaying questions authored and answers contributed.
- **Dual-Language Localization:** Seamless toggle between **English (EN)** and **Khmer (KM)** across UI modules.

---

## 🛠️ Technology Specifications

| Domain                 | Technology                                                       |
| :--------------------- | :--------------------------------------------------------------- |
| **Backend Engine**     | Native PHP 8.x (Prepared Statements, Transaction Control)        |
| **Database**           | MySQL / MariaDB (InnoDB, `utf8mb4_unicode_ci` for Khmer text)    |
| **Frontend Framework** | HTML5, CSS3, JavaScript (Fetch API / AJAX Voting), Bootstrap 5.3 |
| **Local Environment**  | Apache Web Server (XAMPP)                                        |

---

## 📂 Directory Layout

```text
qa-forum/
├── actions/                # Asynchronous handlers
│   ├── accept_answer.php   # Marks definitive answer
│   └── vote.php            # Processes Upvotes & Downvotes
├── assets/
│   ├── css/style.css       # Forum styling
│   └── qa-forum.png      # Application showcase preview
├── config/
│   └── db.php              # Database connector
├── includes/
│   ├── header.php          # Navbar & search bar
│   └── footer.php          # Footer template
├── lang/
│   ├── en.php              # English UI strings
│   └── km.php              # Khmer UI strings
├── ask.php                 # Tag-driven question creation
├── index.php               # Central discussion feed
├── login.php               # Member authentication
├── profile.php             # Member standing & contributions
├── question.php            # Discussion thread & answer portal
├── search.php              # Keyword query processor
├── tags.php                # Tag directory & taxonomy filter
├── qa_forum_db.sql         # Database schema & 50+ pre-seeded discussions
└── README.md               # Documentation
```

---

## 🚀 Getting Started

### 1. Installation

```bash
git clone https://github.com/reabphirom002/devquery-qa-forum.git qa-forum
```

_(Place inside your web server root, e.g. `htdocs/ResearchProject/qa-forum`)_

### 2. Database Provisioning

- Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
- Create database **`qa_forum_db`** with collation **`utf8mb4_unicode_ci`**.
- Import the **`qa_forum_db.sql`** file provided in the repository root.

### 3. Launch Application

- **Forum Feed:** `http://localhost/ResearchProject/qa-forum/`
- **Demo Account:** `admin.prmg@gmail.com` / `adminprmg2050`

---

## 📜 License![alt text]

Distributed under the **MIT License**.

---

<div align="center">

**Developed by Reab Phirom**  
[![GitHub](https://img.shields.io/badge/GitHub-reabphirom002-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/reabphirom002)

</div>
