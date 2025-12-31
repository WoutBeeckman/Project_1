<?php
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\Admin\FaqCategoryController;
use App\Http\Controllers\Admin\FaqItemController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;




// Default naar login
Route::get('/', function () {return redirect()->route('login');});


// Routes voor registeren
Route::get('/register', [AuthController::class, 'create'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');

// Routes voor login
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'storeLogin'])->name('login.store');

// Route logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route amin
Route::middleware(['auth'])->group(function () {
    Route::post('/admin/users/{user}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('admin.users.toggle');
    Route::get('/admin/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/admin/news', [NewsController::class, 'adminIndex'])->name('news.admin.index');
    Route::get('/admin/news/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/admin/news', [NewsController::class, 'store'])->name('news.store');
    Route::get('/admin/news/{newsItem}/edit', [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/admin/news/{newsItem}', [NewsController::class, 'update'])->name('news.update');
    Route::delete('/admin/news/{newsItem}', [NewsController::class, 'destroy'])->name('news.destroy');

});

// Bewerken eigen profiel
Route::middleware('auth')->group(function () {
    // Bewerk eigen profiel
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/admin/faq/categories/create', [FaqController::class, 'createCategory'])
        ->name('faq.admin.create_category');
    Route::post('/admin/faq/categories', [FaqController::class, 'storeCategory'])
        ->name('faq.admin.store_category');


});

// Route profiel bekijken
Route::get('/users/{user}', [ProfileController::class, 'show'])->name('profile.show');

Route::get('/admin', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');

// Foto toevoegen
Route::middleware('auth')->group(function () {
    Route::put('/profile/file', [ProfileController::class, 'updateFile'])->name('profile.update_file');
});



// Routes voor nieuwtjes te bekijken
Route::get('/nieuwtjes', [NewsController::class, 'index'])->name('news.index');
Route::get('/nieuwtjes/{newsItem}', [NewsController::class, 'show'])->name('news.show');



/* Publiek */
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');

/* Admin FAQ */
Route::middleware(['auth'])->group(function () {

    // FAQ algemeen beheer
    Route::get('/admin/faq', [FaqController::class, 'adminIndex'])->name('faq.admin.index');
    Route::get('/admin/faq/create', [FaqController::class, 'create'])->name('faq.admin.create');
    Route::post('/admin/faq', [FaqController::class, 'store'])->name('faq.admin.store');
    Route::get('/admin/faq/{item}/edit', [FaqController::class, 'edit'])->name('faq.admin.edit');
    Route::put('/admin/faq/{item}', [FaqController::class, 'update'])->name('faq.admin.update');
    Route::delete('/admin/faq/{item}', [FaqController::class, 'destroy'])->name('faq.admin.destroy');

    // FAQ categorieën
    Route::get('/admin/faq/categories', [FaqController::class, 'adminIndexCategories'])->name('faq.admin.index_category');
    Route::get('/admin/faq/categories/create', [FaqController::class, 'createCategory'])->name('faq.admin.create_category');
    Route::post('/admin/faq/categories', [FaqController::class, 'storeCategory'])->name('faq.admin.store_category');
    Route::get('/admin/faq/categories/{category}/edit', [FaqController::class, 'editCategory'])->name('faq.admin.edit_category');
    Route::put('/admin/faq/categories/{category}', [FaqController::class, 'updateCategory'])->name('faq.admin.update_category');
    Route::delete('/admin/faq/categories/{category}', [FaqController::class, 'destroyCategory'])->name('faq.admin.destroy_category');

});


Route::get('/contact', [ContactController::class, 'show']);
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/bedankt', fn () => view('contact.bedankt'));

// contactpagina tonen
Route::get('/contact', [ContactController::class, 'show'])
    ->name('contact.show');

// contactformulier verzenden
// Zonder Mailtrap
Route::post('/contact', [ContactController::class, 'submit'])
    ->name('contact.submit');

// Show the form to request a password reset
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');

// Handle form submission and send email
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');

// Show the form to reset the password
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');

// Handle the actual password update
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
