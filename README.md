# Blood Bank & Donation Management System (BDMS)

A PHP + MySQL web app for a blood bank: donors register and search for donors by blood
group, and an admin panel manages donors, pages and contact queries.

## Features

- Public site: home, donate blood, need blood (search by group), about, contact
- Admin panel: dashboard counts, add/list/delete donors, contact queries, page content
- Server-rendered PHP with Bootstrap, MySQL schema in `sql/blood_bank_database.sql`

## Run with Docker (recommended)

```bash
docker compose up --build
```

Then open:

- Public site: <http://localhost:8080/home.php>
- Admin panel: <http://localhost:8080/admin/login.php>

Default admin account (seeded in the SQL file, password stored as a bcrypt hash):

- Username: `workforakng`
- Password: `123` — change it from *Change Password* after the first login.

The database is created and imported automatically from
`sql/blood_bank_database.sql`; the PHP container reads `DB_HOST`, `DB_USER`, `DB_PASS`
and `DB_NAME` from `docker-compose.yml`. For a local XAMPP/WAMP setup without Docker,
import the same SQL file into MySQL and keep the defaults (`localhost`, `root`, empty
password, `blood_donation`) that `conn.php` falls back to.

## Project structure

| Path | Purpose |
|---|---|
| `conn.php` | mysqli connection from environment variables (XAMPP defaults as fallback) |
| `helpers.php` | `e()` HTML escaping, `query_int()` pagination helper |
| `savedata.php`, `admin/save_donor_data.php` | Prepared inserts for donor registration |
| `admin/login.php`, `admin/change_password.php` | Password-verified admin auth with hashed passwords |
| `sql/blood_bank_database.sql` | Schema and seed data (hashed admin password) |
| `Dockerfile`, `docker-compose.yml` | PHP 8.2 + MySQL 8 deployment |

## Security fixes in this version

- All insert/update/delete queries that take request data now use **prepared statements**
  with bound parameters instead of string interpolation (`savedata.php`, `contact_us.php`,
  `search_blood_group.php`, `need_blood.php`, `admin/save_donor_data.php`,
  `admin/update_contact.php`, `admin/update_page_details.php`, `admin/delete.php`,
  `admin/delete_query.php`, `admin/query.php`, `admin/pending_query.php`).
- Admin passwords are stored with `password_hash()` and checked with `password_verify()`;
  a legacy plain-text password is upgraded on the first successful login. The SQL seed
  stores a bcrypt hash and the column is widened to `varchar(255)`.
- Admin delete and status endpoints require a logged-in admin session (they previously
  ran without any auth check); sessions are started before output and regenerated on login.
- Donor search/list/contact outputs are HTML-escaped with `e()` to stop stored XSS.
- `admin/update_contact.php` no longer swaps the email and phone fields.
- Registration forms reject missing fields, invalid email addresses and out-of-range ages
  and blood ids before writing.
- Redirects are relative (no hard-coded `http://localhost/BDMS/...`).
- Pagination reads `page` as a validated integer and the page-type editor accepts only the
  seven known page types.

## Checks

```bash
php -l *.php admin/*.php        # syntax check
```

The public and admin flows were smoke-tested against MariaDB on a fresh import of
`sql/blood_bank_database.sql` with PHP 8.4's built-in server: 17 curl checks covering
donor registration and search with SQL-injection and stored-XSS payloads, contact
insert, admin login (wrong/right password), dashboard, delete without and with a
session, add donor, contact update field mapping, page update whitelist, password
change to a hash, login with the new password and logout.

## Author

Akshar Nath Gorain
