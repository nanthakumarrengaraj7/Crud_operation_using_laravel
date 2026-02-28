<!-- web.php -->
<?php

use App\Http\Controllers\studentController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::resource('/students', studentController::class);//This single line creates all crud routes: and ithula ulla resourse function ella controller eluthuna function name ah base ah vachi ella routes ah um athuve create pannum, Functions be like => index()-all records list pannum, create()-record create pannum, store()-save new records, show()-show single record, edit()-record edit pannum, update()-record ah update pannum, delete()-record ah delete pannum
