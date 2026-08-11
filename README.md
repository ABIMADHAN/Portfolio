# Portfolio - Plain PHP

A database-driven portfolio site written in plain PHP. No framework, no MVC,
no build step. Every PHP file sits in the project root; `uploads/` is the only
sub-folder and it holds nothing but user-uploaded media.

---

## Admin panel

| What | URL (XAMPP default) |
| --- | --- |
| Public site | <http://localhost/Portfolio/> |
| **Admin panel** | **<http://localhost/Portfolio/admin.php>** |
| Login form | <http://localhost/Portfolio/login.php> |

`admin.php` is the entry point: it sends you to the login form when signed out
and to the dashboard when signed in.

**First-run credentials**

```
username: admin
password: admin123
```

Change them immediately from **Account** in the sidebar. The Account page shows
a red warning for as long as the default password is still in use.

---

## Requirements

- PHP 8.0+ with `pdo_mysql` and `gd` (or at least `getimagesize`)
- MySQL 5.7+ / MariaDB 10.3+
- Apache with `mod_rewrite` optional, `mod_headers` recommended

---

## Setup

1. Copy the project into your web root (`C:\xampp\htdocs\Portfolio`).
2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Open <http://localhost/Portfolio/>.

That is the whole install. On the first request the app creates the
`portfolio_db` database, every table, and the starter content, then seeds the
admin account. There is no `.sql` file to import.

Database credentials live at the top of `config.php` and default to the XAMPP
values (`root`, empty password). Every one of them can be overridden with an
environment variable, which is what makes the same code deployable to AWS
untouched:

| Env var | Default | Purpose |
| --- | --- | --- |
| `DB_HOST` | `127.0.0.1` | MySQL host (RDS endpoint in AWS) |
| `DB_PORT` | `3306` | MySQL port |
| `DB_NAME` | `portfolio_db` | Database name |
| `DB_USER` | `root` | Database user |
| `DB_PASS` | *(empty)* | Database password |
| `ADMIN_USER` | `admin` | Seeded admin username |
| `ADMIN_PASS` | `admin123` | Seeded admin password |
| `APP_DEBUG` | `0` | `1` prints errors to the browser |
| `APP_AUTO_MIGRATE` | `1` | `0` disables schema creation once live |
| `APP_TZ` | `Asia/Kolkata` | Timezone |

---

## File layout

```
Portfolio/
├── index.php               Home: hero, skills, featured projects, cloud, resume
├── about.php               Summary, objective, timeline, achievements
├── projects.php            Filterable project case studies
├── skills.php              Full skill matrix, grouped by category
├── experience.php          Experience timeline
├── education.php           Degrees and academic background
├── certifications.php      Credentials
├── contact.php             Contact details + server-validated message form
│
├── admin.php               Admin entry point (redirects to login/dashboard)
├── login.php               Sign-in form
├── logout.php              Ends the session
├── dashboard.php           Counts, quick actions, recent messages
│
├── projects_admin.php      List + add/edit/delete for projects
├── add_project.php
├── edit_project.php
├── delete_project.php
│
├── skills_admin.php        List + add/edit/delete for skills
├── add_skill.php
├── edit_skill.php
├── delete_skill.php
│
├── experience_admin.php    List + add/edit/delete for experience
├── add_experience.php
├── edit_experience.php
├── delete_experience.php
│
├── education_admin.php     List + add/edit/delete for education
├── add_education.php
├── edit_education.php
├── delete_education.php
│
├── certifications_admin.php  List + add/edit/delete for certifications
├── add_certification.php
├── edit_certification.php
├── delete_certification.php
│
├── messages.php            Contact inbox: read, mark, delete
├── settings.php            Every text block on the public site
├── profile.php             Admin name, username, password
│
├── config.php              Configuration and bootstrap
├── database.php            PDO connection, schema installer, seed data
├── functions.php           Escaping, input reading, settings, uploads
├── auth.php                Sessions, login, CSRF
│
├── header.php              Public page chrome (include)
├── footer.php              Public page chrome (include)
├── admin_header.php        Admin chrome (include)
├── admin_footer.php        Admin chrome (include)
├── project_form.php        Shared add/edit form (include)
├── skill_form.php          Shared add/edit form (include)
├── experience_form.php     Shared add/edit form (include)
├── education_form.php      Shared add/edit form (include)
├── certification_form.php  Shared add/edit form (include)
│
├── style.css               Public site styles
├── script.js               Public site interactions
├── admin.css               Admin panel styles
├── admin.js                Admin panel interactions
├── favicon.svg
├── robots.txt
├── .htaccess
│
└── uploads/
    ├── .htaccess           Blocks script execution in this tree
    ├── profile/            Profile photo and resume
    ├── projects/           Project cover images
    └── certificates/       Certificate images
```

