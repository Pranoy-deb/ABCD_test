<?php

use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StudentsController::class, 'Homepage'])->name('home');
Route::get('/students', [StudentsController::class, 'Allstudents'])->name('allstudents');
Route::post('/storestudent', [StudentsController::class, 'StoreStudent'])->name('storestudent');
Route::get('/edit/{student}', [StudentsController::class, 'EditStudent'])->name('editstudent');
Route::post('/updatestudent/{student}', [StudentsController::class, 'UpdateStudent'])->name('updatestudent');
Route::get('/delete/{student}', [StudentsController::class, 'DeleteStudent'])->name('deletestudent');
Route::get('/view', [StudentsController::class, 'ViewStudent'])->name('viewstudent');
