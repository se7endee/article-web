<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'cms',
    'as' => 'cms.',
], function () {
    Route::get('about', ['as' => 'about', 'uses' => 'MainController@about']);
    Route::get('contact', ['as' => 'contact', 'uses' => 'MainController@contact']);
    Route::get('faq', ['as' => 'faq', 'uses' => 'MainController@faq']);
    Route::get('home', ['as' => 'home', 'uses' => 'MainController@home']);
});
