<?php

// use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

use Illuminate\Support\Facades\Route;

Route::get('/{any?}', function () {
    $indexPath = public_path('index.html');

    if (!file_exists($indexPath)) {
        return response('Frontend build not found.', 200);
    }

    return response(file_get_contents($indexPath), 200)
        ->header('Content-Type', 'text/html');
})->where('any', '^(?!api|sanctum|up).*$');