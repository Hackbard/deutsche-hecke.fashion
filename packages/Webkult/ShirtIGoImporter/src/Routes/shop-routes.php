<?php

use Illuminate\Support\Facades\Route;
use Webkult\ShirtIGoImporter\Http\Controllers\Shop\ShirtIGoImporterController;

Route::group(['middleware' => ['web', 'theme', 'locale', 'currency'], 'prefix' => 'shirtigoimporter'], function () {
    Route::get('', [ShirtIGoImporterController::class, 'index'])->name('shop.shirtigoimporter.index');
});