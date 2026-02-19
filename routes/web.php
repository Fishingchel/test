<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    //return view('welcome');
    return redirect('/tasks');
});

Route::get('/tasks', [TaskController::class, 'index'])->name('list');
Route::get('/tasks/create', [TaskController::class, 'create'])->name('create');
Route::post('/tasks', [TaskController::class, 'store'])->name('store');
Route::get('/tasks/show/{id}', [TaskController::class, 'show'])->name('show');
Route::get('/tasks/edit/{id}', [TaskController::class, 'edit'])->name('edit');
Route::PUT('/tasks/{id}', [TaskController::class, 'update'])->name('update');
Route::delete('/tasks/{id}', [TaskController::class, 'delete'])->name('delete');
