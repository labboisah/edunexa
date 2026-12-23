<?php

Route::middleware(['auth','verified', 'password', 'edunexa.module:academic-records-and-results'])
->namespace('Teacher')
->name('teacher.')->prefix('teacher/')->group(function () {
    
    Route::name('class.')
    ->prefix('/class')
    ->middleware('permission:manage-assigned-classes')
    ->group(function (){
        Route::get('{classId}/', 'ClassController@index')->name('index');
        Route::get('{classId}/students', 'ClassController@students')->name('students');
        Route::get('{classId}/subjects', 'ClassController@subjects')->name('subjects');
        //    results routes
        Route::name('result.')
        ->prefix('/result')
        ->middleware('permission:manage-scores,manage-result-uploads')
        ->group(function (){
            Route::get('{classId}/', 'ResultController@index')->name('index');
            Route::post('{resultId}/return', 'ResultController@returnForCorrection')->name('return');
            Route::get('{resultId}/details', 'ResultController@details')->name('details');
            Route::put('{resultId}/update', 'ResultController@update')->name('update');
            Route::post('{resultId}/submit', 'ResultController@submit')->name('submit');
            
        });

        Route::name('student.')
        ->prefix('/student')
        ->group(function (){
            Route::get('{classId}/', 'StudentController@index')->name('index');
            Route::put('{studentId}/update', 'StudentController@update')->name('update');
        });

        //    assessment routes
        Route::name('assessment.')
        ->prefix('/assessment')
        ->middleware('permission:manage-assessments')
        ->group(function (){
            Route::get('{classTeacherId}/', 'AssessmentController@index')->name('index');
            Route::get('{studenTermId}/edit', 'AssessmentController@edit')->name('edit');
            Route::post('{studentClassId}', 'AssessmentController@update')->name('update');
        });
        Route::name('attendance.')
        ->prefix('/attendance')
        ->middleware('permission:manage-assessments')
        ->group(function (){
            Route::get('{classTeacherId}/', 'AttendanceController@index')->name('index');
            Route::get('{studenTermId}/edit', 'AttendanceController@edit')->name('edit');
            Route::post('{studentClassId}', 'AttendanceController@update')->name('update');
        });
    });

    Route::name('subject.')
    ->prefix('/subject')
    ->middleware('permission:manage-assigned-classes')
    ->group(function (){
        Route::get('/{subjectTeacherId}', 'SubjectTeacherController@index')->name('index');
        // routes first ca 
        Route::name('firstca.')
        ->prefix('/first-ca')
        ->middleware('permission:manage-scores')
        ->group(function (){
            Route::get('/{subjectTeacherId}', 'FirstCAController@index')->name('index');
            Route::post('/store', 'FirstCAController@store')->name('store');
            
        });
        // routes first ca 
        Route::name('secondca.')
        ->prefix('/second-ca')
        ->middleware('permission:manage-scores')
        ->group(function (){
            Route::get('/{subjectTeacherId}', 'SecondCAController@index')->name('index');
            Route::post('/store', 'SecondCAController@store')->name('store');
            
        });

        // routes assignmant
        Route::name('assignment.')
        ->prefix('/assignment')
        ->middleware('permission:manage-scores')
        ->group(function (){
            Route::get('/{subjectTeacherId}', 'AssignmentController@index')->name('index');
            Route::post('/store', 'AssignmentController@store')->name('store');
            
        });
        // routes first ca 
        Route::name('exam.')
        ->prefix('/exam')
        ->middleware('permission:manage-scores')
        ->group(function (){
            Route::get('/{subjectTeacherId}', 'ExamController@index')->name('index');
            Route::post('/store', 'ExamController@store')->name('store');
            Route::post('/{uploadId}/submit', 'ExamController@submit')->name('submit');
        });
    });
});
