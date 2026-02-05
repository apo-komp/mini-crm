<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\EmployeeController;


Route::match(['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], '/profile', function () {
    abort(404);
});

Route::get('/', function () {
    return redirect()->route('admin.companies.index');
});

/**
 * Redirects to route('dashboard') after login.
 * We define it and send users to the admin panel.
 */
Route::middleware(['auth'])->get('/dashboard', function () {
    return redirect()->route('admin.companies.index');
})->name('dashboard');

// Language switch 
Route::post('/lang/{locale}', function (Request $request, string $locale) {
    abort_unless(in_array($locale, ['en', 'el'], true), 404);
    session(['locale' => $locale]);
    return back();
})->name('lang.switch');

// Admin routes (auth only)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('companies', CompanyController::class);
    Route::resource('employees', EmployeeController::class);
});

require __DIR__ . '/auth.php';
