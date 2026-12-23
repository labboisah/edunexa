<?php

use Illuminate\Support\Facades\Route;
use App\Models\Teacher;
use App\Models\Section;
use App\Models\Invoice;
use App\Models\Student;
use Modules\Admin\Entities\Admin;
use App\Models\AcademicSession;
use App\Notifications\SchoolFeesPaymentCollectedSMS;
use App\Charts\TermVsClassAverageChart;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DataExport;
use App\Exports\StatisticsExport;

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
use Illuminate\Support\Facades\Hash;

Route::middleware(['web'])->prefix('setup')->name('setup.')->group(function () {
    Route::get('/license', [\KernelBridge\LicensingClient\Http\Controllers\LicenseController::class, 'show'])->name('license.show');
    Route::post('/license', [\KernelBridge\LicensingClient\Http\Controllers\LicenseController::class, 'activate'])->name('license.activate');
    Route::post('/license/verify', [\KernelBridge\LicensingClient\Http\Controllers\LicenseController::class, 'verify'])->name('license.verify');
    Route::delete('/license', [\KernelBridge\LicensingClient\Http\Controllers\LicenseController::class, 'deactivate'])->name('license.deactivate');

    // Accept the British spelling used in the setup instructions as an alias.
    Route::get('/licence', [\KernelBridge\LicensingClient\Http\Controllers\LicenseController::class, 'show'])->name('licence');
});

Route::prefix('ajax')
   ->group(function() {
    Route::get('/section/{sectionId}/get-classes', 'AjaxController@getSectionClasses');
    Route::get('/class/{classId}/get-students', 'AjaxController@getClassStudents')->middleware(['auth:sanctum', 'verified', 'permission:manage-students,manage-payments']);
    Route::get('/section/class/{sectionClassId}/get-subjects', 'AjaxController@getClassSubjects');
    Route::get('/address/state/{stateId}/get-lgas', 'AjaxController@getLgas');

});
Route::prefix('result')->name('result.')
   ->middleware('edunexa.module:academic-records-and-results')
   ->group(function() {
    Route::get('/check', 'ResultSearchController@check')->name('check');
    Route::post('/search', 'ResultSearchController@search')->middleware('throttle:10,1')->name('search');
    Route::get('/{stutenTermId}/guardian', 'ResultSearchController@guardian')->name('guardian');
    Route::get('/{stutenTermId}/view', 'ResultSearchController@view')->name('view');
    Route::post('/guardian/{guardianId}/result/{stutenTermId}', 'ResultSearchController@updateGuardian')->name('guardian.update');
});

Route::prefix('payment')->name('payment.')
   ->middleware(['auth:sanctum', 'verified', 'password', 'permission:manage-payments', 'edunexa.module:finance-and-fees'])
   ->group(function() {
    Route::get('/', 'PaymentController@index')->name('index');
    Route::get('/class/{classId}/students/{type}', 'PaymentController@students')->name('students');
    Route::post('/verify', 'PaymentController@verifyClass')->name('verify');
    Route::get('/{sectionclassStudentId}/invoices', 'PaymentController@invoice')->name('invoice');
    
    Route::post('/{classId}/generate-invoice', 'PaymentController@generateInvoice')->name('generate.invoice');
    Route::post('/{classId}/generate-invoice-only', 'PaymentController@generateInvoiceOnly')->name('generate.invoice.only');
    
    Route::get('/{invoiceId}/cancelled', 'PaymentController@cancelled')->name('cancelled');
    Route::post('/search', 'PaymentController@search')->name('search');
    Route::post('/{sactionClassStudentId}/update-and-generate-invoice', 'PaymentController@updateAndGenerateInvoice')->name('update.generate.invoice');

    Route::get('/invoice/{invoiceId}/receipt', 'PaymentController@receipt')->name('receipt');        
    Route::get('/{invoiceId}/callback', 'PaymentController@callback')->name('callback');        
    Route::post('/pay', 'PaymentController@pay')->name('pay');
});


