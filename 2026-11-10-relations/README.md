# Laravel Eloquent Relationships

**Hind Bundoq** · **LMS deadline: 2026-11-10**

This example models the three required database relations using Laravel migrations and Eloquent.

- **One-to-One**: User `hasOne` Seller; Seller `belongsTo` User. The seller's `user_id` is unique.
- **One-to-Many**: Category `hasMany` Product; Product `belongsTo` Category.
- **Many-to-Many**: Order `belongsToMany` Product, and Product `belongsToMany` Order, through `order_product` with quantity and unit price.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
# Configure MySQL DB_* settings inside .env
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000/ to see related data and calculated order totals.

Seed records use test data only. This assignment implements relationship definitions, migrations, sample data and a read-only demonstration page, not a separate CRUD admin dashboard.
