<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Web";

Route::group([
    'as' => "web.",
    'namespace' => $namespace,
    'middleware' => ["web"]
], function () {
    Route::get('/', ['as' => 'home', 'uses' => 'HomeController']);
    Route::get('about', ['as' => 'about', 'uses' => 'AboutController']);
    Route::get('contact', ['as' => 'contact', 'uses' => 'ContactController@index']);
    Route::post('contact', ['uses' => 'ContactController@store']);

    Route::get('articles', ['as' => 'articles', 'uses' => 'ArticlesController']);

    Route::get('articles/featured', ['as' => 'featured', 'uses' => 'FeaturedController']);
    Route::get('articles/trending', ['as' => 'trending', 'uses' => 'TrendingController']);

    Route::get('articles/{id}', ['as' => 'articles.show', 'uses' => 'ArticleController']);
});
