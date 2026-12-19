# PHP Product REST API + Frontend

**Hind Bundoq** · **LMS deadline: 2026-10-25**

This standalone task builds on the OOP Product Manager's database structure, exposing products as JSON REST endpoints and connecting those endpoints to a browser frontend using `fetch()`.

## Run

1. Import the provided `schema.sql` using `mysql -u root -p < schema.sql`.
2. Set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` and `DB_PASS` for MySQL (local defaults in `src/Database.php`).
3. Start `php -S localhost:8001 -t public public/router.php` in this folder.
4. Open http://localhost:8001/ in your browser.

## API

| Method | URL | Purpose |
| --- | --- | --- |
| GET | `/api/products` | List |
| GET | `/api/products/{id}` | Show |
| POST | `/api/products` | Create |
| PUT | `/api/products/{id}` | Update |
| DELETE | `/api/products/{id}` | Delete |

POST/PUT bodies are JSON: `{"name":"Notebook","price":5.50,"quantity":7}`.

Responses are JSON with appropriate 200, 201, 204, 400, 404 and 422 statuses. The browser and API are same-origin, and the frontend demonstrates all CRUD actions.
