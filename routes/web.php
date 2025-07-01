<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\admin\AdminAgentController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\HouseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AgentAgentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\Admin\AdminDemandeController;
use App\Http\Controllers\Auth\QrLoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FavoriteController;
// Routes publiques
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about-us', [AboutUsController::class, 'index'])->name('about-us');
Route::get('/agents', [AgentController::class, 'index'])->name('agents');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [MessageController::class, 'store'])->name('contact.store');
Route::get('/property/{id}', [PropertyController::class, 'show'])->name('property.show');
Route::get('/profile', [ProfileController::class, 'show'])->name('profile')->middleware('auth');
Route::get('/properties/{id}', [PropertyController::class, 'show'])->name('properties.show');
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/proprietes', [PropertyController::class, 'index'])->name('proprietes.index');
//Route::get('/user/login', [LoginController::class, 'showUserLoginForm'])->name('user.login');
//Route::post('/user/login', [LoginController::class, 'userLogin']);
Route::get('/user/login', [LoginController::class, 'showUserLoginForm'])->name('user.login');
Route::post('/user/login', [LoginController::class, 'userLogin'])->name('user.login.submit');
Route::post('/user/logout', [LoginController::class, 'Logout'])->name('logout');


Route::get('/login-qr', [QrLoginController::class, 'showScanner'])->name('login.qr');
Route::post('/login-qr', [QrLoginController::class, 'loginWithQr'])->name('login.qr.submit');




Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

Route::get('/register/verify', [RegisterController::class, 'showVerificationForm'])->name('register.verify');
Route::post('/register/verify', [RegisterController::class, 'verifyCode'])->name('register.verify.submit');

Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');


// Favoris (protégés)

//    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::delete('/favorites/remove/{propertyId}', [FavoriteController::class, 'remove'])->name('favorites.remove');
    Route::post('/favorites/toggle/{propertyId}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');




// Routes d'authentification admin
Route::prefix('admin')->name('admin.')->group(function() {
    Route::get('/login', [LoginController::class, 'showAdminLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'adminLogin'])->name('login.submit');
});

// Routes admin protégées
Route::prefix('admin')
    ->middleware(['auth'])
    ->name('admin.')
    ->group(function() {
        Route::get('/demandes', [AdminDemandeController::class, 'index'])->name('demandes.index');
        Route::get('/demandes/{demande}', [AdminDemandeController::class, 'show'])->name('demandes.show');
        Route::post('/demandes/{demande}/approve', [AdminDemandeController::class, 'approve'])->name('demandes.approuver');
        Route::post('/demandes/{demande}/reject', [AdminDemandeController::class, 'reject'])->name('demandes.rejeter');
        Route::post('/admin/demandes/{demande}/respond', [AdminDemandeController::class, 'respond'])
    ->name('demandes.respond');
        // Dashboard - UNE SEULE ROUTE
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

        // Page About
        Route::get('/about', [AboutController::class, 'edit'])->name('about.edit');
        Route::post('/about', [AboutController::class, 'update'])->name('about.update');


        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::post('/messages/{id}/lu', [MessageController::class, 'marquerLu']);
        Route::post('/messages/repondre', [MessageController::class, 'repondre'])->name('messages.repondre');


        // Agents
       Route::get('agents', [AdminAgentController::class, 'index'])->name('agents.index');
        Route::get('agents/create', [AdminAgentController::class, 'create'])->name('agents.create');
        Route::post('agents', [AdminAgentController::class, 'store'])->name('agents.store');
        Route::get('agents/{agent}', [AdminAgentController::class, 'show'])->name('agents.show');
        Route::get('agents/{agent}/edit', [AdminAgentController::class, 'edit'])->name('agents.edit');
        Route::put('agents/{agent}', [AdminAgentController::class, 'update'])->name('agents.update');
        Route::delete('agents/{agent}', [AdminAgentController::class, 'destroy'])->name('agents.destroy');
        Route::get('agents/create/old', [AdminDemandeController::class, 'create_old'])->name('agents.create.old');
        Route::post('agents/store/new', [AdminDemandeController::class, 'storeNew'])->name('agents.store.new');





        // Houses
        Route::prefix('houses')->group(function () {
            Route::get('/', [HouseController::class, 'index'])->name('houses.index');
            Route::get('/create', [HouseController::class, 'create'])->name('houses.create');
            Route::post('/', [HouseController::class, 'store'])->name('houses.store');
            Route::get('/{house}/edit', [HouseController::class, 'edit'])->name('houses.edit');
            Route::put('/{house}', [HouseController::class, 'update'])->name('houses.update');
            Route::delete('/{house}', [HouseController::class, 'destroy'])->name('houses.destroy');
        });

        // Properties
        Route::get('/properties', [PropertyController::class, 'adminIndex'])->name('properties.index');
        Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
        Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
        Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
        Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
        Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');
        // News
        Route::prefix('news')->group(function () {
            Route::get('/', [AdminNewsController::class, 'index'])->name('news.index');
            Route::get('/create', [AdminNewsController::class, 'create'])->name('news.create');
            Route::post('/', [AdminNewsController::class, 'store'])->name('news.store');
            Route::get('/{news}/edit', [AdminNewsController::class, 'edit'])->name('news.edit');
            Route::put('/{news}', [AdminNewsController::class, 'update'])->name('news.update');
            Route::delete('/{news}', [AdminNewsController::class, 'destroy'])->name('news.destroy');
        });

        // Contacts
 Route::prefix('contacts')->group(function () {
    Route::get('/', [AdminContactController::class, 'index'])->name('contacts.index');
//    Route::get('/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
    Route::delete('/{contact}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');
});
});


Route::prefix('agent')->group(function () {
    Route::get('/dashboard', [AgentAgentController::class, 'dashboard'])->name('agent.dashboard');
    Route::get('/mes-maisons', [AgentAgentController::class, 'mesMaisons'])->name('agent.maisons');
    Route::delete('/maison/{property}', [AgentAgentController::class, 'supprimerMaison'])->name('agent.properties.destroy');

    // ✅ Ajout : afficher le formulaire pour ajouter une maison
    Route::get('/maison/ajouter', [AgentAgentController::class, 'createMaison'])->name('agent.maisons.create');

    // ✅ Ajout : enregistrer la maison
    Route::post('/maison', [AgentAgentController::class, 'storeMaison'])->name('agent.maisons.store');

    Route::get('/reclamations', [AgentAgentController::class, 'notifications'])->name('agent.notifications');
    Route::get('/reclamations/{id}', [AgentAgentController::class, 'showNotification'])->name('notification.show');
    Route::get('/profile', [AgentAgentController::class, 'profile'])->name('agent.profile');
    Route::patch('/properties/{id}/disponible', [AgentAgentController::class, 'toggleDisponible'])->name('agent.properties.disponible');
    Route::get('/maisons/{property}/edit', [AgentAgentController::class, 'editMaison'])->name('agent.maisons.edit');
    Route::put('/maisons/{property}', [AgentAgentController::class, 'updateMaison'])->name('agent.maisons.update');


//    Route::get('/notifications', [AgentAgentController::class, 'agentNotifications'])->name('agent.notifications');


});


Route::middleware('auth')->post('/notifications', [NotificationController::class, 'store'])->name('notifications.store');


// Route pour le formulaire public
Route::get('/devenir-agent', [AdminDemandeController::class, 'create'])->name('devenir.agent');
Route::post('/devenir-agent', [AdminDemandeController::class, 'store'])->name('demande.store');




























