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
    Route::get('/', 'HomeController@dashboard')->name('home');
    
    Route::resource('/unit', 'UnitController');
    
    Route::resource('/disposal', 'DisposalController');
    Route::post('/disposal/{disposal}/sync', 'DisposalController@sync')->name('disposal.sync');

    Route::get('/front-loading', 'FrontLoadingController@index')->name('front-loading.index');
    Route::post('/front-loading', 'FrontLoadingController@store');
    Route::patch('/front-loading/{frontLoading}', 'FrontLoadingController@update');
    Route::delete('/front-loading/{frontLoading}', 'FrontLoadingController@destroy');
    
    Route::resource('/area', 'AreaController');
    
    Route::prefix('/haul-monitor')->group(function(){
        Route::get('/_index', 'HaulController@getDatatable');
        Route::get('/_aggr', 'HaulController@getAggr');
        Route::get('/', 'HaulController@index')->name('haul-monitor.index');
        Route::get('/{disposal}', 'HaulController@monitor')->name('haul-monitor.monitor');
        Route::get('/{disposal}/setup', 'HaulController@indexSetup')->name('haul-monitor.setup');
        Route::post('/{disposal}/setup', 'HaulController@storeSetup');
        Route::get('/{disposal}/setup/latest', 'HaulController@latestSetup');
        Route::get('/{disposal}/setup/{setup_id}', 'HaulController@detailSetup')->name('haul-monitor.setup.detail');
        Route::patch('/{disposal}/setup/{setup_id}', 'HaulController@updateSetup');
        Route::get('/{disposal}/setup/{setup_id}/problem', 'HaulController@addProblem');
        Route::post('/{disposal}/setup/{setup_id}/problem', 'HaulController@storeProblem');
    });

    Route::get('/unit-loader', 'UnitLoaderController@index')->name('unit-loader.index');
    Route::post('/unit-loader', 'UnitLoaderController@store');
    Route::patch('/unit-loader/{loader}', 'UnitLoaderController@update');
    Route::delete('/unit-loader/{loader}', 'UnitLoaderController@destroy');
    
    Route::get('/unit-houler', 'UnitHoulerController@index')->name('unit-houler.index');
    Route::post('/unit-houler', 'UnitHoulerController@store');
    Route::patch('/unit-houler/{houler}', 'UnitHoulerController@update');
    Route::delete('/unit-houler/{houler}', 'UnitHoulerController@destroy');
    Route::get('/unit-houler/{houler}/tags', 'UnitHoulerController@indexTags');
    Route::post('/unit-houler/{houler}/tags', 'UnitHoulerController@storeTags');

    Route::get('/supervisor', 'SupervisorController@index')->name('supervisor.index');
    Route::post('/supervisor', 'SupervisorController@store');
    Route::patch('/supervisor/{supervisor}', 'SupervisorController@update');
    Route::delete('/supervisor/{supervisor}', 'SupervisorController@destroy');
    
    Route::get('/foreman', 'ForemanController@index')->name('foreman.index');
    Route::post('/foreman', 'ForemanController@store');
    Route::patch('/foreman/{foreman}', 'ForemanController@update');
    Route::delete('/foreman/{foreman}', 'ForemanController@destroy');

    Route::get('/driver-operator', 'DriverOperatorController@index')->name('driver-operator.index');
    Route::post('/driver-operator', 'DriverOperatorController@store');
    Route::patch('/driver-operator/{driverOperator}', 'DriverOperatorController@update');
    Route::delete('/driver-operator/{driverOperator}', 'DriverOperatorController@destroy');
    
    Route::get('/report/hourly', 'ReportController@hourly')->name('report.record-hourly');
    Route::get('/report/hourly/detail', 'ReportController@hourlyDetail');
    Route::get('/report/timesheet', 'ReportController@timesheet')->name('report.time-sheet');
    Route::get('/report/productivity-problem', 'ProductivityProblemController@index')->name('report.productivity-problem');
    Route::post('/report/productivity-problem', 'ProductivityProblemController@store')->name('report.productivity-problem');
    Route::patch('/report/productivity-problem/{problem}', 'ProductivityProblemController@update');
    Route::delete('/report/productivity-problem/{problem}', 'ProductivityProblemController@delete');
    Route::get('/report/summary', 'ReportController@summary')->name('report.summary');
    Route::get('/report/summary/export', 'ReportController@summaryExport')->name('report.summary.export');
    Route::resource('jam-kerja', 'ShiftController');

    Route::get('/profil', 'ProfileController@index')->name('profile');
    Route::post('/profil', 'ProfileController@save');

    Route::get('/user', 'UserController@index')->name('user');
    Route::get('/user/_index', 'UserController@dtTable');
    Route::post('/user', 'UserController@store');
    Route::patch('/user/{user}', 'UserController@update');
    Route::delete('/user/{user}', 'UserController@delete');
});
