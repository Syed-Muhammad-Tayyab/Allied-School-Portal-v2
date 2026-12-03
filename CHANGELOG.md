# Changelog

## v2.0.0 — Full-stack upgrade
**New**
- Online admission applications (public form → Inbox → accept → create student account)
- Contact form on the home page with an admin Inbox (read / delete)
- Fee challans saved in MySQL: unique numbers, history, mark paid/unpaid, re-print, CSV export, "skip already issued"
- Students see their own challans and payment status on their dashboard
- Edit (not only add/delete) for announcements, news, teachers, papers, notes, sports, buses, campus, gaming, classes and subjects
- Student manager: search, filters, edit, section/roll/status, reset password, CSV import & export
- School info (name, address, bank) stored in the database
- Change-password for every admin and student
- Landing page: About, Academics, latest news (live from DB), Contact sections; Browse-as-Guest
- Docker Compose stack (PHP + MySQL + phpMyAdmin), health-check endpoint, GitHub Actions CI
- Working PWA: manifest + network-first service worker + install button

**Fixed**
- Deleting an announcement, news item or teacher crashed (SQL selected a non-existent `file` column)
- `openStudentsMgr()` / `openAdminsMgr()` were undefined — dashboard cards did nothing
- Student passwords were sent to every visitor by `api/get_data.php`
- Admin password was checked in the browser (and hard-coded) before opening Co-Admins
- Login forms were pre-filled with the admin password; the landing page stored default passwords in localStorage
- Uploads could save any extension (e.g. `.php`) — now strictly allow-listed
- Challan student counter always showed 0 and "Save School Info" was lost on reload
- Students could not see Past Papers / Notes in the sidebar
- Service worker served cached (stale) API data and was never registered
- Emoji broke when importing the SQL from the command line (`SET NAMES utf8mb4`)

**Security**
- bcrypt passwords with automatic upgrade, CSRF tokens, hardened sessions, login lock-out, output escaping, `.htaccess` rules
