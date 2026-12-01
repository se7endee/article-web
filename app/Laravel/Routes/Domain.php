<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Web";

Route::group([
    'as' => "domain.",
    'namespace' => $namespace,
    'middleware' => ["web"]
], function () {
    Route::get('{domain}', ['as' => 'home', 'uses' => 'HomeController']);
    Route::get('{domain}/about', ['as' => 'about', 'uses' => 'AboutController']);
    Route::get('{domain}/contact', ['as' => 'contact', 'uses' => 'ContactController@index']);
    Route::post('{domain}/contact', ['uses' => 'ContactController@store']);

    Route::get('{domain}/articles', ['as' => 'articles', 'uses' => 'ArticlesController']);

    Route::get('{domain}/articles/featured', ['as' => 'featured', 'uses' => 'FeaturedController']);
    Route::get('{domain}/articles/trending', ['as' => 'trending', 'uses' => 'TrendingController']);

    Route::get('{domain}/articles/{id}', ['as' => 'articles.show', 'uses' => 'ArticleController']);
});
