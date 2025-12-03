<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| LANDING + LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect('/splash'));
Route::view('/splash', 'splash');

Route::middleware(['auth'])->get('/dashboard', fn() => view('dashboard'))->name('dashboard');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.perform');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| DASHBOARD ROLE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
Route::middleware(['auth', 'role:guru'])->get('/guru', [GuruController::class, 'index'])->name('guru.dashboard');
Route::middleware(['auth', 'role:user'])->get('/user', [UserController::class, 'index'])->name('user.dashboard');


/*
|--------------------------------------------------------------------------
| UMUM (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // daftar materi
    Route::get('/materi', [MateriController::class, 'index'])->name('materi');

    // Kategori umum
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/photo', [ProfileController::class, 'destroy'])->name('profile.photo.destroy');

    // SHOW MATERI utama (tidak bentrok)
    Route::get('/materi/show/{id}', [MateriController::class, 'show'])->name('materi.show');

    // Start materi (fitur catat akses + notifikasi)
    Route::get('/materi/start/{id}', [MateriController::class, 'start'])->name('materi.start');
});


/*
|--------------------------------------------------------------------------
| COURSE & CERTIFICATE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->get('/materi/{id}/generate-certificate', [CertificateController::class, 'generateCertificate'])
    ->name('generate.certificate');

Route::resource('courses', CourseController::class);


/*
|--------------------------------------------------------------------------
| USER - MATERI AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:user'])
    ->prefix('user/materi')
    ->name('user.materi.')
    ->group(function () {

        // daftar semua materi
        Route::get('/', [MateriController::class, 'allMaterials'])->name('index');

        // kategori versi user
        Route::get('/kategori/{kategori}', [MateriController::class, 'showCategory'])->name('kategori');

        // result sertifikat
        Route::get('/{id}/result', [MateriController::class, 'result'])->name('result');

        // generate certificate
        Route::get('/{id}/generate-certificate', [MateriController::class, 'generateCertificate'])->name('generate');

        // show materi
        Route::get('/{id}', [MateriController::class, 'show'])->name('show');
});


/*
|--------------------------------------------------------------------------
| USER - KATEGORI AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        Route::get('/kategori', [UserController::class, 'kategori'])->name('kategori');
        Route::get('/kategori/{id}', [UserController::class, 'kategoriDetail'])->name('kategori.detail');
});


/*
|--------------------------------------------------------------------------
| GURU AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        Route::get('/dashboard', [GuruController::class, 'index'])->name('dashboard');

        Route::get('/profile', [GuruController::class, 'profile'])->name('profile');
        Route::put('/profile/update', [GuruController::class, 'updateProfile'])->name('profile.update');

        // list material guru
        Route::get('/materials', [GuruController::class, 'materials'])->name('materials');

        // create material
        Route::get('/material/create', [GuruController::class, 'createMaterial'])->name('create');
        Route::post('/material/store', [GuruController::class, 'storeMaterial'])->name('store');

        // soft delete
        Route::delete('/materials/{id}/soft-delete', [GuruController::class, 'softDelete'])->name('materials.softdelete');
        Route::delete('/materials/{id}/soft-delete', [GuruController::class, 'softDelete'])->name('softdelete');

        // trash
        Route::get('/materials/trash', [GuruController::class, 'trash'])->name('materials.trash');
        Route::get('/trash', [GuruController::class, 'trash'])->name('trash.index');

        // restore + force delete
        Route::post('/materials/{id}/restore', [GuruController::class, 'restore'])->name('materials.restore');
        Route::delete('/materials/{id}/force-delete', [GuruController::class, 'forceDelete'])->name('materials.forceDelete');

        // detail material guru
        Route::get('/materials/{id}', [GuruController::class, 'showMaterial'])->name('materials.show');

        // delete biasa
        Route::delete('/materials/{id}/destroy', [GuruController::class, 'destroy'])->name('destroy');

        // notifikasi + starred
        Route::get('/notifications', [GuruController::class, 'notifications'])->name('notifications');
        Route::get('/starred', [GuruController::class, 'starred'])->name('starred');

        Route::post('/materials/{material}/toggle-star', [GuruController::class, 'toggleStar'])->name('materials.toggleStar');
});


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        // guru
        Route::get('/dataguru', [AdminController::class, 'teachers'])->name('dataguru.index');
        Route::get('/dataguru/create', [AdminController::class, 'createTeacher'])->name('dataguru.create');
        Route::post('/dataguru', [AdminController::class, 'storeTeacher'])->name('dataguru.store');
        Route::get('/dataguru/{id}/edit', [AdminController::class, 'editTeacher'])->name('dataguru.edit');
        Route::put('/dataguru/{id}', [AdminController::class, 'updateTeacher'])->name('dataguru.update');
        Route::delete('/dataguru/{id}', [AdminController::class, 'destroyTeacher'])->name('dataguru.destroy');

        // user
        Route::get('/datauser', [AdminController::class, 'students'])->name('datauser.index');
        Route::delete('/datauser/{id}', [AdminController::class, 'destroyStudent'])->name('datauser.destroy');

        // ekslusif
        Route::get('/ekslusif', [AdminController::class, 'subscribers'])->name('ekslusif.index');

        // materials
        Route::get('/materials', [AdminController::class, 'materials'])->name('materials.index');
        Route::get('/materials/{id}', [AdminController::class, 'materiShow'])->name('materials.show');
        Route::delete('/materials/{id}', [AdminController::class, 'materiDestroy'])->name('materials.destroy');

        // profile admin
        Route::get('/profile/edit', [AdminController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profile/update', [AdminController::class, 'updateProfile'])->name('profile.update');
});


/*
|--------------------------------------------------------------------------
| MATERI UMUM (PER KATEGORI)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->get('/materials', [MateriController::class, 'allMaterials'])->name('materials');
Route::middleware(['auth'])->get('/materi/kategori/{kategori}', [MateriController::class, 'showCategory'])->name('materi.category');


/*
|--------------------------------------------------------------------------
| LANGGANAN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/my-purchase', [PurchaseController::class, 'index'])->name('my.purchase');
    Route::post('/subscription/start', [PurchaseController::class, 'startSubscription'])->name('subscription.start');
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
    Route::get('/payment/gateway/{subscription}', [PaymentController::class, 'gateway'])->name('payment.gateway');
});
