
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ExamController as AdminExamController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\QuestionImportController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TopicController;

// Student Controllers
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\ExamController as StudentExam;
use App\Http\Controllers\Student\PracticeController;
use App\Http\Controllers\Student\ResultController;

use App\Http\Controllers\Student\ExamController;


Route::get('/', function () {
    return redirect()->route('login');
});


// Dashboard Redirect
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('student.dashboard');
    })->name('dashboard');

});


// ================= ADMIN ROUTES =================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/dashboard', [AdminDashboard::class, 'index'])
            ->name('dashboard');

        // Exams
        Route::resource('exams', AdminExamController::class);

        // Questions
        Route::resource('questions', QuestionController::class);

        // Other admin resources
        Route::resource('subjects', SubjectController::class);
        Route::resource('topics', TopicController::class);
        Route::resource('students', StudentController::class);

        // Question Import
        Route::get(
            'questions/import/template',
            [QuestionImportController::class, 'template']
        )->name('questions.import.template');

        Route::post(
            'questions/import/upload',
            [QuestionImportController::class, 'upload']
        )->name('questions.import.upload');

        Route::get(
            'questions/import/{batch}/preview',
            [QuestionImportController::class, 'preview']
        )->name('questions.import.preview');

        Route::post(
            'questions/import/{batch}/confirm',
            [QuestionImportController::class, 'confirm']
        )->name('questions.import.confirm');

        Route::delete(
            'questions/import/{batch}/cancel',
            [QuestionImportController::class, 'cancel']
        )->name('questions.import.cancel');

    });

    Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        Route::get('/questions/import', [QuestionController::class, 'import'])
            ->name('questions.import');

        Route::post('/questions/import', [QuestionController::class, 'processImport'])
            ->name('questions.import.process');

    });


// ================= STUDENT ROUTES =================

Route::prefix('student')
    ->name('student.')
    ->middleware(['auth', 'student'])
    ->group(function () {

        Route::get('/dashboard', [StudentDashboard::class, 'index'])
            ->name('dashboard');

        // Exam Listing
        Route::get('/exams', [StudentExam::class, 'index'])
            ->name('exams.index');

        // Exam Details
        Route::get('/exams/{exam}', [StudentExam::class, 'show'])
            ->name('exams.show');

        // Start Exam
        Route::post('/student/exams/{exam}/start',
            [ExamController::class, 'start']
        )->name('student.exams.start');

        // Attempt Page
        Route::get('/attempts/{attempt}', [StudentExam::class, 'show'])
            ->name('exam.show');

        // Save Answer
        Route::post('/attempts/{attempt}/answer', [StudentExam::class, 'saveAnswer'])
            ->name('exam.answer');

        // Submit Exam
        Route::post('/attempts/{attempt}/submit', [StudentExam::class, 'submit'])
            ->name('exam.submit');

        // Results
        Route::get('/results', [StudentExam::class, 'results'])
            ->name('results.index');

        Route::get('/results/{attempt}', [StudentExam::class, 'result'])
            ->name('results.show');

    });


// ================= PROFILE ROUTES =================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


Route::middleware(['auth'])->prefix('student')->name('student.')->group(function () {

    Route::get('/exams', [ExamController::class, 'index'])
        ->name('exams.index');

    Route::post('/exams/{exam}/start', [ExamController::class, 'start'])
        ->name('exams.start');

    Route::get('/attempts/{attempt}', [ExamController::class, 'show'])
        ->name('exam.show');

    Route::post('/attempts/{attempt}/save-answer', [ExamController::class, 'saveAnswer'])
        ->name('exam.saveAnswer');

    Route::post('/attempts/{attempt}/submit', [ExamController::class, 'submit'])
        ->name('exam.submit');

    Route::get('/results', [ExamController::class, 'results'])
        ->name('results.index');

    Route::get('/results/{attempt}', [ExamController::class, 'result'])
        ->name('results.show');
});


require __DIR__.'/auth.php';