Route::get('/', function () {
    $welcome = app(\App\Http\Controllers\WelcomePageController::class)->content();
    $view = config('app.installation') === 'client' ? 'welcome-client' : 'welcome';

    return view($view, ['welcome' => $welcome]);
})->name('welcome');

Route::middleware(['auth:sanctum', 'verified', 'password', 'edunexa.module:core-school-operations'])->prefix('admin/welcome-page')->name('welcome.')->group(function () {
    Route::get('/', [\App\Http\Controllers\WelcomePageController::class, 'edit'])->middleware('permission:manage-school-settings')->name('edit');
    Route::post('/', [\App\Http\Controllers\WelcomePageController::class, 'update'])->middleware('permission:manage-school-settings')->name('update');
});

Route::get('/download/data', function () {
    $fileName = 'data.xlsx';
    return Excel::download(new DataExport, $fileName); // stores in storage/app/public/
})->middleware(['auth:sanctum', 'verified', 'password', 'permission:export-school-data', 'edunexa.module:core-school-operations']);

Route::get('/statistics/session/{session}/term/{term}', function ($session, $term) {
    $fileName = $session . '_' . $term . '_statistics.xlsx';

    return Excel::download(new StatisticsExport($session, $term), $fileName);
})->middleware(['auth:sanctum', 'verified', 'password', 'permission:view-school-analytics,manage-school-results', 'edunexa.module:academic-records-and-results'])->name('download.statistics');

Route::get('/access/restricted', function () {
    return view('access.restrict');
})->name('access.restricted');


