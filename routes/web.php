<?php

use Illuminate\Support\Facades\Route;


// Route::get('/',function(){
//     return view('welcome');
// });
// Route::view('contact-us','contact');


// Route::get('contact-us',function(){
//     return view('contact');
// });




// Route::get('/', function () {
//     return "hello from laravel!";
// });

// Route::get('about', function () {
//     return "About US";
// });

// Route::prefix('details')->group(function () {

//     Route::get('students', function () {
//         return "This is the students section";
//     });

//     Route::get('teachers', function () {
//         return "This is the teachers section";
//     });

// });
  Route::get('student/{id}', function ($id=null) {

  });
  Route::fallback(function(){
    return "this page is no found please try again!";
  });
