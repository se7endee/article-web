<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Api";

Route::group(['as' => 'api.', 'namespace' => $namespace, 'middleware' => ['api'],], function () {
    Route::get('/', ['as' => 'health', 'uses' => 'SettingController@health']);

    include_once app_path('Laravel\Routes\Api\User\Auth.php');
    include_once app_path('Laravel\Routes\Api\Admin\Auth.php');

    Route::group(['namespace' => "User", 'prefix' => 'user', 'as' => 'user.', 'middleware' => ['api.auth:api,user']], function () {
        include_once app_path('Laravel\Routes\Api\User\Articles.php');
    });

    Route::group(['namespace' => "Admin",  'prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['api.auth:admin_api,admin']], function () {
        include_once app_path('Laravel\Routes\Api\Admin\Admins.php');
        include_once app_path('Laravel\Routes\Api\Admin\Users.php');

        Route::group(['namespace' => "Cms",   'prefix' => 'cms',  'as' => 'cms.',], function () {
            include_once app_path('Laravel\Routes\Api\Admin\Cms\About.php');
            include_once app_path('Laravel\Routes\Api\Admin\Cms\Contact.php');
            include_once app_path('Laravel\Routes\Api\Admin\Cms\FAQ.php');
            include_once app_path('Laravel\Routes\Api\Admin\Cms\Home.php');
        });
    });
});
