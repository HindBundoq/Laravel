<?php

use App\Http\Controllers\RelationshipController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RelationshipController::class, 'index'])->name('relationships.index');
