# Royal Spice Restaurant Management System — Setup Guide (Urdu / Roman Urdu)

## Project
Laravel 12 + PHP 8.2+ + MySQL. Frontend Blade views, backend controllers/models, database migrations/seeders, and CSS/JS assets in `public/assets` are included. This project does not use Vite or require a `public/build/manifest.json` file.

## A. Windows + XAMPP par local run
1. XAMPP Control Panel kholein aur **MySQL** start karein. `php artisan serve` ke liye Apache zaroori nahin.
2. Browser mein `http://localhost/phpmyadmin` kholein.
3. **New** par click karein, database name `restaurant_db` rakhein, collation `utf8mb4_unicode_ci` select karke Create karein.
4. ZIP extract karke `restaurant-system` folder ko `C:\xampp\htdocs\restaurant-system` mein rakhein. Folder ke andar `artisan`, `app`, `bootstrap`, `public`, `vendor` nazar aane chahiye.
5. Visual Studio / VS Code mein `restaurant-system` folder open karein.
6. `.env` file mein ye values rakhein (agar XAMPP root password blank hai to `DB_PASSWORD=` blank hi rahe):
   ```env
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=restaurant_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
7. VS Terminal khol kar command chalayein:
   ```bat
   cd C:\xampp\htdocs\restaurant-system
   ```
8. `php -v` se confirm karein PHP 8.2+ hai. `composer --version` bhi check karein. XAMPP ke `php.ini` mein `extension=pdo_mysql` enabled ho; change ke baad terminal/Apache restart karein.
9. Dependencies install/verify karein:
   ```bat
   composer install
   ```
10. App key generate karein:
    ```bat
    php artisan key:generate
    ```
11. Database tables aur sample data banayein:
    ```bat
    php artisan migrate --seed
    ```
12. Local uploaded images ke liye link banayein:
    ```bat
    php artisan storage:link
    ```
13. Server start karein:
    ```bat
    php artisan serve
    ```
14. Browser mein `http://127.0.0.1:8000` kholein. Admin panel: `http://127.0.0.1:8000/admin`.

Apache se chalana ho to web document-root `public` folder hona chahiye. Project root ko web root na banayein.

## B. Sample login accounts
- Admin: `admin@restaurant.test` / `Admin@12345`
- Staff: `staff@restaurant.test` / `Staff@12345`
- Customer: `ayesha@example.test` / `Customer@12345`

Seeder 8 categories, 16 food items, 6 tables, 3 customers, staff, reviews aur settings add karta hai. Ye credentials sirf demo ke liye hain; public hosting par foran passwords change karein aur demo accounts hata dein.

## C. Database aur backup
- Customers, orders, reservations, reviews, categories, foods, staff, payments aur settings MySQL database `restaurant_db` mein save hote hain.
- Local food image uploads `storage/app/public` mein save hoti hain.
- Backup: phpMyAdmin > `restaurant_db` > Export > Quick > SQL > Go. `storage/app/public` folder ka separate backup bhi rakhein.
- Existing data bachana ho to `php artisan migrate --seed` use karein. `migrate:fresh --seed` na chalayein jab tak database ka tamam data delete karna maqsad na ho.

## D. EthioDeploy hosting
EthioDeploy GitHub repository se Laravel project deploy karta hai.
1. GitHub account mein is project ki **private repository** banayein aur code push karein. `.env` upload/share na karein; secrets repository mein commit na karein.
2. EthioDeploy par GitHub se sign in karein, EthioDeploy GitHub App authorize karein, **New Project** par apni repository select karein.
3. Project ke **Addons** tab mein **MySQL** add karein. EthioDeploy Laravel apps ke liye addon ka `DATABASE_URL`, `DB_URL` ke taur par pass karta hai aur `DB_CONNECTION=mysql` set karta hai (jab tak aap conflicting DB variables khud set na karein).
4. Project Environment Variables mein set karein:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://YOUR-PROJECT-SLUG.ethiodeploy.app
   LOG_CHANNEL=stderr
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=sync
   ```
   `APP_KEY` stable rehni chahiye. Agar platform first deploy par generate kare to usay baad mein change/delete na karein.
5. Settings > Build mein **Start command** set karein:
   ```sh
   php artisan migrate --force && ethiodeploy-start
   ```
   `ethiodeploy-start` command ke aakhir mein rehna chahiye. Build command ko override na karein; platform Laravel ka Composer install khud chalata hai.
6. Deploy logs dekhein. Health check pass hone ke baad dashboard ka HTTPS URL open karein.
7. Production par demo passwords change karein. `APP_DEBUG=false` rakhein.

### EthioDeploy par data persistence — zaroor parhein
- App container ka local filesystem deploy par reset hota hai. Production mein SQLite ya local file database use na karein; MySQL addon zaroor add karein. MySQL addon mein saved records deploys ke baad bhi rehte hain.
- XAMPP ka local database aur EthioDeploy ka online database alag hain. Local data online le jane ke liye phpMyAdmin se SQL export karein aur EthioDeploy Database > Backups mein SQL import karein. Is ke baad dono databases automatically sync nahin hote.
- Current project food-image uploads ko `storage/app/public` local disk mein rakhta hai. EthioDeploy par app ke local files next deploy par delete ho sakte hain. Persistent uploaded images ke liye S3-compatible object storage integration/configuration alag se karni hogi. MySQL addon database records ko persist karta hai, uploaded files ko nahin.
- Free app 30 minutes idle ke baad sleep ho sakti hai; first request wake-up delay de sakti hai. Plan limits dashboard par confirm karein.

## E. Feature notes
Public restaurant website, menu/categories, cart, Cash-on-Delivery checkout, customer profile/order history, reservations, reviews, contact messages, admin/staff management pages included hain. Online payment intentionally disabled hai jab tak real payment gateway integrate na ho. Email default log mode mein hai; real password-reset emails ke liye SMTP configure karein.

## F. Common errors
- `could not find driver`: XAMPP `php.ini` mein `pdo_mysql` enable karein.
- `Access denied for user`: `.env` MySQL username/password check karein.
- `Unknown database`: phpMyAdmin mein `restaurant_db` create karein.
- `No application encryption key`: local `php artisan key:generate` chalayein; hosted `APP_KEY` stable rakhein.
- `419 Page Expired`: stable `APP_KEY`, HTTPS `APP_URL`, database sessions aur trusted proxy config check karein.
- Local 500: `storage/logs/laravel.log` dekhein. Production par `APP_DEBUG=false` rakhein aur hosting logs dekhein.

## Testing note
PHP Artisan se route registration inspect ki gayi. Is environment mein PHPUnit ke required `dom`, `mbstring`, `xmlwriter` PHP extensions available nahin the, is liye full automated test suite run nahin hui. Is liye “zero error” ki guarantee dena mumkin nahin; apne local PHP/XAMPP par setup ke baad live workflow test karein.
