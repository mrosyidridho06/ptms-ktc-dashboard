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

Route::middleware('auth')->group(function(){
    // Route::get('/', function(){
    //     return redirect()->route('haul-monitor.index');
    // });
    Route::get('/', 'HomeController@dashboard')->name('home');
    // Route::get('/home', 'HomeController@index')->name('home');
    
    Route::resource('/unit', 'UnitController');
    
    Route::resource('/disposal', 'DisposalController');
    Route::post('/disposal/{disposal}/sync', 'DisposalController@sync')->name('disposal.sync');
    
    Route::resource('/area', 'AreaController');
    
    Route::prefix('/haul-monitor')->group(function(){
        Route::get('/_index', 'HaulController@getDatatable');
        Route::get('/_aggr', 'HaulController@getAggr');
        Route::get('/', 'HaulController@index')->name('haul-monitor.index');
        Route::get('/{disposal}', 'HaulController@monitor')->name('haul-monitor.monitor');
        Route::get('/{disposal}/setup', 'HaulController@setup')->name('haul-monitor.setup');

        // Route::resource('/haul-monitor', 'HaulController');
    });
    
    Route::get('/report/hourly', 'ReportController@hourly')->name('report.record-hourly');
    Route::get('/report/hourly/detail', 'ReportController@hourlyDetail');
    Route::get('/report/timesheet', 'ReportController@timesheet')->name('report.time-sheet');
    Route::get('/report/productivity-problem', 'ReportController@productivityProblem')->name('report.productivity-problem');
    Route::resource('jam-kerja', 'ShiftController');
});
