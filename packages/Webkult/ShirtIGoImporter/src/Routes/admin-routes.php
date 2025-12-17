<?php

use Illuminate\Support\Facades\Route;
use Webkult\ShirtIGoImporter\Http\Controllers\Admin\ShirtIGoImporterController;

Route::group(['middleware' => ['web', 'admin'], 'prefix' => 'admin/shirtigoimporter'], function () {
    Route::controller(ShirtIGoImporterController::class)->group(function () {
        Route::get('', 'index')->name('admin.shirtigoimporter.index');
    });
});