Route::middleware(['auth:sanctum', 'verified','password', 'edunexa.module:core-school-operations'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware(['auth:sanctum', 'verified', 'password'])
    ->prefix('/superadmin/subscription')
    ->name('superadmin.subscription.')
    ->controller(\App\Http\Controllers\SuperAdmin\SubscriptionController::class)
    ->group(function () {
        Route::get('/', 'show')->name('show');
        Route::post('/refresh', 'refresh')->name('refresh');
    });

Route::middleware(['auth:sanctum', 'verified', 'password'])
    ->prefix('/superadmin/performance')
    ->name('superadmin.performance.')
    ->controller(\App\Http\Controllers\SuperAdmin\PerformanceReportController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/download/{format}', 'download')->whereIn('format', ['json', 'csv'])->name('download');
    });

Route::middleware(['auth:sanctum', 'verified'])
->group(function (){
    Route::name('password.')
    ->prefix('/password')
    ->group(function (){
        Route::get('/update', 'PasswordController@showUpdateForm')->name('update.form');
        Route::post('/update', 'PasswordController@updatePassword')->name('update');
    });
});

Route::middleware(['auth:sanctum', 'verified', 'password'])
->group(function (){
Route::middleware('edunexa.module:vocational-programmes-and-skills')->group(function () {
    Route::get('/vocational', 'VocationalController@index')->middleware('permission:manage-subjects,manage-sections,manage-assessments,manage-scores,manage-school-results')->name('vocational.index');
    Route::post('/vocational/skills', 'VocationalController@storeSkill')->middleware('permission:manage-subjects')->name('vocational.skills.store');
    Route::post('/vocational/classes/{classId}/skills', 'VocationalController@assignSkill')->middleware('permission:manage-subjects')->name('vocational.classes.skills.store');
    Route::post('/vocational/student-choices/{enrolmentId}', 'VocationalController@chooseSkill')->middleware('permission:manage-students,manage-sections')->name('vocational.student-choice.store');
    Route::post('/vocational/programmes', 'VocationalController@storeProgramme')->middleware('permission:manage-subjects')->name('vocational.programmes.store');
    Route::post('/vocational/programmes/{programmeId}/classes', 'VocationalController@assignProgrammeClass')->middleware('permission:manage-subjects')->name('vocational.programmes.classes.store');
    Route::post('/vocational/programmes/{programmeId}/class-skills', 'VocationalController@assignProgrammeClassSkill')->middleware('permission:manage-subjects')->name('vocational.programmes.class-skills.store');
    Route::post('/vocational/programmes/{programmeId}/teachers', 'VocationalController@assignProgrammeTeacher')->middleware('permission:manage-subjects')->name('vocational.programmes.teachers.store');
    Route::post('/vocational/enrolments', 'VocationalController@enrolStudent')->middleware('permission:manage-students,manage-sections')->name('vocational.enrolments.store');
    Route::post('/vocational/assessments', 'VocationalController@assessSkill')->middleware('permission:manage-assessments,manage-scores,manage-school-results')->name('vocational.assessments.store');
    Route::get('/vocational/assessments/{assessmentId}/evidence', 'VocationalController@downloadEvidence')->middleware('permission:manage-assessments,manage-scores,manage-school-results,view-student-results')->name('vocational.assessments.evidence');
});

    Route::get('/admin/manage/{resource}', function ($resource) {
        abort_unless(in_array($resource, ['calendar','teachers','sections','subjects','programmes','classes','grading-scales','remark-scales','comments'], true), 404);
        $permissions = ['calendar' => 'manage-calendar', 'teachers' => 'manage-teachers', 'sections' => 'manage-sections', 'subjects' => 'manage-subjects', 'programmes' => 'manage-subjects', 'classes' => 'manage-classes', 'grading-scales' => 'manage-grading-scales', 'remark-scales' => 'manage-remark-scales', 'comments' => 'manage-comments'];
        abort_unless(auth()->user()->hasPermission($permissions[$resource]), 403);
        return view('admin.livewire-resource', compact('resource'));
    })->middleware('edunexa.module:learning-programmes')->where('resource', 'programmes')->name('admin.livewire.programmes');

    Route::get('/admin/manage/{resource}', function ($resource) {
        abort_unless(in_array($resource, ['calendar','teachers','sections','subjects','classes','grading-scales','remark-scales','comments'], true), 404);
        $permissions = ['calendar' => 'manage-calendar', 'teachers' => 'manage-teachers', 'sections' => 'manage-sections', 'subjects' => 'manage-subjects', 'classes' => 'manage-classes', 'grading-scales' => 'manage-grading-scales', 'remark-scales' => 'manage-remark-scales', 'comments' => 'manage-comments'];
        abort_unless(auth()->user()->hasPermission($permissions[$resource]), 403);
        return view('admin.livewire-resource', compact('resource'));
    })->name('admin.livewire.resource');

    Route::prefix('/head/teachers')->name('head.teachers.')->group(function () {
        Route::view('/', 'head.teachers.page', ['title'=>'Teachers','component'=>'head.teachers.index'])->middleware(['permission:manage-teachers', 'edunexa.module:core-school-operations'])->name('index');
        Route::view('/class-allocations', 'head.teachers.page', ['title'=>'Class Allocations','component'=>'head.teachers.class-allocations'])->middleware(['permission:manage-class-teacher-allocation', 'edunexa.module:academic-records-and-results'])->name('classes');
        Route::view('/subject-allocations', 'head.teachers.page', ['title'=>'Subject Allocations','component'=>'head.teachers.subject-allocations'])->middleware(['permission:manage-class-subjects', 'edunexa.module:academic-records-and-results'])->name('subjects');
    });

    Route::view('/configuration/users', 'configuration.users')
        ->middleware(['permission:manage-users', 'edunexa.module:core-school-operations'])
        ->name('configuration.users.index');

    // configuration
    Route::name('profile.')
    ->prefix('/profile')
    ->group(function (){
        Route::get('/', 'ProfileController@show')->name('show');
        Route::get('/{userId}/card', 'ProfileController@card')->name('card');
        Route::put('/{userId}/update', 'ProfileController@update')->name('update');
        Route::post('/{userId}/card-request', 'ProfileController@cardRequest')->name('cardRequest');
        Route::post('/qualification/{user}/add', 'ProfileController@addQualification')->name('addQualification');
        Route::delete('/qualification/{qualification}', 'ProfileController@deleteQualification')->name('qualification.delete');
    });

    Route::name('configuration.')
    ->prefix('/configuration')
    ->group(function (){
        //configuration > permissions
        Route::name('role.')
        ->prefix('/role')
        ->middleware(['permission:manage-roles', 'edunexa.module:core-school-operations'])
        ->group(function (){
            Route::get('/', 'RoleController@index')->name('index');
            Route::get('/permissions', 'RoleController@permissions')->name('permissions');
        });

        Route::name('permission.')
        ->prefix('/permission')
        ->middleware('edunexa.module:core-school-operations')
        ->group(function (){
            Route::get('/', 'PermissionController@index')->middleware('permission:manage-permission-catalog')->name('index');
            Route::get('/users', 'PermissionController@users')->middleware('permission:assign-user-roles')->name('users');
        });
    });

});



Route::name('dashboard.')
->prefix('dashboard')
->middleware(['auth:sanctum', 'verified'])
->group(function (){
    Route::name('epayment.')
    
    ->prefix('/epayment')
    ->middleware(['permission:manage-payments', 'edunexa.module:finance-and-fees'])
    ->group(function (){
        Route::get('/', 'EpaymentController@index')->name('index')->middleware('authorized');
        Route::get('/download', 'EpaymentController@download')->name('download');
        Route::get('/{classId}/class', 'EpaymentController@class')->name('class')->middleware('authorized');
        Route::get('/{sectionClassStudentId}/invoice/pay', 'EpaymentController@invoice')->name('invoice')->middleware('authorized');
        Route::get('/{invoiceId}/callback', 'EpaymentController@callback')->name('callback')->middleware('authorized');
        Route::get('/{invoiceId}/receipt', 'EpaymentController@receipt')->name('receipt')->middleware('authorized');
        Route::post('/pay', 'EpaymentController@pay')->name('pay')->middleware('authorized');
        Route::post('/{classId}/add-student', 'EpaymentController@addStudent')->name('student.add')->middleware('authorized');
        Route::post('/search', 'EpaymentController@search')->name('search')->middleware('authorized');
        Route::post('/{sectionClassStudentId}/update', 'EpaymentController@update')->name('update')->middleware('authorized');       
    });

    
    Route::name('application.')
    ->prefix('/application')
    ->middleware(['permission:manage-admissions', 'edunexa.module:admission-and-enrollment'])
    ->group(function (){
        Route::get('/{sessionId}', 'ApplicationController@index')->name('index');
        Route::get('/{applicationId}/view', 'ApplicationController@view')->name('view');
        Route::get('/{tokenId}/create', 'ApplicationController@create')->name('create');
        Route::post('/{tokenId}/register', 'ApplicationController@register')->name('register');
    });
    Route::name('guardian.')
    ->prefix('/guardian')
    ->middleware('edunexa.module:parent-and-guardian-portal')
    ->group(function (){
        Route::put('/{userId}', 'GuardianController@update')->name('update');
        Route::post('/verify', 'GuardianController@verifyChild')->name('verify');
        Route::get('/{studentId}/verified', 'GuardianController@verified')->name('child.verified');
        Route::post('/{studentId}/link', 'GuardianController@linkChild')->name('child.link');
    });

    Route::name('payment.')
    ->prefix('/payment')
    ->middleware(['permission:manage-payments', 'edunexa.module:finance-and-fees'])
    ->group(function (){
        Route::get('/callback', 'PaymentController@callback')->name('callback');
    });

    Route::name('fee.')
    ->prefix('/fee')
    ->middleware(['permission:manage-fees', 'edunexa.module:finance-and-fees'])
    ->group(function (){
        Route::get('/review', 'FeeController@review')->name('review');
    });

    
    Route::namespace('Section')
    ->name('comment.')
    ->prefix('/comment')
    ->middleware(['permission:manage-comments', 'edunexa.module:academic-records-and-results'])
    ->group(function (){
        Route::get('/', 'CommentController@index')->name('index');
        Route::get('/view', 'CommentController@view')->name('view');
        Route::post('/add', 'CommentController@addComment')->name('add');
        Route::post('/teacher-comment/{teacherCommentId}/update', 'CommentController@updateTeacherComment')->name('teacher.update');
        Route::post('/head-teacher-comment/{headteacherCommentId}/update', 'CommentController@updateHeadTeacherComment')->name('headteacher.update');
        Route::delete('/teacher-comment/{teacherCommentId}', 'CommentController@deleteTeacherComment')->name('teacher.delete');
        Route::delete('/head-teacher-comment/{headteacherCommentId}', 'CommentController@deleteHeadTeacherComment')->name('headteacher.delete');
    });
    // school section routes
    








        // section class teachers routes
        

        
        Route::name('class.')
        ->prefix('/class')
        ->middleware(['permission:manage-sections', 'edunexa.module:core-school-operations'])
        ->group(function (){
            Route::post('/{sectionId}/register', 'SectionClassController@register')->name('register');
            Route::post('/{sectionClassId}/update', 'SectionClassController@updateClass')->name('update');
            Route::delete('/{sectionClassId}', 'SectionClassController@deleteClass')->name('delete');
            Route::post('/{sectionClassId}/promotion', 'SectionClassController@promotion')->name('promotion');
            Route::name('result.')
            ->prefix('/{sectionClassId}/result')
            ->middleware(['permission:manage-school-results', 'edunexa.module:academic-records-and-results'])
            ->group(function (){
                Route::get('session/{sessionId}/term/{termId}/summary', 'ClassResultController@summary')->name('summary');
                Route::get('/report', 'ClassResultController@report')->name('report');
                Route::get('/accessment/download', 'ClassResultController@downloadAccessment')->name('accessment.download');
                Route::get('/accessment/view', 'ClassResultController@viewAccessment')->name('accessment.view');
                Route::get('/accessment/{studentTermId}/edit', 'ClassResultController@editAccessment')->name('accessment.edit');
                Route::post('/accessment/{studentTermId}/update', 'ClassResultController@updateAccessment')->name('accessment.update');
                Route::post('/accessment/upload', 'ClassResultController@uploadAccessment')->name('accessment.upload');
            });
            Route::name('fee.')
                ->prefix('/{classId}/fee')
                ->middleware(['permission:manage-fees', 'edunexa.module:finance-and-fees'])
                ->group(function (){
                    Route::get('/', 'ClassFeeController@index')->name('index');
                    Route::post('/register', 'ClassFeeController@register')->name('register');
                    Route::post('/{feeId}/update', 'ClassFeeController@update')->name('update');
                    Route::delete('/{feeId}', 'ClassFeeController@delete')->name('delete');
                });
            // exam routes
            Route::name('exam.')
            ->prefix('{classId}/exam')
            ->middleware(['permission:manage-examinations', 'edunexa.module:academic-records-and-results'])
            ->group(function (){
                Route::get('/', 'ExamController@index')->name('index');

                Route::post('/subject/{questId}/new-item', 'ExamController@newItem')->name('question.newItem');
                Route::post('/subject/{questId}/new-option', 'ExamController@newOption')->name('question.newOption');
                Route::delete('/question/item/{itemId}', 'ExamController@deleteItem')->name('question.delete.item');
                Route::delete('/question/option/{optionId}', 'ExamController@deleteOption')->name('question.delete.option');
                Route::get('/{examId}/subjects', 'ExamController@examSubject')->name('subject');
                Route::get('/subject/{subjectId}/question-papers', 'ExamController@subjectQuestionPaper')->name('subject.question.paper');
                Route::post('/register', 'ExamController@register')->name('register');
                
                
                Route::name('subject.')
                ->group(function (){
                    Route::name('question.')
                    ->group(function (){
                        Route::post('/subject/question/register', 'QuestionController@register')->name('register');
                        Route::post('/subject/question/move', 'QuestionController@move')->name('move');
                        Route::post('/subject/question/copy', 'QuestionController@copy')->name('copy');
                        Route::get('/subject/{subjectId}/questions', 'QuestionController@index')->name('index');
                        Route::get('/subject/questions/{questionId}/view', 'QuestionController@view')->name('view');
                        Route::delete('/subject/questions/{questionId}', 'QuestionController@delete')->name('delete');
                        Route::post('/subject/questions/{questionId}/update', 'QuestionController@update')->name('update');
                    //    question section route
                        Route::name('section.')
                        ->prefix('/subject/{subjectId}/section')
                        ->group(function (){
                            Route::get('/', 'QuestionSectionController@index')->name('index');
                            Route::post('/register', 'QuestionSectionController@register')->name('register');
                        });
                    });
                });
            });
            
            Route::post('/{sectionClassId}/student-admission-no', 'SectionClassController@reGenerateAdmissionNo')->name('admission.number.regenerate');
            Route::get('/{sectionClassId}', 'SectionClassController@index')->name('index');
            Route::get('/{sectionClassId}/students', 'SectionClassController@student')->name('student');
            Route::get('/student/{studentId}/letter', 'SectionClassController@letter')->name('student.letter');
            Route::delete('/student/{studentId}', 'SectionClassController@delete')->name('student.delete');
            Route::get('/student/{studentId}/edit', 'SectionClassController@edit')->name('student.edit');
            Route::post('/student/{studentId}/update', 'SectionClassController@update')->name('student.update');
            
            

            // subject results routes
            Route::name('student.result.')
                ->prefix('/student/result')
                ->middleware(['permission:view-student-results', 'edunexa.module:academic-records-and-results'])
                ->group(function (){
                    Route::get('/{studentId}/view', 'StudentResultController@view')->name('view');
            });
            // subject results routes
            Route::name('subject.')
            ->prefix('/subject')
            ->group(function (){
                Route::name('result.')
                    ->prefix('/result')
                    ->middleware(['permission:manage-school-results', 'edunexa.module:academic-records-and-results'])
                    ->group(function (){
                        Route::get('/', 'ResultSearchController@index')->name('index');
                        Route::post('/check-result', 'ResultSearchController@checkResult')->name('check');
                        Route::get('{sectionClassSubjectId}/session/{sessionId}/term/{termId}/summary', 'ResultSearchController@viewResultSummary')->name('summary');
                        Route::get('/summary/{subjectTeacherUploadId}/detail', 'ResultSearchController@viewDetail')->name('summary.detail');
                        Route::delete('/summary/{subjectTeacherUploadId}', 'ResultSearchController@deleteUpload')->name('summary.delete');
                        Route::get('/summary/detail/{studentResultId}/edit', 'ResultSearchController@editResult')->name('summary.detail.edit');
                        Route::post('/summary/detail/{studentResultId}/update', 'ResultSearchController@updateResult')->name('summary.detail.update');
                });
            });
            
        }); 
    });

    // teachers routes
   
    // student routes
    

require __DIR__.'/configurations.php';
require __DIR__.'/sections.php';
require __DIR__.'/administrations.php';
require __DIR__.'/admissions.php';
require __DIR__.'/finances.php';
require __DIR__.'/teachers.php';
require __DIR__.'/exams.php';
require __DIR__.'/patron.php';
require __DIR__.'/admin.php';
