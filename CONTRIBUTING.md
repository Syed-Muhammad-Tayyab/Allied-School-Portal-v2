# Contributing to Allied School Portal

Thanks for your interest! This is a **proprietary project** (see [LICENSE](LICENSE)) developed by **Syed Muhammad Tayyab**.

- 🐞 **Bug reports and ideas are welcome** — open an issue using the templates.
- 🔒 **Pull requests are accepted by invitation only.** Please open an issue first and wait for approval before writing code.
- 🛡️ **Security problems** — do not open a public issue; follow [SECURITY.md](SECURITY.md).

## Coding guidelines (for invited contributors)
1. PHP 8.0+, PDO prepared statements only — never build SQL from user input.
2. Every state-changing API call must use `requireCsrf()` and the right `requireAdmin('<permission>')`.
3. Escape anything shown in HTML with `esc()` in JavaScript.
4. New tables/columns go in **both** `database.sql` and `ensureSchema()` in `config/db.php`.
5. Keep LF line endings (enforced by `.gitattributes`).
