<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', 'App\\Http\\Controllers\\GameController@index');

// Replaces Laravel 5.2's Route::auth() (password reset dropped: no mail in the demo).
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/home', 'App\\Http\\Controllers\\GameController@index');
Route::get('/store', 'App\\Http\\Controllers\\GameController@store');

Route::get('/managegame', [
 'uses' => 'App\\Http\\Controllers\\GameController@manageGame',
 'middleware' => 'roles',
 'roles' => ['admin']
]);

Route::get('/newgame', [
    'uses' => 'App\\Http\\Controllers\\GameController@newGame',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::post('/insertgame', [
    'uses' => 'App\\Http\\Controllers\\GameController@insert',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::get('/updategameview/{id}', [
    'uses' => 'App\\Http\\Controllers\\GameController@updateView',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::post('/updategame', [
    'uses' => 'App\\Http\\Controllers\\GameController@updateGame',
    'middleware' => 'roles',
    'roles' => ['admin']
]);
Route::get('/deletegame/{id}',[
    'uses' => 'App\\Http\\Controllers\\GameController@delete',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::get('/detail/{id}',[
    'uses' => 'App\\Http\\Controllers\\GameController@detail',
    'middleware' => 'roles',
    'roles' => ['admin','member']
]);

Route::get('/cart', [
    'uses' => 'App\\Http\\Controllers\\CartController@index',
    'middleware' => 'roles',
    'roles' => ['admin','member']
]);

Route::post('/cart', [
    'uses' => 'App\\Http\\Controllers\\CartController@insert',
    'middleware' => 'roles',
    'roles' => ['admin','member']
]);

Route::delete('/cart/{id}',[
    'uses' => 'App\\Http\\Controllers\\CartController@delete',
    'middleware' => 'roles',
    'roles' => ['admin','member']
]);

Route::get('/transaction', [
    'uses' => 'App\\Http\\Controllers\\TransactionController@index',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::get('/transaction/detail/{id}', [
    'uses' => 'App\\Http\\Controllers\\TransactionController@detail',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::post('/transaction', [
    'uses' => 'App\\Http\\Controllers\\TransactionController@insert',
    'middleware' => 'roles',
    'roles' => ['admin','member']
]);

Route::get('/transaction/delete/{id}',[
    'uses' => 'App\\Http\\Controllers\\TransactionController@delete',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::get('/myGame',[
    'uses' => 'App\\Http\\Controllers\\TransactionController@myGame',
    'middleware' => 'roles',
    'roles' => ['admin','member']
]);

Route::get('/managegenre', [
    'uses' => 'App\\Http\\Controllers\\GenreController@manageGenre',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::get('/newgenre', [
    'uses' => 'App\\Http\\Controllers\\GenreController@newGenre',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::post('/insertgenre', [
    'uses' => 'App\\Http\\Controllers\\GenreController@insert',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::get('/updategenreview/{id}', [
    'uses' => 'App\\Http\\Controllers\\GenreController@updateView',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::post('/updategenre/{id}', [
    'uses' => 'App\\Http\\Controllers\\GenreController@updateGenre',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::get('/delete/{id}', [
    'uses' => 'App\\Http\\Controllers\\GenreController@delete',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::get('/profile', [
    'uses' => 'App\\Http\\Controllers\\UserController@profile',
    'middleware' => 'roles',
    'roles' => ['admin','member']
]);

Route::post('editprofile',[
    'uses' => 'App\\Http\\Controllers\\UserController@editProfile',
    'middleware' => 'roles',
    'roles' => ['admin','member']
]);

Route::get('/manageuser',[
    'uses' => 'App\\Http\\Controllers\\UserController@index',
    'middleware' => 'roles',
    'roles' => ['admin']
    ])
;
Route::get('/newuser',[
    'uses' => 'App\\Http\\Controllers\\UserController@newuser',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::post('/insertUser',[
    'uses' => 'App\\Http\\Controllers\\UserController@insert',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::get('/deleteUser/{id}',[
    'uses' => 'App\\Http\\Controllers\\UserController@delete',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::get('/editUser/{id}',[
    'uses' => 'App\\Http\\Controllers\\UserController@viewUpdate',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::post('/updateUser',[
    'uses' => 'App\\Http\\Controllers\\UserController@update',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

Route::post('/assignRole',[
    'uses' => 'App\\Http\\Controllers\\UserController@changeRole',
    'middleware' => 'roles',
    'roles' => ['admin']
]);

// Rating was disabled by the original authors (GameController@addRate is commented out).
// Route::post('/addRate',[
//     'uses' => 'App\\Http\\Controllers\\GameController@addRate',
//     'middleware' => 'roles',
//     'roles' => ['admin','member']
// ]);
