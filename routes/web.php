<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function(){
    return "<h1>Home Page</h1>";
});

Route::prefix('details')->group(function(){
    Route::get('student/{id}', function($id){
        return "<h1>Student Details for ID: $id</h1>";
    })->name('student.details');

    Route::get('teacher/{id}', function($id){
        return "<h1>Teacher Details for ID: $id</h1>";
    })->name('teacher.details');
});
Route::get('about', function(){
    $name = "John Doe";
    $age = 10;
    // return view('about')->with('name', $name)
    //             ->with('age', $age);
    // return view('about', compact('name', 'age'));
    return view('about', ['name' => $name, 'age' => $age]);
});

Route::view('contact', 'contact', ['name' => 'Jane Doe', 'email' => 'janedoe@example.com']);

Route::fallback(function(){
    return "<h1>404 Not Found</h1>";
});
