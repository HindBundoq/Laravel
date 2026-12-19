# Users CRUD

**Hind Bundoq** — **LMS deadline: 2026-11-10**

A Laravel CRUD for the existing `users` table with Blade views and form validation.

## Features

- List and paginate users.
- Show user information.
- Create users with unique email and confirmed password.
- Edit names/emails and optionally change passwords.
- Delete users with CSRF protection.
- Validation messages and success messages.
- Password hashing through the `User` model's default `hashed` cast.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
# Set your MySQL DB_* variables in .env
php artisan migrate
php artisan serve
```

Open http://127.0.0.1:8000/users.

The included Laravel starter files are shared scaffolding; the CRUD controller and Blade pages are specific to this assignment.
