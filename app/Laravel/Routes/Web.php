<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Web";

Route::group([
    'as' => "web.",
    'namespace' => $namespace,
    'middleware' => ["web"]
], function () {
    Route::get('/', ['as' => 'home', 'uses' => 'MainController@index']);
    Route::get('about', ['as' => 'about', 'uses' => 'MainController@about']);
    Route::get('contact', ['as' => 'contact', 'uses' => 'MainController@contact']);

    Route::get('articles', ['as' => 'articles', 'uses' => 'MainController@articles']);
    Route::get('article', ['as' => 'article', 'uses' => 'MainController@article']);

    Route::get('articles/featured', ['as' => 'featured', 'uses' => 'MainController@featured']);
    Route::get('articles/trending', ['as' => 'trending', 'uses' => 'MainController@trending']);
});
