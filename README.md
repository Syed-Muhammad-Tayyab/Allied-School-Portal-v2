<!-- ═══════════════════════════ HEADER ═══════════════════════════ -->
<div align="center">

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:0a1628,50:1a3a6e,100:29ABE2&height=200&section=header&text=Allied%20School%20Portal&fontSize=52&fontColor=ffffff&fontAlignY=36&desc=Developed%20by%20Syed%20Muhammad%20Tayyab&descAlignY=58&descSize=18&animation=fadeIn" width="100%" alt="Allied School Portal — Developed by Syed Muhammad Tayyab"/>

<img src="docs/assets/banner.svg" width="100%" alt="Allied School Portal banner"/>

<a href="https://github.com/Syed-Muhammad-Tayyab">
  <img src="https://readme-typing-svg.demolab.com?font=Fira+Code&weight=600&size=21&pause=900&color=29ABE2&center=true&vCenter=true&width=760&lines=Full-stack+School+Management+Portal+%F0%9F%8F%AB;PHP+8+%2B+MySQL+REST+API+%2B+Vanilla+JS+PWA;Admissions+%E2%80%A2+Students+%E2%80%A2+Classes+%E2%80%A2+Fee+Challans;Secure%3A+bcrypt+%E2%80%A2+CSRF+%E2%80%A2+Safe+Uploads+%F0%9F%9B%A1%EF%B8%8F" alt="Typing SVG"/>
</a>

<br/>

<img src="https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
<img src="https://img.shields.io/badge/MySQL-8%20%7C%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>
<img src="https://img.shields.io/badge/JavaScript-ES2020-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black"/>
<img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white"/>
<img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white"/>
<br/>
<img src="https://img.shields.io/badge/PWA-Installable-5A0FC8?style=for-the-badge&logo=pwa&logoColor=white"/>
<img src="https://img.shields.io/badge/Docker-Compose-2496ED?style=for-the-badge&logo=docker&logoColor=white"/>
<img src="https://img.shields.io/badge/XAMPP-Ready-FB7A24?style=for-the-badge&logo=xampp&logoColor=white"/>
<img src="https://img.shields.io/badge/Highcharts-3D-8085e9?style=for-the-badge"/>
<img src="https://img.shields.io/badge/License-All%20Rights%20Reserved-c0392b?style=for-the-badge"/>

<br/><br/>

