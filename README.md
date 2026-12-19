# Laravel Assignments

Student: Hind Bundoq  
GitHub: [HindBundoq](https://github.com/HindBundoq)

Each assignment is kept in its own folder. The date in the folder name is the LMS deadline, not the date the work was committed.

## Assignments

| LMS deadline | Assignment | Folder | Status |
| --- | --- | --- | --- |
| 2026-10-19 | PHP OOP | `[2026-10-19-oop-task](2026-10-19-oop-task/)` | Implemented as a product inventory example; original prior-week project unavailable |
| 2026-10-25 | PHP CRUD API | `[2026-10-25-api-task](2026-10-25-api-task/)` | Implemented as a product REST API and fetch frontend |
| 2026-11-04 | MVC: controller to view | [task1-controller-to-view](task1-controller-to-view/) | Existing implementation |
| 2026-11-04 | Laravel frontend | [task2](task2/) | Existing Laravel frontend |
| 2026-11-10 | Eloquent relationships | `[2026-11-10-relations](2026-11-10-relations/)` | Implemented |
| 2026-11-10 | Users CRUD | `[2026-11-10-users-crud](2026-11-10-users-crud/)` | Implemented |
| 2026-11-12 | E-commerce admin dashboard | `[2026-11-12-ecommerce-dashboard](2026-11-12-ecommerce-dashboard/)` | Implemented |

## Existing assignments

### MVC — 2026-11-04
Open `task1-controller-to-view` and visit `/profile`. The route uses `ProfileController@show`, which passes a string variable, an array of skills, and a course object to `profile.blade.php`.

### Laravel frontend — 2026-11-04
The `task2` directory contains an existing Laravel storefront with page views, shared Blade components, and static assets.

## Running a Laravel assignment

From inside that assignment's project directory:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

For database-driven assignments, configure the database in `.env` and run `php artisan migrate` (and `php artisan db:seed` where relevant). Do not commit credentials or local `.env` files.
