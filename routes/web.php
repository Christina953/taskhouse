<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\WorkEntryController;
use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
Route::post('/projects/{project}/work-entries', [WorkEntryController::class, 'store'])->name('work-entries.store');
Route::post('/projects/{project}/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
Route::patch('/projects/{project}/finish', [ProjectController::class, 'finish'])->name('projects.finish');



Route::get('/workers', [WorkerController::class, 'index'])->name('workers.index');
Route::post('/workers', [WorkerController::class, 'store'])->name('workers.store');
Route::get('/workers/{worker}/edit', [WorkerController::class, 'edit'])->name('workers.edit');
Route::put('/workers/{worker}', [WorkerController::class, 'update'])->name('workers.update');
Route::delete('/workers/{worker}', [WorkerController::class, 'destroy'])->name('workers.destroy');

Route::delete('/work-entries/{workEntry}', [WorkEntryController::class, 'destroy'])->name('work-entries.destroy');
Route::get('/work-entries/{workEntry}/edit', [WorkEntryController::class, 'edit'])->name('work-entries.edit');
Route::put('/work-entries/{workEntry}', [WorkEntryController::class, 'update'])->name('work-entries.update');

Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
