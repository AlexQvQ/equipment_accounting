<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EquipmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('equipments.index'));

Route::resource('equipments', EquipmentController::class);
Route::resource('employees', EmployeeController::class);
Route::resource('assignments', AssignmentController::class)->except(['edit', 'update']);

Route::post('assignments/{assignment}/return', [AssignmentController::class, 'returnEquipment'])
    ->name('assignments.return');
