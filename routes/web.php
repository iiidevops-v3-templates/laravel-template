<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// The example page: resources/views/home.blade.php
Route::get('/', fn (Request $request) => view('home', ['name' => $request->string('name')]));
