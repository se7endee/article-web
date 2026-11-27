<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Portal";

Route::group([
    'as' => "portal.",
    'namespace' => $namespace,
    'prefix' => "user",
    'middleware' => ["web"]
], function () {
    include_once app_path('Laravel/Routes/Portal/Auth.php');

    Route::group([
        'middleware' => ["portal.auth"]
    ], function () {
        Route::get('/', ['as' => 'dashboard', 'uses' => 'DashboardController']);

        Route::post('logout', ['as' => 'logout', 'uses' => 'AuthenticationController@logout']);

        include_once app_path('Laravel/Routes/Portal/ProfileAccountManagement.php');
        include_once app_path('Laravel/Routes/Portal/Cms/About.php');
        include_once app_path('Laravel/Routes/Portal/Cms/Contact.php');
        include_once app_path('Laravel/Routes/Portal/Cms/FAQ.php');
        include_once app_path('Laravel/Routes/Portal/Cms/Home.php');
        include_once app_path('Laravel/Routes/Portal/Cms/Article.php');
    });
});
