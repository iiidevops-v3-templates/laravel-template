<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// An example of an API endpoint, /api/hello: replace it with your own
Route::get('/hello', function (Request $request) {
    $request->validate(['name' => ['sometimes', 'required', 'string', 'max:50']]);

    return ['message' => 'Hello, '.$request->query('name', 'World').'!'];
});
