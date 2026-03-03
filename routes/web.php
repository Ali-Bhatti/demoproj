<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about.index', ['name' => 'Ali Bhatti']);
});

Route::get('/teas', function () {
    $teas = [
        ['name' => 'Green Tea', 'price' => 100, 'id' => 1],
        ['name' => 'Black Tea', 'price' => 150, 'id' => 2],
        ['name' => 'Oolong Tea', 'price' => 200, 'id' => 3],
    ];

    return view('teas.index', ['teas' => $teas]);
});

Route::get('/teas/{id}', function ($id) {
    $teas = [
        ['name' => 'Green Tea', 'price' => 100, 'id' => 1, 'description' => 'A delicate and refreshing tea with a light, grassy flavor. Rich in antioxidants and perfect for any time of day.'],
        ['name' => 'Black Tea', 'price' => 150, 'id' => 2, 'description' => 'A robust and full-bodied tea with a bold flavor. Perfect with milk or enjoyed on its own.'],
        ['name' => 'Oolong Tea', 'price' => 200, 'id' => 3, 'description' => 'A traditional semi-oxidized tea with a complex flavor profile. A perfect balance between green and black tea.'],
    ];

    $tea = collect($teas)->firstWhere('id', (int) $id);

    if (! $tea) {
        abort(404);
    }

    return view('teas.show', ['tea' => $tea]);
});

// Route::get('/teas/{id}', function ($id) {
//     $teas = [
//         ['name' => 'Green Tea', 'price' => 100, 'id' => 1],
//         ['name' => 'Black Tea', 'price' => 150, 'id' => 2],
//         ['name' => 'Oolong Tea', 'price' => 200, 'id' => 3],
//     ];

//     return view('teas.teadetail', ['tea' => $teas[$id - 1]]);
// });
