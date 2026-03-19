<?php

use Illuminate\Support\Facades\Route;
use App\Http\controllers\ProductController;
use App\Http\controllers\AuthController;




Route::get('/', function () {
    return view('welcome');
});
//usar las rutas con el nombre de los metodos del controlador(Protegido por inicio de sesion)
Route::middleware(['auth'])->group(function () {
    Route::resource('productos',ProductController::class);
});

//ruta para el catalogo de libros
Route::get('/home', [
    ProductController::class, 'home'
])->name('home');


// Ruta para obtener la vista de la actualizacion
Route::get('/productos/{id}/edit', [
    ProductController::class, 'edit'
])->name('productos.edit');

//ruta para actualizar el registro
Route::put('/productos/{id}',[
    ProductController::class, 'update'
])->name('producto.update');

//ruta para regresar a la vista del registro
Route::get('/registro',[
    AuthController::class, 'registerForm'
])->name('registro');

//ruta para guardar el registro de usuario
Route::post('/registro',[
    AuthController::class, 'register'
])->name('registro.store');

//ruta para regresar la vista de inicio de sesion
Route::post('/acceso',[
    AuthController::class, 'login'
])->name('acceso.store');

//ruta para  inicio de sesion
Route::get('/acceso',[
    AuthController::class, 'loginForm'
])->name('acceso');

//Ruta para cerrar sesion
Route::post('/cerrar', [
    AuthController::class, 'logout'
])->name('cerrar');

//Ruta para 
Route::middleware(['auth', 'admin'])->group(function () {
    //Ruta para panel de admin
    Route::get('/admin-dashboard', [
    AuthController::class, 'adminDashboard'
    ])->name('admin-dashboard');
});






