Laravel Candidate Test – Companies & Employees (Mini-CRM)

This project is a simple admin panel built with Laravel for managing Companies and Employees.  
It was developed as part of a technical assessment.

---

## Features

- Admin authentication (login only – registration disabled)
- CRUD functionality for:
  - Companies
  - Employees
- Company logo upload (stored in `storage/app/public`)
- Public access to logos via `php artisan storage:link`
- Pagination (10 records per page)
- Multi-language support (English / Greek)
- Language switcher available in the admin topbar
- AdminLTE interface

---

## Tech Stack

- Laravel
- PHP 8.2+
- MySQL / MariaDB
- AdminLTE
- Bootstrap
- Node.js & npm

---

## ⚙️ Installation & Setup

### 1️⃣ Clone the repository

```bash
git clone https://github.com/apo-komp/mini-crm.git
cd mini-crm
```

---

### Install backend dependencies

```bash
composer install
```

---

### 3️⃣ Configure environment

Create the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Update your database credentials inside `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=YOUR_DATABASE
DB_USERNAME=YOUR_USERNAME
DB_PASSWORD=YOUR_PASSWORD
```

---

### Run migrations & seed the admin user

```bash
php artisan migrate --seed
```

---

### Create storage symlink (required for company logos)

```bash
php artisan storage:link
```

---

### 6️⃣ Install frontend dependencies

```bash
npm install
npm run build
```

For development you may run:

```bash
npm run dev
```

---

### 7️⃣ Start the application

```bash
php artisan serve
```

Open your browser at:

```
http://127.0.0.1:8000
```

---

## 🔐 Admin Credentials

```
Email: admin@admin.com
Password: password
```

Registration is disabled — only the seeded admin user can log in.

---

## 🗄️ Database Structure

### Companies

| Field   | Description |
|--------|------------|
| name | Required |
| email | Optional |
| logo | Minimum 100x100 |
| website | Optional |

---

### Employees

| Field | Description |
|--------|------------|
| first_name | Required |
| last_name | Required |
| company_id | Foreign key to Companies |
| email | Optional |
| phone | Optional |

---

## Useful Commands

Clear caches if something behaves unexpectedly:

```bash
php artisan optimize:clear
```

Recreate the database:

```bash
php artisan migrate:fresh --seed
```

---

## Important Notes

- The `.env` file is intentionally not committed for security reasons.
- `vendor/` and `node_modules/` are excluded from version control.
- Make sure to run `php artisan storage:link` to properly display uploaded company logos.

---

## Assessment Summary

This project implements:

✔ Laravel authentication (login only)  
✔ Resource controllers  
✔ Form Request validation  
✔ Database migrations & seeders  
✔ File storage with public access  
✔ Pagination  
✔ Multi-language support  
✔ Clean admin UI  

---

## Author

Apostolos Kompogiannis
Email: apokomp@gmail.com
LinkedIn: https://www.linkedin.com/in/apostolos-kompogiannis-693a76143/


