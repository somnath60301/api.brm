<?php
use App\Http\Controllers\Documentation;
use Illuminate\Support\Facades\Route;

Route::get('/', [Documentation::class, 'index'])->name('home');
