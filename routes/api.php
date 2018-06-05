<?php
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Auth
    Route::post('register', 'Api\AuthController@register');
    Route::post('login', 'Api\AuthController@login');

    // Public
    Route::get('posts', 'Api\PostController@index');
    Route::get('posts/{post}', 'Api\PostController@show');
    Route::get('posts/{post}/comments', 'Api\CommentController@index');

    // Protected
    Route::middleware('auth:api')->group(function () {
        Route::get('user', 'Api\AuthController@user');
        Route::post('logout', 'Api\AuthController@logout');

        Route::post('posts', 'Api\PostController@store');
        Route::put('posts/{post}', 'Api\PostController@update');
        Route::delete('posts/{post}', 'Api\PostController@destroy');

        Route::post('posts/{post}/comments', 'Api\CommentController@store');
        Route::delete('posts/{post}/comments/{comment}', 'Api\CommentController@destroy');
    });
});
