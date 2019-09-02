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

Auth::routes();

// Route::middleware('auth')->group(function(){
    // Route::get('/', function(){
    //     return redirect()->route('haul-monitor.index');
    // });
    Route::get('/', 'HomeController@dashboard');
    Route::get('/home', 'HomeController@index')->name('home');
    
    Route::resource('/unit', 'UnitController');
    
    Route::resource('/disposal', 'DisposalController');
    Route::post('/disposal/{disposal}/sync', 'DisposalController@sync')->name('disposal.sync');
    
    Route::resource('/area', 'AreaController');
    
    Route::get('/haul-monitor/_index', 'HaulController@getDatatable');
    Route::get('/haul-monitor/_aggr', 'HaulController@getAggr');
    Route::resource('/haul-monitor', 'HaulController');
    
    Route::get('/report/hourly', 'ReportController@hourly')->name('report.record-hourly');
    Route::get('/report/hourly/detail', 'ReportController@hourlyDetail');
    Route::get('/report/timesheet', 'ReportController@timesheet')->name('report.time-sheet');
    Route::resource('jam-kerja', 'ShiftController');
// });