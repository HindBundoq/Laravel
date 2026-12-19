# E-Commerce Admin Dashboard

**Hind Bundoq** · **LMS deadline: 2026-11-12**

A standalone Laravel + MySQL dashboard for users, seller accounts, categories, products, and orders.

## Assignment coverage

- Full CRUD for five modules: Users, Sellers, Categories, Products, Orders.
- Eloquent relationships: User ↔ Seller (1:1), Category → Product (1:N), Seller → Product (1:N), User → Order (1:N), Order ↔ Product (N:N).
- Form validation in controllers and CSRF-protected forms.
- Category and product image upload, preview, replace and delete, using the public storage disk.
- Dropdowns built from live database records; tables display names rather than foreign key IDs.
- Multi-product orders with quantity, saved unit price and calculated order total.
- Dashboard with counts, completed revenue and recent orders.
- Factory and seeder data using Faker.

## Setup

Run these commands inside this project:

```bash
composer install
cp .env.example .env
php artisan key:generate
# Set DB_CONNECTION=mysql and DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000/.

The sample account is `hind@example.test`, and is only test data. This teaching project does not implement admin authentication or production access control. Use it locally, not as a public administration deployment. Use `php artisan migrate:fresh --seed` only in a disposable database because it deletes existing data.

## Notes

Deleting a user, seller, category or product with dependent records is intentionally blocked to preserve relational integrity. Deleting an order removes its pivot rows. When a product is added to an order, the unit price is saved in `order_product`; the order total is the sum of quantity × saved unit price for every item.
