<?php
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $properties = \App\Models\Property::where('approved', true)->latest()->take(6)->get();
    return view('welcome', compact('properties'));
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});

// Хуучин статик properties хуудас
Route::get('/properties-old', function () {
    return view('properties');
})->name('properties.old');

// Шинэ динамик properties
Route::resource('properties', PropertyController::class);
Route::resource('services', ServicesController::class);
Route::resource('about', AboutController::class);
Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact.index');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

require __DIR__.'/auth.php';

Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('properties/pending', [\App\Http\Controllers\AdminController::class, 'propertiesIndex'])->name('properties.pending');
    Route::post('properties/{property}/approve', [\App\Http\Controllers\AdminController::class, 'approve'])->name('properties.approve');
    Route::delete('properties/{property}', [\App\Http\Controllers\AdminController::class, 'destroy'])->name('properties.destroy');
    Route::get('properties/create', [\App\Http\Controllers\AdminController::class, 'create'])->name('properties.create');
    Route::post('properties', [\App\Http\Controllers\AdminController::class, 'store'])->name('properties.store');
});
