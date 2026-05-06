<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route ::get('/',[CalculatorController::class,'index']);
// Route ::Post('/add',[CalculatorController::class,'add']);
// Route ::Post('/subtract',[CalculatorController::class,'subtract']);
// Route ::Post('/multiply',[CalculatorController::class,'multiply']);
// Route ::Post('/divide',[CalculatorController::class,'divide']);


Route :: match(['get','post'],'/', [CalculatorController::class, 'calculator'])->name('calculator')    ;
// Route :: get('/calculator', [CalculatorController::class, 'calculator'])->name('calculator')    ;

Route::any('/test', function() {
    return 'Test Route Working';
});
