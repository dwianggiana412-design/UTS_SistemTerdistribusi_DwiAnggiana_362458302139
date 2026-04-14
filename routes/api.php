<?php

use Illuminate\Support\Facades\Route;

Route::get('/info', function () {
    return response()->json([
        'hostname' => gethostname(),
        'nim' => '362458302139'
    ]);
});