<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Signup Routes
|--------------------------------------------------------------------------
|
| Hier definiëren we de routes voor de Signup package.
|
*/

Route::middleware(['web', 'auth:staff'])->prefix(config('manta-signup.route_prefix'))
    ->name('signup.')
    ->group(function () {
        Route::get("/", \Darvis\MantaSignup\Livewire\SignupList::class)->name('list');
        Route::get("/toevoegen", \Darvis\MantaSignup\Livewire\SignupCreate::class)->name('create');
        Route::get("/aanpassen/{signup}", \Darvis\MantaSignup\Livewire\SignupUpdate::class)->name('update');
        Route::get("/lezen/{signup}", \Darvis\MantaSignup\Livewire\SignupRead::class)->name('read');
        Route::get("/bestanden/{signup}", \Darvis\MantaSignup\Livewire\SignupUpload::class)->name('upload');
        Route::get("/instellingen", \Darvis\MantaSignup\Livewire\SignupSettings::class)->name('settings');
    });
