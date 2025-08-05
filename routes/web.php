<?php

use App\Http\Controllers\ExampleController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/about', 'about')->name('about');

Route::get('/product/{id}', fn (int $id) => "Product ID: {$id}")->whereNumber('id')->name('product.show');

Route::get(
    '{lang}/product/{id}/review/{reviewId}',
    fn (string $lang, int $id, int $reviewId) =>
        "<h1>Language: {$lang}, Product ID: {$id}, Review ID: {$reviewId}</h1>"
)->whereNumber(['id', 'reviewId'])->whereIn('lang', ['en', 'fr', 'de'])
 ->name('product.review.show');

Route::get(
    '/product/{category?}',
    fn (string $category = 'all') => "<h1>Product Category: {$category}</h1>"
)->whereAlpha('category')
 ->name('product.category.show');

Route::get('/user/profile', function(){})->name('user.profile');

Route::permanentRedirect('/current-user', '/user/profile');

Route::prefix('/admin')->name('admin.')->group(function () {
    Route::get('/user', ExampleController::class)->name('user');
});
