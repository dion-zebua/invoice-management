<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Dashboard\IndexController;
use App\Http\Controllers\Dashboard\InvoiceController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\InvoiceDownloadController;
use App\Http\Controllers\InvoicePreviewController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::name('landing-page.')
    ->group(function () {
        Route::get('/', function () {
            return view('pages.landing-page.index', [
                'title' => 'Beranda',
            ]);
        })->name('index');

        Route::get('/tentang-kami', function () {
            return view('pages.landing-page.about', [
                'title' => 'Tentang Kami',
            ]);
        })->name('about');

        Route::get('/kebijakan', function () {
            return view('pages.landing-page.policy', [
                'title' => 'Kebijakan',
            ]);
        })->name('policy');

        Route::get('/kebijakan', function () {
            return view('pages.landing-page.policy', [
                'title' => 'Kebijakan',
            ]);
        })->name('policy');

        Route::get('/preview/{invoice:invoice_number}', [InvoicePreviewController::class, 'show'])
            ->name('invoice.preview');

        Route::get('/download/{invoice:invoice_number}', [InvoiceDownloadController::class, 'generate'])
            ->name('invoice.download');
    });


Route::name('auth.')
    ->group(function () {
        Route::get('/login', function () {
            return view('pages.auth.login', [
                'title' => 'Login',
            ]);
        })
            ->middleware('guest')
            ->name('login');

        Route::post('/login', [LoginController::class, 'store'])
            ->middleware('guest')
            ->name('login.store');

        Route::post('/logout', [LogoutController::class, 'destroy'])
            ->middleware('auth')
            ->name('logout.destroy');
    });



Route::name('dashboard.')
    ->prefix('dashboard')
    ->middleware('auth')
    ->group(function () {

        Route::get('/profile', function () {
            return view('pages.dashboard.profile', [
                'title' => 'Profil Pengguna',
                'profile' => Auth::user(),
            ]);
        })->name('profile');

        Route::get('/', [IndexController::class, 'index'])->name('index');



        Route::resource('user', UserController::class)
            ->middleware('role:admin')
            ->except(['update']);
        // User: Hanya Update
        Route::put('user/{user}', [UserController::class, 'update'])
            ->middleware('role:admin,user')
            ->name('user.update');



        Route::resource('product', ProductController::class)
            ->middleware('role:user')
            ->except(['index']);
        // Admin: Hanya Index
        Route::get('product', [ProductController::class, 'index'])
            ->middleware('role:user,admin')
            ->name('product.index');




        Route::resource('invoice', InvoiceController::class)
            ->middleware('role:user')
            ->except(['index']);
        // Admin: Hanya Index
        Route::get('invoice', [InvoiceController::class, 'index'])
            ->middleware('role:user,admin')
            ->name('invoice.index');

        // Route::resource('invoice-item', InvoiceItemController::class)->only(['create']);
    });
