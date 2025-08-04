<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use Illuminate\Http\Request;

class MensajeController extends Controller
{
   public function guardar(Request $request)
{
    $request->validate([
        'nombre' => 'required',
        'mensaje' => 'required',
    ]);

    Mensaje::create([
        'nombre' => $request->nombre,
        'mensaje' => $request->mensaje,
    ]);

    return redirect('/formulario')->with('exito', 'Mensaje enviado correctamente 😎');
}

}
