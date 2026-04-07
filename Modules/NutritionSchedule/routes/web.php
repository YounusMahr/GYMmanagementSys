<?php

use Illuminate\Support\Facades\Route;
use Modules\NutritionSchedule\app\Http\Controllers\NutritionRoutineController;
use Modules\NutritionSchedule\app\Http\Controllers\NutritionScheduleController;

Route::group(['as' => 'admin.nutrition.', 'prefix' => 'admin/nutrition', 'middleware' => ['auth:admin', 'translation']], function () {

    Route::controller(NutritionRoutineController::class)->group(function () {
        Route::get('routine', 'index')->name('routine.index');
        Route::get('routine/create', 'create')->name('routine.create');
        Route::post('routine/create', 'store')->name('routine.store');

        Route::get('routine/{routine}/edit', 'edit')->name('routine.edit');
        Route::put('routine/{routine}', 'update')->name('routine.update');
        Route::delete('routine/{routine}', 'destroy')->name('routine.destroy');
    });
    Route::controller(NutritionScheduleController::class)->group(function () {
        Route::get('assign', 'index')->name('assign.routine.index');
        Route::get('assign/create', 'create')->name('assign.routine.create');
        Route::post('assign', 'store')->name('assign.routine.store');
        Route::get('assign/{schedule}/edit', 'edit')->name('assign.routine.edit');
        Route::put('assign/{schedule}', 'update')->name('assign.routine.update');
        Route::delete('assign/{schedule}', 'destroy')->name('assign.routine.destroy');
    });
});