**[✨ Features](#-features)** &nbsp;•&nbsp;
**[🖼️ Gallery](#️-gallery)** &nbsp;•&nbsp;
**[🏗️ Architecture](#️-architecture)** &nbsp;•&nbsp;
**[🚀 Getting Started](#-getting-started)** &nbsp;•&nbsp;
**[🔌 API](#-rest-api-reference)** &nbsp;•&nbsp;
**[🛡️ Security](#️-security)** &nbsp;•&nbsp;
**[👨‍💻 Developer](#-developer)**

</div>

---

## 📖 About

**Allied School Portal** is a complete school-management web application for a Nursery-to-Matric school. Guests explore announcements, faculty, classes and transport; **parents apply for admission online**; **students** log in to see their subjects, lecture notes, past papers and **their own fee challans**; and **admins** run the whole school — content, classes, subjects, student accounts, co-admin permissions and **bank fee challans that are saved, tracked and marked paid** in MySQL.

It runs on plain **PHP + MySQL** (drop it into XAMPP) or as a **one-command Docker stack**, and installs on phones as a **Progressive Web App**.

> [!NOTE]
> **v2.0 — Full-stack upgrade.** Admissions inbox, contact inbox, database-backed challans with payment tracking, edit for every module, CSV import/export, bcrypt passwords, CSRF protection, safe uploads, Docker and CI. See the [Changelog](CHANGELOG.md).

<details>
<summary><b>📑 Table of Contents</b></summary>

- [About](#-about)
- [Features](#-features)
- [Gallery](#️-gallery)
- [Tech Stack](#️-tech-stack)
- [Architecture](#️-architecture)
- [Database Design](#️-database-design)
- [Roles & Permissions](#-roles--permissions)
- [Project Structure](#-project-structure)
- [Getting Started](#-getting-started)
- [Default Accounts](#-default-accounts)
- [How It Works](#-how-it-works)
- [REST API Reference](#-rest-api-reference)
- [Security](#️-security)
- [Colour Palette](#-colour-palette)
- [Deployment](#-deployment)
- [Roadmap](#️-roadmap)
- [FAQ](#-faq)
- [Contributing](#-contributing)
- [License](#-license)
- [Developer](#-developer)

</details>

---

## ✨ Features

<table>
<tr>
<td width="50%" valign="top">

### 🌐 Public & Guests
- 🏠 Animated landing page with **live stats & latest news** from the database
- 📢 Announcements, 📰 News, 👩‍🏫 Faculty, 🏫 Campus, 🚌 Bus routes, ⚽ Sports, 🎮 Clubs
- 🏛️ Classes → subjects → topics (files unlock after login)
- 📝 **Online admission form** with reference number (`APP-00001`)
- ✉️ **Contact form** straight into the admin inbox
- 🛡️ Honeypot + rate-limit spam protection

</td>
<td width="50%" valign="top">

### 🎒 Students
- 🔐 Login with **Student ID** (`ALLIED-2025-001`)
- 📚 My subjects, lecture notes & weekly outlines
- 📄 Download past papers and notes
- 💳 **My fee challans** — amount, due date, bank, **Paid / Unpaid**
- 🔑 Change own password

</td>
</tr>
<tr>
<td width="50%" valign="top">

### 🧑‍💼 Admins
- 📊 Dashboard with **3D Highcharts** analytics & fee-collected KPI
- ✏️ **Add · Edit · Delete** every content type with image/file uploads
- 🏛️ Classes, subjects, lecture notes, weekly outline manager
- 👥 Student manager — search, filters, sections, roll no., active/inactive, **reset password**
- 📥 **CSV import** & 📤 **CSV export** of students
- 📥 **Inbox** — admission applications (pending → reviewed → accepted → *enrol in one click*) and messages

</td>
<td width="50%" valign="top">

### 💳 Fee Challans
- 🖨️ A4 landscape slips — **Student · School · Bank** copies
- 🎯 Pick classes **and** sections (Boys / Girls / A / B…)
- 🔢 Unique numbers `CH-YYYYMM-000123` stored in MySQL
- ⏭️ *Skip students who already have this month's challan*
- ✅ History: filter, search, **mark paid / undo**, re-print, CSV export
- 🏦 School name, address & bank details saved in the DB

</td>
</tr>
<tr>
<td colspan="2" valign="top">

### ⚙️ Platform
👑 Head Admin + **Co-Admins with 13 granular permissions** · 🎨 Light / Dark themes · 📱 Responsive + **installable PWA** (network-first service worker) · 🐳 Docker Compose (PHP + MySQL + phpMyAdmin) · 🔄 **Automatic database upgrade** for older installs · ✅ GitHub Actions CI (lint + API smoke test) · 🩺 `/api/health.php`

</td>
</tr>
</table>

---

## 🖼️ Gallery

<div align="center">

| 🏠 Landing Page | 💳 Fee Challan (3 copies) |
|:---:|:---:|
| <img src="docs/screenshots/landing.png" width="440" alt="Landing page"/> | <img src="docs/screenshots/fee-challan.png" width="440" alt="Fee challan"/> |
| **🎒 Student Dashboard** | **📥 Admissions Inbox** |
| <img src="docs/screenshots/student-dashboard.png" width="440" alt="Student dashboard"/> | <img src="docs/screenshots/inbox.png" width="440" alt="Inbox"/> |
| **👥 Student Manager** | |
| <img src="docs/screenshots/students.png" width="440" alt="Student manager"/> | |

</div>

---

## 🛠️ Tech Stack

| Layer | Technology | Used for |
| :--- | :--- | :--- |
| 🎨 **Frontend** | HTML5, CSS3 (glassmorphism, CSS variables), Vanilla JavaScript (ES2020) | Pages, modals, managers, challan rendering |
| 📊 **Charts** | Highcharts + Highcharts 3D | Dashboard analytics |
| 🔣 **Icons & Fonts** | Font Awesome 6, Playfair Display, DM Sans | UI |
| ⚙️ **Backend** | PHP 8 (PDO) | 14 JSON REST endpoints, sessions, uploads |
| 🗄️ **Database** | MySQL 8 / MariaDB 10.4+ (InnoDB, utf8mb4) | 20 tables with foreign keys |
| 📱 **PWA** | Web App Manifest + Service Worker | Install to home screen, offline shell |
| 🐳 **DevOps** | Docker, Docker Compose, Apache, GitHub Actions | Local stack & CI |

---

## 🏗️ Architecture

```mermaid
flowchart LR
    subgraph Browser["🌐 Browser / PWA"]
        P["PHP pages<br/>index · dashboard · classes<br/>students · challan · inbox …"]
        JS["shared.js<br/>CSRF-aware fetch · render · managers"]
        SW["service-worker.js<br/>network-first"]
    end
    subgraph Server["⚙️ Apache + PHP 8"]
        H["includes/header.php<br/>session → window.currentUser"]
        API["/api/*.php<br/>JSON REST"]
        CFG["config/db.php<br/>PDO · auth · CSRF · uploads · auto-migrate"]
        UP[("📁 /uploads<br/>no PHP execution")]
    end
    DB[("🗄️ MySQL<br/>allied_portal")]

    P --> H
    P --> JS
    JS -- "fetch + X-CSRF-Token" --> API
    SW -.cache static.- P
    API --> CFG
    CFG --> DB
    CFG --> UP
```

```mermaid
sequenceDiagram
    autonumber
    actor A as Admin
    participant UI as challan.php
    participant API as api/challans.php
    participant DB as MySQL
    actor S as Student
    A->>UI: Select classes/sections, amount, bank
    UI->>API: POST ?action=generate (CSRF)
    API->>DB: SELECT active students per class/section
    API->>DB: INSERT challans → CH-202612-000001…
    API-->>UI: challan list
    UI-->>A: Print A4 slips (3 copies each)
    A->>API: POST ?action=status {paid}
    API->>DB: UPDATE status='paid', paid_at=NOW()
    S->>DB: (via get_data.php) my_challans
    DB-->>S: ✅ Paid
```

---

## 🗄️ Database Design

```mermaid
erDiagram
    CLASSES ||--o{ SUBJECTS : has
    CLASSES ||--o{ STUDENTS : enrols
    SUBJECTS ||--o{ SUBJECT_NOTES : "lecture notes"
    SUBJECTS ||--o{ SUBJECT_WEEKS : "weekly outline"
    STUDENTS ||--o{ CHALLANS : "is billed"
    USERS {
        int id PK
        string username UK
        string password "bcrypt"
        string role "head_admin | co_admin"
        text permissions
    }
    STUDENTS {
        string id_number PK "ALLIED-YYYY-NNN"
        string name
        int class_id FK
        string section
        string roll_no
        string status "active | inactive"
        string password "bcrypt"
    }
    CHALLANS {
        int id PK
        string challan_no UK
        string student_id
        string fee_month
        int amount
        int fine
        date due_date
        string status "paid | unpaid"
    }
    APPLICATIONS {
        int id PK
        string student_name
        string class_applied
        string phone
        string status
    }
    MESSAGES {
        int id PK
        string name
        text body
        bool is_read
    }
```

Plus content tables: `announcements`, `news`, `teachers`, `papers`, `notes`, `sports`, `buses`, `campus`, `gaming`, `admissions` and the key/value `settings` table (school info + schema version).

---

## 🔐 Roles & Permissions

| Capability | Guest | Student | Co-Admin | Head Admin |
| :--- | :---: | :---: | :---: | :---: |
| Browse public pages | ✅ | ✅ | ✅ | ✅ |
| Apply for admission / send message | ✅ | ✅ | ✅ | ✅ |
| Download notes, papers, course files | ❌ | ✅ | ✅ | ✅ |
| See own fee challans | ❌ | ✅ | — | — |
| Manage content (per module) | ❌ | ❌ | 🔑 permission | ✅ |
| Classes & subjects | ❌ | ❌ | 🔑 `department` | ✅ |
| Students (CRUD, import, reset) | ❌ | ❌ | 🔑 `student_management` | ✅ |
| Fee challans & payments | ❌ | ❌ | 🔑 `fee` | ✅ |
| Admission applications | ❌ | ❌ | 🔑 `admission` | ✅ |
| Messages inbox | ❌ | ❌ | ✅ | ✅ |
| Co-admins | ❌ | ❌ | ❌ | ✅ |

Co-admin permissions: `announcement` · `news` · `teacher` · `department` · `paper` · `note` · `sport` · `admission` · `campus` · `bus` · `gaming` · `student_management` · `fee`

---

## 📂 Project Structure

```text
📦 allied-portal
 ┣ 📂 api                     ← JSON REST endpoints
 ┃ ┣ 📜 auth.php              login · logout · me · verify
 ┃ ┣ 📜 get_data.php          role-aware data for every page
 ┃ ┣ 📜 save_item.php         create / update content + co-admins
 ┃ ┣ 📜 delete_item.php
 ┃ ┣ 📜 save_student.php      create · update · reset · CSV import
 ┃ ┣ 📜 delete_student.php
 ┃ ┣ 📜 classes_mgmt.php      add · update · delete classes
 ┃ ┣ 📜 subjects_mgmt.php     subjects · notes · weekly outline
 ┃ ┣ 📜 challans.php          generate · list · paid/unpaid · delete
 ┃ ┣ 📜 applications.php      public submit · admin review
 ┃ ┣ 📜 messages.php          contact form · inbox
 ┃ ┣ 📜 settings.php          school info
 ┃ ┣ 📜 change_password.php
 ┃ ┗ 📜 health.php
 ┣ 📂 config
 ┃ ┣ 📜 db.php                PDO · helpers · CSRF · uploads · auto-migration
 ┃ ┣ 📜 config.local.example.php
 ┃ ┗ 📜 .htaccess             deny web access
 ┣ 📂 includes
 ┃ ┣ 📜 header.php            sidebar · session → JS · CSRF token
 ┃ ┗ 📜 footer.php            login modal · admin modal · footer
 ┣ 📂 uploads                 runtime files (PHP disabled by .htaccess)
 ┣ 📂 docs                    banner + screenshots for this README
 ┣ 📂 .github                 CI workflow · issue & PR templates
 ┣ 📜 index.php               public landing page
 ┣ 📜 dashboard.php · announcements.php · news.php · teachers.php
 ┣ 📜 classes.php · papers.php · notes.php · sports.php · admissions.php
 ┣ 📜 campus.php · buses.php · gaming.php · students.php
 ┣ 📜 challan.php             fee challan generator + history
 ┣ 📜 inbox.php               applications + messages
 ┣ 📜 shared.js               front-end library
 ┣ 📜 style.css               themes & components
 ┣ 📜 service-worker.js · manifest.json · app-icon.svg
 ┣ 📜 database.sql            schema + seed data
 ┣ 🐳 Dockerfile · docker-compose.yml
 ┣ 📜 .htaccess · .gitattributes · .gitignore · .editorconfig
 ┗ 📜 README.md · CHANGELOG.md · SECURITY.md · CONTRIBUTING.md · LICENSE
```

---

## 🚀 Getting Started

### Option A — XAMPP / WAMP / Laragon (Windows)

1. **Copy** the `allied-portal` folder into your web root
   `C:\xampp\htdocs\` · `C:\wamp64\www\` · `C:\laragon\www\`
2. **Start** Apache and MySQL from the control panel.
3. **Create the database** — open <http://localhost/phpmyadmin> → **Import** → choose `database.sql` → **Go**.
4. *(Only if your MySQL has a password)* copy `config/config.local.example.php` → `config/config.local.php` and fill it in.
5. **Open** <http://localhost/allied-portal/> 🎉

> [!TIP]
> Already running the **first version** of this portal? Keep your database — the new code adds the missing tables/columns automatically and converts old plain-text passwords to bcrypt the next time each user logs in.

### Option B — Docker (one command)

```bash
docker compose up -d --build
```

| Service | URL |
| :--- | :--- |
| 🏫 Portal | <http://localhost:8080> |
| 🗄️ phpMyAdmin | <http://localhost:8081> (user `allied`) |

> Change the passwords in `docker-compose.yml` before using it anywhere public.

### Option C — PHP built-in server (quick test)

```bash
mysql -u root < database.sql
php -S localhost:8000
```

---

## 🔑 Default Accounts

| Role | Username / ID | Password |
| :--- | :--- | :--- |
| 👑 Head Admin | `admin` | `admin543` |
| 🎒 Student | `ALLIED-2025-001` | `student123` |
| 🎒 Student | `ALLIED-2025-002` | `student123` |

> [!WARNING]
> Change the admin password from **Dashboard → Change Password** right after the first login.

---

## 🧠 How It Works

<details>
<summary><b>🔐 Login & sessions</b></summary>

1. The login form posts JSON to `api/auth.php?action=login`.
2. PHP checks the bcrypt hash (or upgrades an old plain-text password), regenerates the session ID and creates a fresh **CSRF token**.
3. `includes/header.php` writes the current user and the token into `window.currentUser` / `window.csrfToken`.
4. `shared.js` wraps `fetch()` so every call to `api/…` automatically carries `X-CSRF-Token`.
5. Eight wrong passwords lock the login for five minutes.

</details>

<details>
<summary><b>📦 Page rendering</b></summary>

Each page is a thin PHP shell (`header` + empty container + `footer`). On load it calls `initPage(page, renderFn)`, which fetches `api/get_data.php` once and renders from `window.alliedData`. The API only includes what the current role may see — guests never receive the student list, users, or file links.

</details>

<details>
<summary><b>🖼️ File uploads</b></summary>

Files are read in the browser as Base64 data-URLs, sent with the JSON, and decoded by `saveBase64File()` — which only accepts images, PDF, Office, TXT and ZIP, checks size (2 MB images / 8 MB files), validates images, stores them with a random name in `/uploads`, and deletes the old file when you replace or remove an item. `/uploads/.htaccess` disables PHP so nothing uploaded can ever run.

</details>

<details>
<summary><b>💳 Fee challans</b></summary>

The admin ticks classes/sections → the server picks every **active** student in them → one row per student is inserted into `challans` with a unique `CH-YYYYMM-000123` number → the page renders three copies per student for printing. History lets the accountant search, filter by month/status, **mark paid**, re-print and export. Students instantly see the status on their dashboard.

</details>

<details>
<summary><b>📝 Admissions workflow</b></summary>

Parents fill **Apply Now** on the Admissions page → `applications` row with status `pending` → admin reviews in **Inbox** → sets *reviewed / accepted / rejected* → for accepted applicants **Create student account** opens the student form pre-filled with the child's details.

</details>

<details>
<summary><b>🔄 Automatic database upgrade</b></summary>

`ensureSchema()` in `config/db.php` runs on the first request after an update: it adds `section`, `roll_no`, `status` to `students` and creates `settings`, `applications`, `messages` and `challans` if they are missing, then stores `schema_version` so it never runs again.

</details>

---

## 🔌 REST API Reference

All endpoints return `{ "success": true|false, ... }`. **POST** endpoints that change data require the `X-CSRF-Token` header (added automatically by `shared.js`).

| Endpoint | Method | Who | Purpose |
| :--- | :---: | :--- | :--- |
| `api/auth.php?action=login` | POST | anyone | `{loginType:"admin"\|"student", username/studentId, password}` |
| `api/auth.php?action=logout` | GET | anyone | End session |
| `api/auth.php?action=me` | GET | anyone | Current user + CSRF token |
| `api/auth.php?action=verify` | POST | head admin | Re-confirm password |
| `api/get_data.php` | GET | anyone | All page data (filtered by role) |
| `api/save_item.php` | POST | admin 🔑 | `{type, item}` — `item.id` = update |
| `api/delete_item.php` | POST | admin 🔑 | `{type, id}` |
| `api/save_student.php` | POST | 🔑 `student_management` | create · `?action=update` · `reset` · `import` |
| `api/delete_student.php` | POST | 🔑 `student_management` | `{idNumber}` |
| `api/classes_mgmt.php` | POST | 🔑 `department` | `add` · `update` · `delete` |
| `api/subjects_mgmt.php` | POST | 🔑 `department` | subjects · notes · weeks |
| `api/challans.php` | GET/POST | 🔑 `fee` | `generate` · `list` · `status` · `delete` |
| `api/applications.php` | POST/GET | public / 🔑 `admission` | `submit` · `list` · `status` · `delete` |
| `api/messages.php` | POST/GET | public / admin | `send` · `list` · `read` · `delete` |
| `api/settings.php?action=school_info` | POST | admin | School name, address, bank |
| `api/change_password.php` | POST | logged-in | Change own password |
| `api/health.php` | GET | anyone | DB health check |

<details>
<summary><b>Example — generate challans</b></summary>

```http
POST /api/challans.php?action=generate
Content-Type: application/json
X-CSRF-Token: <token>

{
  "amount": 4500, "fine": 200, "month": "December 2026", "dueDate": "2026-12-18",
  "bank": "HBL", "account": "0123-4567890", "owner": "Allied School Education Trust",
  "skipExisting": true,
  "selections": [ { "classId": 5, "section": "All" }, { "classId": 8, "section": "Girls" } ]
}
```

</details>

---

## 🛡️ Security

| | Protection |
| :---: | :--- |
| 🔒 | **bcrypt** password hashing with transparent upgrade of legacy rows |
| 🍪 | HttpOnly + SameSite session cookie, session ID regenerated on login |
| 🧾 | **CSRF token** on every state-changing request |
| 🚫 | Login lock-out after 8 failed attempts |
| 💉 | PDO prepared statements — no SQL built from input |
| 🧼 | All user content HTML-escaped in the UI |
| 📁 | Upload allow-list, size limits, image validation, random names, **no PHP in `/uploads`** |
| 🙈 | Guests never receive students, users, passwords or file links |
| 🧱 | `.htaccess` blocks `config/`, `database.sql`, dotfiles; security headers |

Full policy: [SECURITY.md](SECURITY.md)

---

## 🎨 Colour Palette

| Swatch | Name | Hex | Used for |
| :---: | :--- | :--- | :--- |
| ![#0a1628](https://placehold.co/24x24/0a1628/0a1628.png) | Midnight Navy | `#0a1628` | Landing background, challan header |
| ![#1a3a6e](https://placehold.co/24x24/1a3a6e/1a3a6e.png) | School Blue | `#1a3a6e` | Brand, app icon |
| ![#29ABE2](https://placehold.co/24x24/29ABE2/29ABE2.png) | Sky | `#29ABE2` | Primary buttons, amounts |
| ![#C9A84C](https://placehold.co/24x24/C9A84C/C9A84C.png) | Allied Gold | `#C9A84C` | Accents, stats, borders |
| ![#2ed573](https://placehold.co/24x24/2ed573/2ed573.png) | Success | `#2ed573` | Paid / Active |
| ![#ff4757](https://placehold.co/24x24/ff4757/ff4757.png) | Alert | `#ff4757` | Unpaid / Delete |

---

## 🌍 Deployment

| Host type | Steps |
| :--- | :--- |
| **Shared hosting (cPanel)** | Upload files → create MySQL DB & user → import `database.sql` → create `config/config.local.php` → enable SSL |
| **VPS / Cloud** | `docker compose up -d --build` behind Nginx/Caddy with HTTPS |
| **Local network (school PC)** | XAMPP on one PC, open `http://<pc-ip>/allied-portal/` from other devices |

Requirements: PHP **8.0+** with `pdo_mysql`, MySQL **5.7+/8** or MariaDB **10.4+**, Apache with `.htaccess` (`AllowOverride All`).

---

## 🗺️ Roadmap

- [x] PHP + MySQL backend with REST API
- [x] Roles: Head Admin, Co-Admins (granular), Students
- [x] Online admissions & contact inbox
- [x] Database-backed fee challans with payment tracking
- [x] CSV import / export
- [x] bcrypt, CSRF, safe uploads, Docker, CI
- [ ] Attendance register & monthly report
- [ ] Exam results & printable report cards
- [ ] SMS / WhatsApp fee reminders
- [ ] Online payment (JazzCash / Easypaisa) on challans
- [ ] Teacher accounts with class-level access

---

## ❓ FAQ

<details>
<summary><b>I see “Database connection failed”.</b></summary>

MySQL is not running, the `allied_portal` database was not imported, or the credentials are wrong. Start MySQL, import `database.sql`, and set your user/password in `config/config.local.php`.
</details>

<details>
<summary><b>“Your session expired. Please refresh the page.”</b></summary>

The CSRF token belongs to an old session (e.g. you logged in from another tab). Refresh the page and try again.
</details>

<details>
<summary><b>Uploads fail.</b></summary>

Images must be under 2 MB and documents under 8 MB. Make sure the `uploads/` folder is writable and that `post_max_size` in `php.ini` is at least 16M.
</details>

<details>
<summary><b>Charts don't appear.</b></summary>

Highcharts loads from a CDN — check your internet connection. The rest of the dashboard works offline.
</details>

<details>
<summary><b>How do I import students from Excel?</b></summary>

In Excel choose **Save As → CSV (UTF-8)** with the columns `name, class, section, roll, father, phone, address`, then **Students → Import CSV**.
</details>

---

## 🤝 Contributing

This is a proprietary project. Bug reports and suggestions are welcome through **Issues**; code contributions are by invitation only — see [CONTRIBUTING.md](CONTRIBUTING.md) and the [Code of Conduct](CODE_OF_CONDUCT.md).

---

## 📜 License

**© 2025–2026 Syed Muhammad Tayyab — All Rights Reserved.**

This source code is published for viewing as part of my portfolio. Copying, modifying, redistributing, deploying or using it commercially **requires my written permission**. See [LICENSE](LICENSE).

---

## 👨‍💻 Developer

<div align="center">

<img src="https://img.shields.io/badge/Developed%20by-Syed%20Muhammad%20Tayyab-0a1628?style=for-the-badge&labelColor=C9A84C"/>

**Syed Muhammad Tayyab**
BS Computer Science (Information Security) · Full-Stack Web Developer · Islamabad, Pakistan 🇵🇰

<a href="https://github.com/Syed-Muhammad-Tayyab"><img src="https://img.shields.io/badge/GitHub-Syed--Muhammad--Tayyab-181717?style=for-the-badge&logo=github&logoColor=white"/></a>

⭐ *If you like this project, give it a star!*

</div>

<!-- ═══════════════════════════ FOOTER ═══════════════════════════ -->
<img src="https://capsule-render.vercel.app/api?type=waving&color=0:29ABE2,50:1a3a6e,100:0a1628&height=120&section=footer&text=Developed%20by%20Syed%20Muhammad%20Tayyab&fontSize=20&fontColor=ffffff&fontAlignY=72" width="100%" alt="Footer"/>
