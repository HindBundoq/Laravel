# PHP OOP Product Manager

**Hind Bundoq** · **LMS deadline: 2026-10-19**

The assignment asks to refactor an earlier PHP/MySQL project into object-oriented PHP. Since the earlier week's source is not available in this repository, this standalone product inventory CRUD illustrates a structured refactor using classes, encapsulation, and PDO prepared statements.

## Structure

- `src/Database.php` — manages the PDO connection.
- `src/Product.php` — product entity with data fields.
- `src/ProductRepository.php` — data access and CRUD operations.
- `public/index.php` — handles form input and renders the product list.
- `schema.sql` — database setup.

## Setup

1. Create the database and products table: `mysql -u root -p < schema.sql`.
2. Set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` and `DB_PASS` environment variables (or use the defaults in `src/Database.php` for local development).
3. Run `php -S localhost:8000 -t public` from this directory and open http://localhost:8000.

CRUD forms submit POST with input validation and use prepared SQL statements.
