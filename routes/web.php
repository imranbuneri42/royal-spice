```php
<?php

use App\Http\Controllers\{AuthController, CartController, CheckoutController, HomeController, MenuController, ReservationController};
use App\Http\Controllers\Admin;
use App\Http\Controllers\Customer;
use Illuminate\Support\Facades\Route;

// ---------- Public ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactStore'])->middleware('throttle:5,1')->name('contact.store');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{food:slug}', [MenuController::class, 'show'])->name('menu.show');

Route::get('/reservation', [ReservationController::class, 'create'])->name('reservation.create');
Route::post('/reservation', [ReservationController::class, 'store'])->middleware('throttle:10,1')->name('reservation.store');

// ---------- Cart & Checkout ----------
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{food}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');

// ---------- Authentication ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.store');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Customer area ----------
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/profile', [Customer\ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [Customer\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/reviews', [Customer\ProfileController::class, 'storeReview'])->name('reviews.store');
    Route::get('/my-orders', [Customer\OrderController::class, 'index'])->name('customer.orders');
    Route::get('/my-orders/{order}', [Customer\OrderController::class, 'show'])->name('customer.orders.show');
});

// ---------- Admin panel ----------
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Admin + Staff
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
        Route::get('/reservations', [Admin\ReservationController::class, 'index'])->name('reservations.index');
        Route::patch('/reservations/{reservation}', [Admin\ReservationController::class, 'update'])->name('reservations.update');
        Route::get('/payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
        Route::patch('/payments/{payment}', [Admin\PaymentController::class, 'update'])->name('payments.update');
        Route::get('/messages', [Admin\MessageController::class, 'index'])->name('messages.index');
    });

    // Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', Admin\CategoryController::class)->except('show');
        Route::resource('foods', Admin\FoodController::class)->except('show');
        Route::resource('tables', Admin\TableController::class)->except('show');
        Route::resource('staff', Admin\StaffController::class)->except('show');

        Route::get('/customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{customer}', [Admin\CustomerController::class, 'show'])->name('customers.show');
        Route::delete('/customers/{customer}', [Admin\CustomerController::class, 'destroy'])->name('customers.destroy');

        Route::delete('/reservations/{reservation}', [Admin\ReservationController::class, 'destroy'])->name('reservations.destroy');
        Route::delete('/messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('/reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review}', [Admin\ReviewController::class, 'toggle'])->name('reviews.toggle');
        Route::delete('/reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});

// ---------- Temporary Protected Database Diagnostic ----------
Route::get('/__db-check', function (\Illuminate\Http\Request $request) {

    $expectedToken = (string) config('db_export.token');
    $providedToken = (string) $request->bearerToken();

    if ($expectedToken === '' || !hash_equals($expectedToken, $providedToken)) {
        abort(404);
    }

    try {
        $database = \Illuminate\Support\Facades\DB::connection();

        $database->getPdo();

        $tables = $database->select('SHOW TABLES');

        $tableNames = [];

        foreach ($tables as $table) {
            $tableName = array_values((array) $table)[0];

            $tableNames[] = [
                'table' => $tableName,
                'records' => $database->table($tableName)->count(),
            ];
        }

        return response()->json([
            'connected' => true,
            'database' => $database->getDatabaseName(),
            'tables' => $tableNames,
        ]);

    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::error('Temporary database diagnostic failed.');

        return response()->json([
            'connected' => false,
            'message' => 'Database diagnostic failed. Check application logs.',
        ], 500);
    }

})->middleware('throttle:5,1');
```