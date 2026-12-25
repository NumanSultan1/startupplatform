# Collaborator: The Startup Collaboration Hub

**A platform where founders post startup ideas and students or developers apply to join them.**

Founders create a startup, list the roles they need, and review applicants in a talent pipeline. Collaborators browse open opportunities, apply for roles, and keep a profile of their skills, availability and the projects they have joined.

> 📸 _Screenshots coming soon. Add images to a `screenshots/` folder and link them here._

## ✨ Features
- **Accounts**: sign up, log in and log out with hashed passwords
- **Startups**: create, edit and delete a startup with a description and required roles
- **Explore**: browse all startups and open roles
- **Applications**: apply for a role; founders move applicants through Under Review, Interviewing, Accepted or Closed in the talent pipeline
- **Dashboard**: your startups, open opportunities and the status of your applications
- **Profiles**: bio, skills, availability and projects joined
- **Notifications and messages** between founders and collaborators
- Animated UI with a Three.js background and 3D tilt cards

## 🛠️ Tech Stack

| Area | Tools |
|---|---|
| Backend | PHP 8.4, MySQL / MariaDB |
| Frontend | HTML, Tailwind CSS, JavaScript (AJAX), Three.js |
| DevOps | Docker, Docker Compose, deployable to Railway |

## 🗄️ Database
Schema in [`database/schema.sql`](database/schema.sql): `users`, `startups`, `startup_members`, `startup_roles`, `applications`, `notifications`.

## 📂 Project Structure
```
startupplatform/
├── api/        # AJAX endpoints (apply, create/update/delete startup, profile, notifications)
├── auth/       # Login, signup, logout
├── pages/      # Dashboard, explore, startup details, profile, messages, applications
├── includes/   # Header, navbar, footer, auth check, helper functions
├── config/     # Database connection and constants (reads env variables)
├── database/   # schema.sql
├── scripts/    # Command-line maintenance scripts (blocked from the web)
├── assets/     # CSS, JS, images
├── Dockerfile
└── docker-compose.yml
```

## 🚀 Getting Started

### With Docker (recommended)
```bash
git clone https://github.com/NumanSultan1/startupplatform.git
cd startupplatform
docker compose up --build
```
Open http://localhost:8080. The database is created from `database/schema.sql` on first start.

### Without Docker
1. Install PHP 8+ and MySQL/MariaDB (for example with XAMPP).
2. Create a database and import `database/schema.sql`.
3. Set the `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` and `DB_PORT` environment variables (see `config/db.php`).
4. Serve the folder with Apache or `php -S localhost:8080`.

## 🔒 Notes
- The credentials in `docker-compose.yml` are for local development only. Use strong, private values in production.
- Maintenance scripts live in `scripts/` and only run from the command line, for example `php scripts/debug_db.php`. `scripts/reset_database.php` deletes all data, so run it only on a local database.
- Set `APP_DEBUG=1` to show PHP errors while developing. Leave it unset in production.

## 👤 Author
**Syed Numan Shah**, BS Computer Science, COMSATS University Islamabad (Wah Campus)
GitHub: [@NumanSultan1](https://github.com/NumanSultan1)
