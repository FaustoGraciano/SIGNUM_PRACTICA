<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/

Route::get('/', function () {
    return redirect('/login');
});

// Auth
Route::get('login', 'Auth\AuthController@getLogin');
Route::post('login', 'Auth\AuthController@postLogin');
Route::get('logout', 'Auth\AuthController@getLogout');

// Rutas protegidas
Route::group(['middleware' => 'auth'], function () {
    Route::resource('usuarios', 'UsuarioController', ['except' => ['show']]);
    Route::resource('eventos', 'EventoController', ['only' => ['index', 'create', 'store']]);
});