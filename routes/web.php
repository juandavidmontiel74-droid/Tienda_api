<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/aprendices', function () {
    return view('aprendices');
});

Route::get('/consultar', function () {
   $users = \App\Models\User::all();
   return dd($users->all());
});


Route::get('/insertar', function () {
    $user = new \App\Models\User;
    $user->email = 'ejemplo@correo.com';
    $user->name = 'Nombre de Ejemplo';
    $user->password = 'contraseña';
    $user->save();
    return dd($user);
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/products', [App\Http\Controllers\ProductController::class, 'index'])->name('productos.list');
Route::get('/checkout', function () {
    return view('checkout');
});