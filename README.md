<img width="1280" height="400" alt="banner" src="https://github.com/user-attachments/assets/eb98338b-0194-4597-92ca-112fc3542c86" />

# MarketplaceKu

A web-based marketplace application built with Laravel, featuring admin, seller, and customer roles.

## Features
- **Authentication:** login and registration with 3 roles
- **Admin:** dashboard, category management, and reports (PDF export)
- **Seller:** dashboard and product management with images
- **Customer:** shop, cart, checkout, payment, and order history

## Tech Stack
| Part | Technology |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Blade, Bootstrap 5 |
| Database | MySQL |
| Auth | Laravel Breeze |
| PDF | laravel-dompdf |

## screenshoot 
<img width="1886" height="1031" alt="Screenshot 2026-12-29 221920" src="https://github.com/user-attachments/assets/25123cbe-d4a5-4813-bb58-776696841409" />


## Project Structure
```
app/         Controllers and models
database/    Migrations and seeders
public/      Public assets
resources/   Blade views
routes/      Application routes
```

## Getting Started
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve
```
Set up your database connection in the `.env` file before running `migrate`.
## Demo Accounts

For local testing only. Run `php artisan tinker`, then paste (skip this if the accounts already exist):

```php
foreach (['admin','seller','customer'] as $r) {
    \App\Models\User::updateOrCreate(
        ['email' => "$r@gmail.com"],
        ['name' => ucfirst($r), 'password' => \Illuminate\Support\Facades\Hash::make($r.'123')]
    )->forceFill(['role' => $r])->save();
}
```

| Role | Email | Password |
|---|---|---|
| Admin | admin@gmail.com | admin123 |
| Seller | seller@gmail.com | seller123 |
| Customer | customer@gmail.com | customer123 |