The `*_form.php` and `*_header.php` files are includes, not pages. `.htaccess`
denies direct HTTP access to them along with `config.php`, `database.php`,
`functions.php` and `auth.php`.

---

## Database schema

Created automatically by `database.php`:

| Table | Holds |
| --- | --- |
| `users` | Admin accounts (bcrypt password hashes) |
| `settings` | Key/value store for every editable text block |
| `skills` | Name, category, proficiency, description, sort order |
| `projects` | Title, category, summary, tags, challenge, solution, architecture, impact, image, links, featured flag |
| `experience` | Role, company, location, period, current flag, description |
| `education` | Degree, institution, field, years, grade, description |
| `certifications` | Title, issuer, date, credential URL, image |
| `messages` | Contact form submissions with read/unread state |

The **About** page timeline is built from the `experience` table, so a role
added once shows up in both places.

---

## Security notes

- **Passwords** are hashed with `password_hash()` (bcrypt). Nothing is stored
  in plain text.
- **SQL injection**: every query goes through a prepared statement with bound
  parameters. `PDO::ATTR_EMULATE_PREPARES` is off.
- **XSS**: all output passes through `e()` (`htmlspecialchars`). URLs go
  through `e_url()`, which blocks `javascript:` and `data:` schemes.
- **CSRF**: every state-changing form carries a per-session token, verified by
  `require_csrf()` before anything is written.
- **Uploads** are checked for extension, size and, for images, a real
  `getimagesize()` read. Files are renamed to a random name, and
  `uploads/.htaccess` turns off the PHP engine so nothing in that tree can ever
  execute.
- **Sessions** use HttpOnly, SameSite=Lax cookies, `Secure` over HTTPS, a
  2-hour idle timeout, and ID regeneration on login.
- **Contact form** has a honeypot field and a one-message-per-IP-per-minute
  rate limit.
- **Deletes** are POST-only, so no link or crawler can trigger one.

---

## Deploying to AWS

The app is a stock LAMP workload: no framework, no Composer, no build.

**EC2 (Amazon Linux 2023)**

```bash
sudo dnf install -y httpd php php-mysqlnd php-gd
sudo systemctl enable --now httpd
sudo cp -r Portfolio/* /var/www/html/
sudo chown -R apache:apache /var/www/html/uploads
sudo chmod -R 775 /var/www/html/uploads
```

Then point the app at RDS instead of a local MySQL by dropping the credentials
into the Apache environment (`/etc/httpd/conf.d/portfolio.conf`):

```apache
SetEnv DB_HOST portfolio.abc123.ap-south-1.rds.amazonaws.com
SetEnv DB_NAME portfolio_db
SetEnv DB_USER portfolio_app
SetEnv DB_PASS "your-rds-password"
SetEnv APP_AUTO_MIGRATE 0
SetEnv APP_DEBUG 0
```

Leave `APP_AUTO_MIGRATE` at `1` for the very first request so the schema is
created, then set it to `0`.

**Checklist before going live**

1. Sign in and change the admin password.
2. Set `APP_DEBUG=0` (the default) so errors go to the log, not the browser.
3. Put the site behind HTTPS - the session cookie only sets its `Secure` flag
   when the request arrives over TLS. Behind an ALB the app reads
   `X-Forwarded-Proto`, so this works without extra configuration.
4. Make `uploads/` writable by the web server user, and nothing else.
5. Consider moving `uploads/` to S3 if you run more than one instance; the
   current code writes to local disk.

---

## Editing content

Everything visible on the public site is editable from the admin panel:

- **Site Content** covers the site identity, hero, section headings, cloud
  architecture block, about page, resume block, and contact page, plus the
  profile photo and resume file.
- **Projects / Skills / Experience / Education / Certifications** each have
  their own list page with add, edit and delete.
- **Messages** is the contact-form inbox.

Multi-line fields are one item per line. Hero metrics use `value|suffix|label`,
for example `12|+|Projects Delivered`.
