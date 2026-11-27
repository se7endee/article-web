<?php

use Illuminate\Support\Facades\Route;

$namespace = "Cms";

Route::group([
    'namespace' => $namespace,
    'prefix' => 'cms',
    'as' => 'cms.',
], function () {
    Route::get('faq', ['as' => 'faq', 'uses' => 'FaqController@index']);
    Route::get('faq/create', ['as' => 'faq.create', 'uses' => 'FaqController@create']);
    Route::post('faq/create', ['uses' => 'FaqController@store']);
    Route::get('faq/{id}', ['as' => 'faq.edit', 'uses' => 'FaqController@edit']);
    Route::post('faq/{id}', ['uses' => 'FaqController@update']);
    Route::delete('faq/{id}', ['uses' => 'FaqController@destroy']);
});
