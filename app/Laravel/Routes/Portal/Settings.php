<?php

use Illuminate\Support\Facades\Route;

$namespace = "Settings";

Route::group([
    'namespace' => $namespace,
    'prefix' => 'settings',
    'as' => 'settings.',
], function () {
    Route::redirect('/', 'settings/profile');

    Route::get('profile', ['as' => 'profile', 'uses' => 'ProfileController@edit']);
    Route::post('profile', ['uses' => 'ProfileController@update']);

    Route::get('domain', ['as' => 'domain', 'uses' => 'DomainController@edit']);
    Route::post('domain', ['uses' => 'DomainController@update']);

    Route::get('security', ['as' => 'security', 'uses' => 'SecurityController@edit']);
    Route::post('security', ['uses' => 'SecurityController@update']);
});
