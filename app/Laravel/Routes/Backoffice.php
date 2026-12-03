<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Backoffice";

Route::group([
    'as' => "backoffice.",
    'namespace' => $namespace,
    'prefix' => "admin",
    'middleware' => ["web"]
], function () {
    include_once app_path('Laravel/Routes/Backoffice/Auth.php');

    Route::group([
        'middleware' => ["backoffice.auth"]
    ], function () {
        Route::get('/', ['as' => 'dashboard', 'uses' => 'DashboardController']);

        Route::post('logout', ['as' => 'logout', 'uses' => 'AuthenticationController@logout']);

        include_once app_path('Laravel/Routes/Backoffice/AdminAccountManagement.php');
        include_once app_path('Laravel/Routes/Backoffice/UserAccountManagement.php');
        include_once app_path('Laravel/Routes/Backoffice/ArticleManagement.php');

        Route::group([
            'namespace' => "Cms",
            'prefix' => 'cms',
            'as' => 'cms.',
        ], function () {
            include_once app_path('Laravel/Routes/Backoffice/Cms/About.php');
            include_once app_path('Laravel/Routes/Backoffice/Cms/Contact.php');
            include_once app_path('Laravel/Routes/Backoffice/Cms/FAQ.php');
            include_once app_path('Laravel/Routes/Backoffice/Cms/Home.php');
        });
    });
});
