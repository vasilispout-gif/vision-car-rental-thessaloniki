<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\BookingFormController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CustomerImportController;
use App\Http\Controllers\Admin\PageUrlController;
use App\Http\Controllers\Admin\PlanningController;
use App\Http\Controllers\Admin\PricingController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\StatsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Site\BookingRequestController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\SiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
*/
// The pages of the site, in Greek at "/" and in English at "/en/..." (route names "home" and "en.home", ...).
$pages = function (string $terms, string $privacy, string $airport, string $nocard, string $chalkidiki) {
    Route::get('/', [SiteController::class, 'home'])->name('home');
    Route::get($airport, [SiteController::class, 'airport'])->name('airport')->middleware('canonical');
    Route::get($nocard, fn () => app(SiteController::class)->landing('nocard'))->name('nocard')->middleware('canonical');
    Route::get($chalkidiki, fn () => app(SiteController::class)->landing('chalkidiki'))->name('chalkidiki')->middleware('canonical');
    Route::get($terms, fn () => app(SiteController::class)->page('terms'))->name('terms')->middleware('canonical');
    Route::get($privacy, fn () => app(SiteController::class)->page('privacy'))->name('privacy')->middleware('canonical');
    Route::get('c/{slug}', [SiteController::class, 'category'])->where('slug', '[a-z0-9-]+')->name('category')->middleware('canonical');
    Route::get('faqs', [SiteController::class, 'faq'])->name('faq')->middleware('canonical');
    Route::get('contact', [SiteController::class, 'contact'])->name('contact')->middleware('canonical');
    Route::post('contact', [SiteController::class, 'sendContact'])->middleware('throttle:5,10')->name('contact.send');
};
$pages('oroi', 'aporrito', 'aerodromio', 'xoris-karta', 'chalkidiki');
Route::prefix('en')->name('en.')->middleware('locale:en')->group(fn () => $pages('terms', 'privacy', 'airport', 'no-credit-card', 'halkidiki'));

Route::get('availability', [SiteController::class, 'availability'])->middleware('throttle:60,1')->name('availability');
Route::post('booking', [BookingRequestController::class, 'store'])->middleware('throttle:booking')->name('booking.store');

