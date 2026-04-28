<?php

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function (Request $request) {
    return Inertia::render('VechilesList', [
        'vehicles' => Vehicle::query()
            ->latest()
            ->paginate(
                perPage: 10,
                columns: ['id', 'brand', 'model', 'year', 'color', 'description', 'plate'],
                pageName: 'page',
                page: $request->integer('page', 1),
            )
            ->withQueryString(),
    ]);
})->name('home');