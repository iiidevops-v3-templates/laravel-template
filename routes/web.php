<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// The example page: resources/views/home.blade.php
Route::get('/', function (Request $request) {
    $name = $request->query('name');

    // /?name[]=a gives an array
    return view('home', ['name' => is_string($name) ? $name : '']);
});
