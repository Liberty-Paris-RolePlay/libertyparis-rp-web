<?php

use Azuriom\Plugin\ContactForm\Controllers\Admin\HomeController;
use Azuriom\Plugin\ContactForm\Controllers\Admin\SettingsController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your plugin. These
| routes are loaded by the RouteServiceProvider of your plugin within
| a group which contains the "web" middleware group and your plugin name
| as prefix. Now create something great!
|
*/



Route::middleware('can:contactforms.contactforms')->group(function () {

    Route::get('/home', [HomeController::class, 'home'])->name('home');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/save', [SettingsController::class, 'save'])->name('settings.save');

});
