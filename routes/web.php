<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::post('transports/reservation', 'TransportController@reservation')->name('transports.reservation');
Route::post('locations/reservation', 'LocationController@reservation')->name('locations.reservation');
Route::get('clients/search', 'ClientController@search')->name('clients.search');

Route::group(['middleware' => 'auth'], function()
{
    Route::middleware(['role:Super administrateur|Administrateur'])->group(function () {
        Route::get('journal','LogController@index')->name('journal.index');
        Route::get('journal/{id}','LogController@show')->name('journal.show');
        Route::get('tarification','TarificationController@index')->name('tarification.index');
        Route::post('tarification','TarificationController@create')->name('tarification.create');
        Route::get('agents/{id}/pass','UserController@editPassword')->name('agents.pass');
        Route::post('agents/{id}/pass','UserController@updatePass')->name('agents.updatePass');
        Route::get('vehicules/{id}/journal','VehiculeController@journal')->name('vehicules.journal');
        Route::get('transports/{id}/journal','TransportController@journal')->name('transports.journal');
        Route::get('locations/{id}/journal','LocationController@journal')->name('locations.journal');
        Route::get('clients/{id}/journal','ClientController@journal')->name('clients.journal');


        Route::resources([
            'agents' => 'UserController'
        ]);
    });

    Route::middleware(['role:Super administrateur|Administrateur|Agent'])->group(function () {
        Route::get('transports/confirmer','TransportController@confirmer')->name('transports.confirmer');
        Route::get('locations/confirmer','LocationController@confirmer')->name('locations.confirmer');
        Route::resources([
            'vehicules' => 'VehiculeController',
            'trajets' => 'TrajetController',
            'transports' => 'TransportController',
            'clients' => 'ClientController',
            'locations' => 'LocationController',
        ]);
    });
});

Route::view('test','bilan.index');
Auth::routes();

// Authentication Routes...
/*$this->get('login', 'Auth\LoginController@showLoginForm')->name('login');
$this->post('login', 'Auth\LoginController@login');
$this->post('logout', 'Auth\LoginController@logout')->name('logout');

// Registration Routes...
$this->get('register', 'Auth\RegisterController@showRegistrationForm')->name('register')->middleware('auth');
$this->post('register', 'Auth\RegisterController@register')->middleware('auth');

// Password Reset Routes...
$this->get('password/reset', 'Auth\ForgotPasswordController@showLinkRequestForm');
$this->post('password/email', 'Auth\ForgotPasswordController@sendResetLinkEmail');
$this->get('password/reset/{token}', 'Auth\ResetPasswordController@showResetForm');
$this->post('password/reset', 'Auth\ResetPasswordController@reset');*/

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/bilan', 'HomeController@bilan')->name('bilan');
Route::get('/config/lieu', 'HomeController@configLocation')->name('config.lieu');
Route::post('/config/lieu/save', 'HomeController@configLocationSave')->name('config.lieu_save');
Route::get('/config/acceuil', 'HomeController@configMainPage')->name('config.acceuil');

Route::prefix('{lang?}')->middleware('locale')->group(function() {
    Route::get('/', 'MainController@index')->name('mainpage');
});