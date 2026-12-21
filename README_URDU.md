# Royal Spice - Restaurant Management System (Laravel 11)

## Zaroorat
PHP 8.2+, Composer, MySQL (XAMPP / Laragon theek hai). Internet chahiye (Bootstrap, fonts, food photos CDN se aati hain).

## Chalane ke steps
1. Is folder ko terminal mein kholein: `cd restaurant-system`
2. `composer install`
3. `.env` banayein: `copy .env.example .env` (Mac/Linux: `cp .env.example .env`)
4. `php artisan key:generate`
5. phpMyAdmin mein database banayein: `restaurant_db` (utf8mb4). Agar MySQL ka password hai to `.env` mein `DB_PASSWORD` set karein.
6. `php artisan migrate --seed`
7. `php artisan storage:link`   (food image upload ke liye zaroori)
8. `php artisan serve`  ->  http://127.0.0.1:8000

## Demo logins (seeder se; asli server par zaroor badal dein)
- Admin:    admin@restaurant.test    / Admin@12345   -> http://127.0.0.1:8000/admin
- Staff:    staff@restaurant.test    / Staff@12345   (orders, reservations, payments, messages)
- Customer: ayesha@example.test      / Customer@12345

## Folder map
- routes/web.php                      sab routes
- app/Http/Controllers/               public + Auth controllers
- app/Http/Controllers/Admin/         admin controllers (CRUD)
- app/Http/Controllers/Customer/      profile, order history
- app/Http/Middleware/RoleMiddleware  role:admin / role:admin,staff
- app/Services/CartService.php        cart logic
- app/Models/                         12 models + ContactMessage
- database/migrations, database/seeders
- resources/views/layouts/{app,admin}.blade.php
- resources/views/components/         food-card, page-hero, section-title, status-badge
- public/assets/css/{style,admin}.css, public/assets/js/{main,cart,animations,admin}.js
- config/restaurant.php               online payment flag, tax default, reservation time slots

## Online payment
`ONLINE_PAYMENT_ENABLED=false` rakha gaya hai. Checkout par Online Payment disabled dikhta hai jab tak asli gateway
(JazzCash / Easypaisa / Stripe) integrate na ho. Koi fake "payment successful" nahi dikhaya jata.

## Password reset
`MAIL_MAILER=log` hai, is liye reset link email ke bajaye `storage/logs/laravel.log` mein milta hai.
Asli email ke liye `.env` mein SMTP settings dein.

## Test checklist
Register -> Menu search/filter -> Add to cart -> Checkout (COD) -> Admin mein order status badlein -> Customer "Order History" mein status dekhein
-> Reservation (same table/time dobara book nahi hogi) -> Admin: Foods/Categories/Tables/Staff CRUD, Reports, Settings.
