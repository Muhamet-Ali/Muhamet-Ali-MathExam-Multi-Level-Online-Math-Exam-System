<?php
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\mainController;
use App\Http\Controllers\QuestionCreateController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\mosabakatController;
//for question create
Route::get('/levelonequestionCreate', [QuestionCreateController::class, 'deneme']);

Route::get('/levelthreeCreate', [QuestionCreateController::class, 'levelThree']);

//for main
Route::get('/', [mainController::class, 'home'])->name('main.home');
Route::get('/main/user', [mainController::class, 'user'])->name('main.user');
Auth::routes();
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//levelOne
Route::get('mosabakat/levelOne', [mosabakatController::class, 'startQuizOne'])->name('mosabakat.startQuizOne');
Route::post('mosabakat/levelOne-next/{id}', [mosabakatController::class, 'nextQuestionOne'])->name('mosabakat.nextQuestionOne');

//levelTwo
Route::get('mosabakat/levelTow', [mosabakatController::class, 'startQuizTwo'])->name('mosabakat.startQuizTwo');
Route::post('mosabakat/levelTwo-next/{id}', [mosabakatController::class, 'nextQuestionTwo'])->name('mosabakat.nextQuestionTwo');

//levelThree
Route::get('mosabakat/levelThree', [mosabakatController::class, 'startQuizThree'])->name('mosabakat.startQuizThree');
Route::post('mosabakat/levelThree-next/{id}', [mosabakatController::class, 'nextQuestionThree'])->name('mosabakat.nextQuestionThree');

//levelFour
Route::get('mosabakat/levelFour', [mosabakatController::class, 'startQuizFour'])->name('mosabakat.startQuizFour');
Route::post('mosabakat/levelFour-next/{id}', [mosabakatController::class, 'nextQuestionFour'])->name('mosabakat.nextQuestionFour');

//levelFive
Route::get('mosabakat/levelFive', [mosabakatController::class, 'startQuizFive'])->name('mosabakat.startQuizFive');
Route::post('mosabakat/levelFive-next/{id}', [mosabakatController::class, 'nextQuestionFive'])->name('mosabakat.nextQuestionFive');

//levelSix
Route::get('mosabakat/levelSix', [mosabakatController::class, 'startQuizSix'])->name('mosabakat.startQuizSix');
Route::post('mosabakat/levelSix-next/{id}', [mosabakatController::class, 'nextQuestionSix'])->name('mosabakat.nextQuestionSix');

//levelSeven
Route::get('mosabakat/levelSeven', [mosabakatController::class, 'startQuizSeven'])->name('mosabakat.startQuizSeven');
Route::post('mosabakat/levelSeven-next/{id}', [mosabakatController::class, 'nextQuestionSeven'])->name('mosabakat.nextQuestionSeven');

//finish
Route::get('mosabakat/finished-one', [mosabakatController::class, 'finishedOne'])->name('mosabakat.levelOneFinish');
Route::get('mosabakat/finished-two', [mosabakatController::class, 'finishedTwo'])->name('mosabakat.levelTwoFinish');
Route::get('mosabakat/finished-three', [mosabakatController::class, 'finishedThree'])->name('mosabakat.levelThreeFinish');
Route::get('mosabakat/finished-four', [mosabakatController::class, 'finishedFour'])->name('mosabakat.FourFinish');
Route::get('mosabakat/finished-five', [mosabakatController::class, 'finishedFive'])->name('mosabakat.FiveFinish');
Route::get('mosabakat/finished-six', [mosabakatController::class, 'finishedSix'])->name('mosabakat.SixFinish');
Route::get('mosabakat/finished-seven', [mosabakatController::class, 'finishedSeven'])->name('mosabakat.SevenFinish');

//clear
Route::get('clear-session', [mosabakatController::class, 'clearSession'])->name('clearSession');




//admins
// Admin Home (sadece giriş yaptıysa açılır)

Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.loginForm');
// Admin Login Post
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::middleware(['admin.auth'])->group(function () {

    Route::get('/admin/home', [AdminController::class, 'home'])->name('admin.dashboard');
    // Admin Logout
    Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
    //student
    Route::get('admin/studentAdd', [AdminController::class, 'addStudent'])->name('admin.studentAdd');
    Route::post('admin/studentInsert', [AdminController::class, 'insertStudent'])->name('admin.insertStudent');
    //show students
    Route::get('admin/show-students', [AdminController::class, 'studentsShow'])->name('admin.studentsShow');
    //delete
    Route::get('/admin/deleteStudent/{id}', [AdminController::class, 'deleteStudent'])->name('admin.deleteStudent');
    //edit
    Route::get('admin/editStudent/{id}', [AdminController::class, 'editStudent'])->name('admin.editStudent');
    Route::put('admin/update/{id}', [AdminController::class, 'updateStudent'])->name('admin.updateStudent');
    //question
    Route::get('admin/questions', [AdminController::class, 'questionShow'])->name('admin.questionShow');
    // Düzenleme
    Route::get('admin/edit/{level}/{id}', [AdminController::class, 'edit'])->name('admin.edit');
    // Silme
    Route::get('admin/delete/{level}/{id}', [AdminController::class, 'delete'])->name('admin.delete');
});




