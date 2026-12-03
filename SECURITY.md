# Security Policy

If you find a vulnerability (authentication bypass, SQL injection, XSS, file upload issue, data leak…),
**please do not open a public issue**. Contact the maintainer privately through
[github.com/Syed-Muhammad-Tayyab](https://github.com/Syed-Muhammad-Tayyab) with steps to reproduce.

## Built-in protections
| Area | Protection |
| --- | --- |
| Passwords | bcrypt (`password_hash`), old plain-text rows upgraded automatically on login |
| Sessions | HttpOnly + SameSite cookies, ID regenerated on login, 8-attempt lock-out |
| Requests | CSRF token on every state-changing API call |
| SQL | PDO prepared statements everywhere |
| Uploads | MIME + extension allow-list, size limits, image validation, random names, PHP disabled in `/uploads` |
| Output | HTML escaping of all user content in the UI |
| Data | Student list, passwords, users and lecture files are never sent to guests |

## Before going live
- Change the default `admin / admin543` password immediately.
- Set real database credentials in `config/config.local.php` (or environment variables).
- Serve the site over **HTTPS** and keep `APP_DEBUG` off.
