<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusinessController;
use App\Models\Business;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/businesses', [BusinessController::class, 'store'])
    ->name('businesses.store');

Route::get('/businesses/{business}/generate', [BusinessController::class, 'generateWebsite'])
    ->name('businesses.generate');

Route::get('/businesses/{business}/website', [BusinessController::class, 'showWebsite'])
    ->name('businesses.website');

Route::post('/businesses/{business}/update-website', [BusinessController::class, 'updateWebsite'])
    ->name('businesses.updateWebsite');

Route::get('/published/{business}', function (Business $business) {
    abort_if(empty($business->generated_html), 404);

    return response($business->generated_html)
        ->header('Content-Type', 'text/html');
})->name('businesses.publish');