<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\MensajeController;

use App\Models\Mensaje;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hola', function () {
    return view('hola');
});

Route::get('/formulario', function () {
    return view('formulario');
});

Route::post('/guardar-mensaje', [MensajeController::class, 'guardar']);

Route::get('/mensajes', function () {
    $mensajes = \App\Models\Mensaje::all(); 
    return view('mensajes', ['mensajes' => $mensajes]);
});


Route::get('/editar/{id}', function ($id) {
    $mensaje = \App\Models\Mensaje::findOrFail($id);
    return view('editar', ['mensaje' => $mensaje]);
});


Route::post('/editar/{id}', function (Request $request, $id) {
    $request->validate([
        'nombre' => 'required',
        'mensaje' => 'required'
    ]);

    $mensaje = \App\Models\Mensaje::findOrFail($id);
    $mensaje->update([
        'nombre' => $request->input('nombre'),
        'mensaje' => $request->input('mensaje')
    ]);

    return redirect('/mensajes')->with('exito', 'Mensaje actualizado 😎');
});
Route::get('/eliminar/{id}', function ($id) {
    $mensaje = \App\Models\Mensaje::findOrFail($id);
    $mensaje->delete();

    return redirect('/mensajes')->with('exito', 'Mensaje eliminado correctamente 🗑️');
});
