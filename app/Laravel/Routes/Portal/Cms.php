<?php

use Illuminate\Support\Facades\Route;

$namespace = "Cms";

Route::group([
    'namespace' => $namespace,
    'prefix' => 'cms',
    'as' => 'cms.',
], function () {
    Route::get('about', ['as' => 'about', 'uses' => 'AboutController@index']);
    Route::get('about/create', ['as' => 'about.create', 'uses' => 'AboutController@create']);
    Route::post('about/create', ['uses' => 'AboutController@store']);
    Route::get('about/{id}', ['as' => 'about.edit', 'uses' => 'AboutController@edit']);
    Route::post('about/{id}', ['uses' => 'AboutController@update']);
    Route::delete('about/{id}', ['uses' => 'AboutController@destroy']);

    Route::get('contact', ['as' => 'contact', 'uses' => 'ContactController@index']);
    Route::get('contact/create', ['as' => 'contact.create', 'uses' => 'ContactController@create']);
    Route::post('contact/create', ['uses' => 'ContactController@store']);
    Route::get('contact/{id}', ['as' => 'contact.edit', 'uses' => 'ContactController@edit']);
    Route::post('contact/{id}', ['uses' => 'ContactController@update']);
    Route::delete('contact/{id}', ['uses' => 'ContactController@destroy']);

    Route::get('faq', ['as' => 'faq', 'uses' => 'FaqController@index']);
    Route::get('faq/create', ['as' => 'faq.create', 'uses' => 'FaqController@create']);
    Route::post('faq/create', ['uses' => 'FaqController@store']);
    Route::get('faq/{id}', ['as' => 'faq.edit', 'uses' => 'FaqController@edit']);
    Route::post('faq/{id}', ['uses' => 'FaqController@update']);
    Route::delete('faq/{id}', ['uses' => 'FaqController@destroy']);

    Route::get('home', ['as' => 'home', 'uses' => 'HomeController@index']);
    Route::get('home/create', ['as' => 'home.create', 'uses' => 'HomeController@create']);
    Route::post('home/create', ['uses' => 'HomeController@store']);
    Route::get('home/{id}', ['as' => 'home.edit', 'uses' => 'HomeController@edit']);
    Route::post('home/{id}', ['uses' => 'HomeController@update']);
    Route::delete('home/{id}', ['uses' => 'HomeController@destroy']);
});
