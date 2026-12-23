<?php

Route::middleware(['auth','verified', 'password', 'edunexa.module:core-school-operations'])->name('administration.')->group(function () {
    Route::namespace('School')
    ->name('session.')
    ->prefix('/session')
    ->middleware('permission:manage-calendar')
    ->group(function (){
        Route::get('/', 'AcademicSessionController@index')->name('index');
        Route::post('/{academicSessionId}/activate', 'AcademicSessionController@saveAsCurrentSession')->name('activate');
        Route::get('/{academicSessionId}/configure', 'AcademicSessionController@configure')->name('configure');
        Route::post('/{academicSessionId}/update', 'AcademicSessionController@updateSession')->name('update');
        Route::post('/configuration/termly/update', 'AcademicSessionController@updateTermlyCalendar')->name('configuration.term.update');
    });

    Route::name('card.')
    ->prefix('/card')
    ->middleware('permission:manage-card-requests')
    ->group(function (){
        Route::get('/', 'IDCardController@index')->name('index');
        Route::post('/{requestId}/approve', 'IDCardController@approve')->name('approve');
        Route::delete('/{requestId}', 'IDCardController@delete')->name('delete');
        Route::put('/{cardRequestId}/update', 'IDCardController@update')->name('update');
        Route::post('/register', 'IDCardController@register')->name('register');
    });

    Route::namespace('School')
    ->name('teacher.')
    ->prefix('/teacher')
    ->middleware('permission:manage-teachers')
    ->group(function (){
        // score sheet route
        Route::get('/{sectionClassSubjecTeacherId}/download-score', 'ScoreSheetController@download')
        ->name('download.scoresheet');
        Route::get('/{sectionClassSubjecTeacherId}/download-record-sheet', 'ScoreSheetController@downloadRecordSheet')
        ->name('download.recordsheet');

        Route::get('/{sectionClassSubjecId}/upload-score', 'ScoreSheetController@upload')
        ->name('upload.scoresheet');

        Route::post('/{sectionClassSubjecId}/upload-now', 'ScoreSheetController@uploadNow')
        ->name('scoresheet.uploadNow');

        Route::get('/', 'TeacherController@index')->name('index');
        Route::get('/create', 'TeacherController@create')->name('create');
        Route::post('/register', 'TeacherController@register')->name('register');
        Route::post('/{teacherId}/update', 'TeacherController@update')->name('update');
        Route::delete('/{teacherId}', 'TeacherController@delete')->name('delete');
        // 
        Route::name('subject.')
            ->prefix('/{teacherId}/subject')
            ->group(function (){
                Route::get('/', 'TeacherSubjectController@index')->name('index');
                Route::post('/add', 'TeacherSubjectController@add')->name('add');
                Route::get('/{subjectId}/remove', 'TeacherSubjectController@remove')->name('remove');
        });
        // school.teacher.evaluation
        Route::name('evaluation.')
        ->prefix('/evaluation')
        ->group(function (){
            Route::get('/session/{sessionId}', 'TeachingEvaluationController@index')->name('index');
        });
    });

});
