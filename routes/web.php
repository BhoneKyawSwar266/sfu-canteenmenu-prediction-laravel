<?php

use App\Http\Controllers\CanteenRecordController;
use Illuminate\Support\Facades\Route;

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
    return view('welcome');
});


// routes/web.php
// Route::resource('canteen', CanteenRecordController::class);




Route::get('/canteen', [CanteenRecordController::class, 'index'])->name('canteen.index');
Route::get('/canteen/create', [CanteenRecordController::class, 'create'])->name('canteen.create');
Route::post('/canteen', [CanteenRecordController::class, 'store'])->name('canteen.store');


Route::post('/canteen/predict', [CanteenRecordController::class, 'predict'])->name('canteen.predict');



Route::get('/canteen/predictions/{meal}', [CanteenRecordController::class, 'predictionDetail'])
    ->name('canteen.predictionDetail');



