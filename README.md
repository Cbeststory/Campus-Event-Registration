# Campus Event Registration System

A PHP, MySQL/MariaDB, HTML, CSS and JavaScript web application for managing campus events and student registrations.

## Requirements
- Windows, macOS or Linux
- XAMPP (Apache, PHP and MySQL/MariaDB)
- PHP 8.0+ recommended; PHP cURL extension enabled for Brevo email
- Git (for group collaboration)

## Installation with XAMPP
1. Extract this ZIP into `C:\xampp\htdocs\`.
2. The project folder should be `C:\xampp\htdocs\Campus_Event_Registration_System`.
3. Open XAMPP Control Panel and start **Apache** and **MySQL**.
4. Open `http://localhost/phpmyadmin`.
5. Choose **Import**, select `database/campus_event_db.sql`, then click **Import**.
6. Open `config/config.php`. Confirm the database name/user/password. The default XAMPP MySQL user is often `root` with a blank password.
7. If your folder name is different, update `BASE_URL` in `config/config.php`. For the folder name above, keep `/Campus_Event_Registration_System`.
8. Visit `http://localhost/Campus_Event_Registration_System/setup_admin.php`.
9. Create the first administrator with a strong password of at least 10 characters.
10. **Delete `setup_admin.php` from the project folder immediately after creating the administrator.**
11. Visit `http://localhost/Campus_Event_Registration_System/` and log in as the administrator.
12. Create an event from the Admin dashboard. Register a student account and test event registration.

## Email notifications (external service)
The project integrates with the Brevo transactional email API.
1. Create a Brevo account and obtain an API key.
2. Verify an authorized sender email address in Brevo.
3. Ensure PHP's cURL extension is enabled in XAMPP.
4. In `config/config.php`, set `BREVO_API_KEY`, `MAIL_FROM` and `MAIL_FROM_NAME`.
5. Test a registration using a real email address you control.
Email is optional during local development. If it is not configured, event registration still works and the page tells the user that email was not sent.

## Run the automated test
After creating an administrator and configuring the database, open a terminal in the project folder and run:
`php tests/registration_test.php`
The test creates temporary test records inside a database transaction and rolls them back.

## Main pages
- `index.php` – home page
- `register.php`, `login.php`, `logout.php` – authentication
- `events.php`, `event.php` – event browsing and details
- `my_registrations.php` – student's registrations
- `admin/dashboard.php` – event administration
- `admin/event_form.php` – create/edit events
- `admin/registrations.php` – participant list

## Security notes
- Passwords are stored using PHP `password_hash`.
- Database queries use PDO prepared statements.
- Forms use CSRF tokens.
- Output is escaped to reduce cross-site scripting risk.
- Admin pages check the user's role.
- Do not publish database passwords or Brevo API keys to a public repository. For a class project, use a private repository or a local configuration excluded from Git.

## Group collaboration
Each of the five members should use their own GitHub account and make meaningful commits. Agree on branches, review changes, and merge tested work into the main branch. Do not share account passwords.
