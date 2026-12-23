<?php
Route::middleware(['auth','verified', 'password', 'edunexa.module:core-school-operations'])
->namespace('Admin')
->name('admin.')->prefix('admin/')->group(function () {
    Route::name('card.')
    ->prefix('/card-request')
    ->middleware('permission:manage-card-requests')
    ->group(function (){
        Route::get('/', 'CardRequestController@index')->name('index');
        Route::get('/{user}', 'CardRequestController@view')->name('view');
        Route::put('/{cardRequest}', 'CardRequestController@markAsPrinted')->name('markAsPrinted');
        Route::post('/{cardRequest}/update', 'CardRequestController@update')->name('update');
        Route::delete('/{cardRequest}', 'CardRequestController@delete')->name('delete');

    });

    Route::name('material.')
    ->prefix('/material-collection')
    ->middleware('permission:manage-material-collection')
    ->group(function (){
        Route::get('/', 'MaterialCollectionController@index')->name('index');
        Route::get('/print', 'MaterialCollectionController@print')->name('print');
        Route::get('/records', 'MaterialCollectionController@records')->name('records.index');
        Route::get('/records/report', 'MaterialCollectionController@report')->name('records.report');
    });
});
