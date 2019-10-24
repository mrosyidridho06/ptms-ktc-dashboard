<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/unit-models', 'UnitModelController@indexAPI');
Route::get('/unit-brands', 'UnitBrandController@indexAPI');
Route::get('/unit-houlers', 'UnitHoulerController@indexAPI');
Route::get('/unit-loaders', 'UnitLoaderController@indexAPI');
Route::get('/front-loadings', 'FrontLoadingController@indexAPI');
Route::get('/persons', 'PersonController@index');
Route::get('/setup-units', 'SetupUnitController@index');
Route::patch('/haul-monitors', 'HaulController@updateAPI');