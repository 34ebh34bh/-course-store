<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LessonCoursesController;
use App\Http\Controllers\PurchasedController;
use Illuminate\Support\Facades\Route;
use App\Models\Course;
use App\Http\Middleware\teetcher_middleware;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (Course $course) {
    $Courses = Course::all();
    return view('dashboard', compact('Courses'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit')->middleware('auth');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy')->middleware('auth');
});

Route::get('/create/courses',[LessonCoursesController::class,'create'])->name('create.courses')->middleware(['auth', 'teetcher_middleware']);
Route::post('/create/courses',[LessonCoursesController::class,'store'])->name('store.courses')->middleware(['auth', 'teetcher_middleware']);

Route::get('/course/show/{course}',[LessonCoursesController::class,'show'])->name('show.courses');

Route::delete('course/destroy/{course}',[LessonCoursesController::class,'destroy'])->name('destroy.courses');
Route::get('course/update/{course}',[LessonCoursesController::class,'update'])->name('update.courses');
Route::patch('course/edit/{course}',[LessonCoursesController::class,'edit'])->name('edit.courses');

Route::get('/create/lessons',[LessonCoursesController::class,'CreateLessons'])->name('create.lessons');
Route::post('/create/lessons',[LessonCoursesController::class,'StoreLessons'])->name('store.lessons');

Route::get('/lesson/show/{lesson}',[LessonCoursesController::class,'show'])->name('show.lesson');


Route::get('/purchase/{course}', [PurchasedController::class, 'bui'])->name('purchase');
Route::get('/courses/available',[LessonCoursesController::class,'my_course'])->name('my.course')->middleware('auth');

Route::get('course/lessons/{course}', [LessonCoursesController::class, 'lesson_course'])->name('course.lessons')->middleware('auth');

Route::get('lessons/show/{lesson}', [LessonCoursesController::class, 'lesson_show'])->name('lesson.show')->middleware('auth');

require __DIR__.'/auth.php';
