<?php

Route::middleware(['auth','verified','password', 'edunexa.module:core-school-operations'])->name('configuration.')->group(function () {
    Route::name('reportcard.')
    ->prefix('/report-card')
    ->group(function (){
        Route::name('psychomotor.')
        ->prefix('/psycomotor')
        ->middleware('permission:manage-report-card-configuration')->group(function (){
            Route::post('/register', 'PsychomotorController@register')->name('register');
            Route::post('/{psychomotorId}/update', 'PsychomotorController@update')->name('update');
            Route::delete('/{psychomotorId}', 'PsychomotorController@delete')->name('delete');
        });

        Route::name('affectivetrait.')
        ->prefix('/affective-trait')
        ->middleware('permission:manage-report-card-configuration')->group(function (){
            Route::post('/register', 'AffectiveTraitController@register')->name('register');
            Route::post('/{affectiveTraitId}/update', 'AffectiveTraitController@update')->name('update');
            Route::delete('/{affectiveTraitId}', 'AffectiveTraitController@delete')->name('delete');
        });
        
        Route::name('remark.')
        ->prefix('/remark')
        ->middleware('permission:manage-remark-scales')->group(function (){
            Route::post('/register', 'RemarkController@register')->name('register');
            Route::post('/{remarkId}/update', 'RemarkController@update')->name('update');
            Route::delete('/{remarkId}', 'RemarkController@delete')->name('delete');
        });

        Route::name('grade.')
        ->prefix('/grade')
        ->middleware('permission:manage-grading-scales')->group(function (){
            Route::post('/register', 'GradeController@register')->name('register');
            Route::post('/{gradeId}/update', 'GradeController@update')->name('update');
            Route::delete('/{gradeId}', 'GradeController@delete')->name('delete');
        });
        Route::name('letter.')
        ->prefix('/letter')
        ->middleware('permission:manage-report-card-configuration')->group(function (){
            Route::post('/update', 'ReportCardConfigurationController@updateLetter')->name('update');
        });
        Route::get('/', 'ReportCardConfigurationController@index')
            ->middleware('permission:manage-report-card-configuration,manage-grading-scales,manage-remark-scales')
            ->name('index');
    });
});
