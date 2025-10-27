<?php

use App\Http\Controllers\ContentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ModuleController;

Route::get('/', function () {
    return redirect()->route('courses.index');
});

// Route::prefix('courses')->name('courses.')->group(function () {
//     Route::get('/', [CourseController::class, 'index'])->name('index');
//     Route::get('/create', [CourseController::class, 'create'])->name('create');
//     Route::post('/', [CourseController::class, 'store'])->name('store');
//     Route::put('/{id}', [CourseController::class, 'update'])->name('update');
//     Route::get('/{id}', [CourseController::class, 'show'])->name('show');
//     Route::delete('/{id}', [CourseController::class, 'destroy'])->name('destroy');
// });

Route::resource('courses', CourseController::class);
Route::resource('modules', ModuleController::class)->only(['store']);
Route::resource('contents', ContentController::class)->only(['store']);
