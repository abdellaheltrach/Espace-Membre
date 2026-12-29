# Espace Membre

Member area for a training center: sign up, log in, view and edit a profile, delete the account.
Built with procedural PHP, PDO and MySQL 8, running in Docker.

## Features
- Sign up with server-side validation and unique email
- Login with `password_hash` / `password_verify` and sessions
- Login history (last 5 shown on the profile)
- Edit profile and change password
- Delete account with confirmation

## Requirements
- Docker with Docker Compose

## Installation
```bash
cp .env.example .env
docker compose up -d --build
```

| Service    | URL                   |
|------------|-----------------------|
| Website    | http://localhost:8080 |
| phpMyAdmin | http://localhost:8081 |

Test account: `lea.martin@example.com` / `Membre2026`

## Structure
```
actions/      page logic (validation, SQL, redirects)
assets/       CSS
config/       database connection (db.php)
database/     database.sql (tables + data), queries.sql
includes/     header, footer, h() escaping function
*.php         pages (index.php is the login page)
```

## Database
| Table      | Content                              |
|------------|--------------------------------------|
| formations | training programs                    |
| membres    | accounts, each with one formation    |
| connexions | one row per successful login         |

A formation with members cannot be deleted. Deleting a member also deletes their logins.

`database.sql` is imported automatically when the database volume is empty.

Run the practice queries:
```bash
docker compose exec -T db mysql -uroot -proot --default-character-set=utf8mb4 --table espace_membre < database/queries.sql
```

## Useful commands
```bash
docker compose logs -f web   # PHP and Apache logs
docker compose down          # stop, keep the data
docker compose down -v       # stop and DELETE the data
```

## Security
Prepared statements, escaped output, hashed passwords, session ID regenerated at login.
`.env` is ignored by Git. This setup is for local development only.