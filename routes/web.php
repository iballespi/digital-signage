<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ScreenController;
use App\Http\Controllers\Admin\SlideController;

Route::get('/', function () {
    return redirect()->route('admin.screens.index');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('screens', ScreenController::class);
    Route::post('screens/{screen}/toggle-block', [ScreenController::class, 'toggleBlock'])->name('screens.toggle-block');
    Route::resource('slides', SlideController::class);
    Route::post('slides/{slide}/toggle-pin', [SlideController::class, 'togglePin'])->name('slides.toggle-pin');
});

// Route for the actual signage display (frontend M09/M07)
Route::get('/display/{screen}', function (\App\Models\Screen $screen) {
    return view('display.index', compact('screen'));
})->name('display.show');
