<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\EmployeeController;

Route::get('/', [EmployeeController::class, 'index']);
Route::get('/export-excel', [EmployeeController::class, 'exportExcel'])->name('export.excel');
Route::get('/employees/export', 'EmployeeController@export');
