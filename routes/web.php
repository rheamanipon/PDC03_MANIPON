<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\JobController;


Route::get('/', function () {
    return view('welcome');
});

Route::resource('tasks', TaskController::class);

Route::resource('employees', EmployeeController::class);

Route::resource('departments', DepartmentController::class);

Route::resource('jobs', JobController::class);

