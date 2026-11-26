<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiteController;
use App\Models\Message;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques (accessibles à tous les visiteurs)
|--------------------------------------------------------------------------
*/
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/produit/{product}', [SiteController::class, 'product'])->name('product.show');

/*
|--------------------------------------------------------------------------
| Routes utilisateur authentifié
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $userMessages = Message::where('user_id', auth()->id())->count();
    $productCount = Product::published()->count();

    return view('dashboard', compact('userMessages', 'productCount'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Contact / Messagerie
    Route::get('/contact', [MessageController::class, 'index'])->name('contact.index');
    Route::post('/contact', [MessageController::class, 'store'])->name('contact.store');
});

/*
|--------------------------------------------------------------------------
| Routes administrateur (auth + admin middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Tableau de bord
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Gestion des publications / produits
    Route::resource('products', ProductController::class);

    // Gestion des utilisateurs
    Route::resource('users', AdminUserController::class);

    // Gestion des messages reçus
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages.index');
    Route::get('/messages/{message}', [AdminController::class, 'showMessage'])->name('messages.show');
    Route::delete('/messages/{message}', [AdminController::class, 'destroyMessage'])->name('messages.destroy');
});

require __DIR__.'/auth.php';
