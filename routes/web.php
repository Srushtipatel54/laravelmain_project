<?php

Route::get('/', function () {
    return view('welcome');
//    return redirect('admin/login');
});
Route::get('/home', 'HomeController@index')->name('home');

// Authentication Routes...
$this->get('login', 'Auth\LoginController@showLoginForm')->name('login');
$this->post('login', 'Auth\LoginController@login');
$this->post('logout', 'Auth\LoginController@logout')->name('logout');

// Registration Routes...
$this->get('register', 'Auth\RegisterController@showRegistrationForm')->name('register');
$this->post('register', 'Auth\RegisterController@register');

// Password Reset Routes...
$this->get('password/reset', 'Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
$this->post('password/email', 'Auth\ForgotPasswordController@sendResetLinkEmail');
$this->get('password/reset/{token}', 'Auth\ResetPasswordController@showResetForm');
$this->post('password/reset', 'Auth\ResetPasswordController@reset');


Route::group(['prefix' => 'admin'], function () {

// Authentication Routes...
    $this->get('login', 'Admin\Auth\LoginController@showLoginForm');
    $this->post('login', 'Admin\Auth\LoginController@login');

// Registration Routes...
    $this->get('register', 'Admin\Auth\RegisterController@showRegistrationForm');
    $this->post('register', 'Admin\Auth\RegisterController@register');

//    Password Reset Routes...
    $this->post('password/email', 'Admin\Auth\ForgotPasswordController@sendResetLinkEmail');
    $this->get('password/reset/{token}', 'Admin\Auth\ResetPasswordController@showResetForm');
    $this->post('password/reset', 'Admin\Auth\ResetPasswordController@reset');

    Route::group(['middleware' => ['auth']], function () {

        //logout
        Route::get('logout', 'Admin\Auth\LoginController@logout');

        //change password
        Route::get('change_password', function () {
            return view('admin.auth.update_password');
        });

        Route::group(['prefix' => 'roles'], function () {
        Route::get('/', 'Admin\RolesController@index');
        Route::get('/create', 'Admin\RolesController@create');
        Route::post('store', 'Admin\RolesController@store');
        Route::get('/edit/{id?}', 'Admin\RolesController@edit');
        Route::post('/update/{id?}', 'Admin\RolesController@update');
        Route::get('/destroy/{id?}', 'Admin\RolesController@destroy');
        Route::get('/give_permission/{id?}', 'Admin\RolesController@give_permission');
        Route::post('store_permission/{id?}', 'Admin\RolesController@store_permission');
        });
        Route::group(['prefix' => 'users'], function () {
        Route::get('/', 'Admin\UsersController@index');
        Route::get('create', 'Admin\UsersController@create');
        Route::post('/store', 'Admin\UsersController@store');
        Route::get('/edit/{id?}', 'Admin\UsersController@edit');
        Route::post('update/{id?}', 'Admin\UsersController@update');
        Route::get('/destroy/{id?}', 'Admin\UsersController@destroy');
        });
		
        Route::group(['prefix' => 'products'], function () {
            Route::get('/', 'Admin\ProductsController@index');
            Route::get('create', 'Admin\ProductsController@create');
            Route::post('/store', 'Admin\ProductsController@store');
            Route::get('/edit/{id?}', 'Admin\ProductsController@edit');
            Route::post('update/{id?}', 'Admin\ProductsController@update');
            Route::get('/destroy/{id?}', 'Admin\ProductsController@destroy');
            Route::get('/currency', 'Admin\ProductsController@currency');
            });
            

		
		Route::group(['prefix' => 'companies'], function () {
		Route::get('/', 'Admin\CompaniesController@listCompanies');  
        Route::get('create', 'Admin\CompaniesController@create');
        Route::post('/store', 'Admin\CompaniesController@store');
		Route::get('/edit/{id?}', 'Admin\CompaniesController@edit');
		Route::post('update/{id?}', 'Admin\CompaniesController@update');					
		Route::get('/destroy/{id?}', 'Admin\CompaniesController@destroy');
        });
		
		
		
		Route::group(['prefix' => 'employees'], function () {
		Route::get('/', 'Admin\EmployeesController@listEmployee');  
        Route::get('create', 'Admin\EmployeesController@create');
        Route::post('/store', 'Admin\EmployeesController@store');
		Route::get('/edit/{id?}', 'Admin\EmployeesController@edit');
		Route::post('update/{id?}', 'Admin\EmployeesController@update');					
		Route::get('/destroy/{id?}', 'Admin\EmployeesController@destroy');
        });
		
		Route::group(['prefix' => 'holidays'], function () {
		Route::get('/', 'Admin\HolidaysController@listHolidays');  
        Route::get('create', 'Admin\HolidaysController@create');
        Route::post('/store', 'Admin\HolidaysController@store');
		Route::get('/edit/{id?}', 'Admin\HolidaysController@edit');
		Route::post('update/{id?}', 'Admin\HolidaysController@update');					
		Route::get('/destroy/{id?}', 'Admin\HolidaysController@destroy');
        });
		
		Route::group(['prefix' => 'sops'], function () {
		Route::get('/', 'Admin\SopsController@listsops');  
        Route::get('create', 'Admin\SopsController@create');
        Route::post('/store', 'Admin\SopsController@store');
		Route::get('/edit/{id?}', 'Admin\SopsController@edit');
		Route::post('update/{id?}', 'Admin\SopsController@update');					
		Route::get('/destroy/{id?}', 'Admin\SopsController@destroy');
        });
		
		Route::group(['prefix' => 'sopcontent'], function () {
		Route::get('/{id?}', 'Admin\SopcontentsController@listsopcontent');  
        Route::get('create/{id?}', 'Admin\SopcontentsController@create');
        Route::post('/store/{id?}', 'Admin\SopcontentsController@store');
		Route::get('/edit/{id?}', 'Admin\SopcontentsController@edit');
		Route::post('update/{id?}', 'Admin\SopcontentsController@update');					
		Route::get('/destroy/{id?}', 'Admin\SopcontentsController@destroy');
        });
		
		Route::group(['prefix' => 'generatesop'], function () {
        Route::get('/{id?}', 'Admin\GenerateSopsController@listgeneratesop');
		Route::get('/viewgeneratesop/{id?}', 'Admin\GenerateSopsController@viewgeneratesop');     		
        });
		
		Route::group(['prefix' => 'annaxtures'], function () {
		Route::get('/{id?}', 'Admin\AnnaxturesController@listannaxtures');  
        Route::get('create/{id?}', 'Admin\AnnaxturesController@create');
        Route::post('/store/{id?}', 'Admin\AnnaxturesController@store');
		Route::get('/edit/{id?}', 'Admin\AnnaxturesController@edit');
		Route::post('update/{id?}', 'Admin\AnnaxturesController@update');					
		Route::get('/destroy/{id?}', 'Admin\AnnaxturesController@destroy');
        });

    });
});
Auth::routes();
Route::get('show_charts','Admin\ReportsController@showCharts');
Route::get('/home', 'HomeController@index')->name('home');