<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Historial;

class HistorialController extends Controller
{
    public function show($id)
    {
        $user = User::findOrFail($id);
        $historial = Historial::where('user_id', $id)->first(); // Fetch the historial by user_id

        return view('medico.ver_historial', compact('user', 'historial'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $historial = Historial::where('user_id', $id)->first(); // Fetch the historial by user_id

        return view('medico.editar_historial', compact('user', 'historial'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $historial = Historial::where('user_id', $id)->first(); // Fetch the historial by user_id

        // Update the historial with the request data
        $historial->update($request->all());

        return redirect()->route('historial.show', ['id' => $user->id])->with('success', 'Historial actualizado correctamente.');
    }

    public function store(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $historial = new Historial($request->all());
        $historial->user_id = $user->id; // Set the user_id for the historial
        $historial->save();

        return redirect()->route('historial.show', ['id' => $user->id])->with('success', 'Historial creado correctamente.');
    }
}
?>
