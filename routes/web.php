<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\HomeComponent;
use App\Livewire\CartComponent;

Route::get('/', HomeComponent::class);
Route::get('/carts', CartComponent::class);