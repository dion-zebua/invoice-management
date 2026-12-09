<?php

use Illuminate\Support\Facades\Route;

Route::prefix('')
    ->name('landing-page.')
    ->group(function () {
        Route::get('/', function () {
            return view('landing-page.index', [
                'title' => 'Beranda',
            ]);
        })->name('index');

        Route::get('/tentang-kami', function () {
            return view('landing-page.about', [
                'title' => 'Tentang Kami',
            ]);
        })->name('about');

        Route::get('/kebijakan', function () {
            return view('landing-page.policy', [
                'title' => 'Kebijakan',
            ]);
        })->name('policy');

        Route::get('/login', function () {
            return view('landing-page.login', [
                'title' => 'Login',
            ]);
        })->name('login');
    });
