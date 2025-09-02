<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/greeting', function () {
    return 'Hello World';
});

Route::get('/greeting-json', function () {
    return response()->json(["Message" => "Hello World!"]);
});
Route::get('/greeting-from-controller', [\App\Http\Controllers\BasicController::class, 'hello']);

Route::post('/greeting-post', function() {
   return "Hello, World from the post.";
})->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

Route::post('/greeting', function () {
    return "Hello from the post method";
})->withoutMiddleware([Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);



Route::match(['get','post'],'/help', function () {
    return "Hello from both get and post methods";
});
Route::get('/society/{societyId}/members/{memberId}', function ($societyId,$memberId) {
    return "Society: ".$societyId."Member: ".$memberId;
});


Route::get('/test-view', function () {
    return view('test');
});
Route::post('/team' , function () {
    return "Team added.";
})->name('team.create');

Route::prefix('admin')->group(function () {
    Route::get('/dashboard',function () {
        return "Admin dashboard.";

    });
    Route::get('/settings', function () {
        return "Admin settings.";
    });
});
