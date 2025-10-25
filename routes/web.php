<?php

use Illuminate\Support\Facades\Route;


Route::get('/{any}', function () {
   return view('app'); // SPA kontajner
})->where('any', '^(?!api).*$');