// Redirects (e.g. from an older site) are added in admin → Links σελίδων.
Route::get('sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('robots.txt', [SiteController::class, 'robots'])->name('robots');
// Search Console "HTML file" verification: the file name saved in Settings is served here, no upload needed.
Route::get('{gfile}', function (string $gfile) {
    preg_match_all('/google[a-f0-9]{8,32}\.html/i', (string) \App\Models\Setting::get('google_site_verification'), $m);
    abort_unless(in_array($gfile, $m[0], true), 404);

    return response("google-site-verification: {$gfile}", 200, ['Content-Type' => 'text/html; charset=UTF-8']);
})->where('gfile', 'google[a-fA-F0-9]{8,32}\.html');

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'show'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:admin-login')->name('login.attempt');
    });

    Route::middleware(['auth', 'active'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        // Bookings (admin + staff)
        Route::get('/', [BookingController::class, 'prebookings'])->name('prebookings.index');
        Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('bookings/create', [BookingFormController::class, 'create'])->name('bookings.create');
        Route::post('bookings', [BookingFormController::class, 'store'])->name('bookings.store');
        Route::get('bookings/{booking}/edit', [BookingFormController::class, 'edit'])->name('bookings.edit');
        Route::put('bookings/{booking}', [BookingFormController::class, 'update'])->name('bookings.update');
        Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::patch('bookings/{booking}/amount', [BookingController::class, 'amount'])->name('bookings.amount');
        Route::post('bookings/{booking}/status', [BookingController::class, 'status'])->name('bookings.status');
        Route::post('bookings/{booking}/note', [BookingController::class, 'note'])->name('bookings.note');
        Route::post('bookings/{booking}/deposit-request', [BookingController::class, 'requestDeposit'])->name('bookings.deposit');
        Route::post('bookings/{booking}/payments', [BookingController::class, 'addPayment'])->name('bookings.payments.store');
        Route::get('bookings/{booking}/contract', [BookingController::class, 'contract'])->name('bookings.contract');
        Route::get('bookings/{booking}/contract.pdf', [BookingController::class, 'contractPdf'])->name('bookings.contract.pdf');
        Route::post('bookings/{booking}/contract/send', [BookingController::class, 'sendContract'])->name('bookings.contract.send');

        // Planning (admin + staff)
        Route::get('schedule', [PlanningController::class, 'schedule'])->name('schedule');

        // Customers (admin + staff)
        Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/export', [CustomerController::class, 'export'])->name('customers.export');
        Route::get('customers/{customer}', [CustomerController::class, 'show'])->name('customers.show')->whereNumber('customer');
        Route::patch('customers/{customer}', [CustomerController::class, 'update'])->name('customers.update')->whereNumber('customer');

        // Own account
        Route::get('account', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('account', [AccountController::class, 'update'])->name('account.update');

        // Admin only
        Route::middleware('can:admin')->group(function () {
            Route::get('customers/import', [CustomerImportController::class, 'create'])->name('customers.import');
            Route::post('customers/import', [CustomerImportController::class, 'upload'])->name('customers.import.upload');
            Route::get('customers/import/{token}', [CustomerImportController::class, 'map'])->name('customers.import.map');
            Route::post('customers/import/{token}', [CustomerImportController::class, 'run'])->name('customers.import.run');
            Route::get('fleet', [VehicleController::class, 'index'])->name('fleet.index');
            Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
            Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
            Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
            Route::get('pricing', [PricingController::class, 'index'])->name('pricing.index');
            Route::put('pricing', [PricingController::class, 'save'])->name('pricing.save');
            Route::post('pricing/periods', [PricingController::class, 'storePeriod'])->name('pricing.periods.store');
            Route::put('pricing/periods/{period}', [PricingController::class, 'updatePeriod'])->name('pricing.periods.update');
            Route::delete('pricing/periods/{period}', [PricingController::class, 'deletePeriod'])->name('pricing.periods.destroy');
            Route::post('fleet/quick', [VehicleController::class, 'quick'])->name('fleet.quick');
            Route::get('fleet/create', [VehicleController::class, 'create'])->name('fleet.create');
            Route::post('fleet', [VehicleController::class, 'store'])->name('fleet.store');
            Route::get('fleet/{vehicle}/edit', [VehicleController::class, 'edit'])->name('fleet.edit');
            Route::put('fleet/{vehicle}', [VehicleController::class, 'update'])->name('fleet.update');
            Route::post('fleet/{vehicle}/photos', [VehicleController::class, 'addPhotos'])->name('fleet.photos.store');
            Route::put('fleet/{vehicle}/photos/order', [VehicleController::class, 'orderPhotos'])->name('fleet.photos.order');
            Route::post('fleet/{vehicle}/photos/{photo}/main', [VehicleController::class, 'mainPhoto'])->name('fleet.photos.main');
            Route::delete('fleet/{vehicle}/photos/{photo}', [VehicleController::class, 'deletePhoto'])->name('fleet.photos.destroy');
            Route::post('fleet/{vehicle}/units', [VehicleController::class, 'addUnit'])->name('fleet.units.store');
            Route::put('fleet/{vehicle}/units/{unit}', [VehicleController::class, 'updateUnit'])->name('fleet.units.update');
            Route::delete('fleet/{vehicle}/units/{unit}', [VehicleController::class, 'deleteUnit'])->name('fleet.units.destroy');
            Route::post('fleet/{vehicle}/rates', [VehicleController::class, 'addRate'])->name('fleet.rates.store');
            Route::delete('fleet/{vehicle}/rates/{rate}', [VehicleController::class, 'deleteRate'])->name('fleet.rates.destroy');
            Route::post('fleet/{vehicle}/blocks', [VehicleController::class, 'addBlock'])->name('fleet.blocks.store');
            Route::delete('fleet/{vehicle}/blocks/{block}', [VehicleController::class, 'deleteBlock'])->name('fleet.blocks.destroy');

            Route::get('stats', [StatsController::class, 'index'])->name('stats');
            Route::get('stats/export', [StatsController::class, 'export'])->name('stats.export');

            Route::get('urls', [PageUrlController::class, 'index'])->name('urls.index');
            Route::put('urls', [PageUrlController::class, 'update'])->name('urls.update');
            Route::post('urls/redirects', [PageUrlController::class, 'storeRedirect'])->name('urls.redirects.store');
            Route::delete('urls/redirects/{redirect}', [PageUrlController::class, 'destroyRedirect'])->whereNumber('redirect')->name('urls.redirects.destroy');

            Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
            Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
            Route::put('settings/texts', [SettingsController::class, 'updateTexts'])->name('settings.texts');
            Route::put('settings/extras/{extra}', [SettingsController::class, 'updateExtra'])->name('settings.extras.update');
            Route::put('settings/locations/{location}', [SettingsController::class, 'updateLocation'])->name('settings.locations.update');

            Route::get('users', [UserController::class, 'index'])->name('users.index');
            Route::post('users', [UserController::class, 'store'])->name('users.store');
            Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
        });
    });
});

// Laravel's auth middleware redirects guests to a route named "login".
Route::redirect('/login', '/admin/login')->name('login');

// Last: custom page addresses ("Links σελίδων"), redirects from old addresses, else 404.
Route::fallback(PageController::class);
