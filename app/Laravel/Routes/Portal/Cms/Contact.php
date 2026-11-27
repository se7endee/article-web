<?php

use Illuminate\Support\Facades\Route;

$namespace = "Cms";

Route::group([
    'namespace' => $namespace,
    'prefix' => 'cms',
    'as' => 'cms.',
], function () {
    Route::get('contact', ['as' => 'contact', 'uses' => 'ContactController@index']);
    Route::get('contact/create', ['as' => 'contact.create', 'uses' => 'ContactController@create']);
    Route::post('contact/create', ['uses' => 'ContactController@store']);
    Route::get('contact/{id}', ['as' => 'contact.edit', 'uses' => 'ContactController@edit']);
    Route::post('contact/{id}', ['uses' => 'ContactController@update']);
    Route::delete('contact/{id}', ['uses' => 'ContactController@destroy']);
});
