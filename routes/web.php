<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;

Route::get('/', [AppController::class,
    'index'
])->name('index');

Route::get('/about', [AppController::class,
    'about'
])->name('about');

Route::get('/contact', [AppController::class,
    'contact'
])->name('contact');

Route::get('/services', [AppController::class,
    'services'
])->name('services');