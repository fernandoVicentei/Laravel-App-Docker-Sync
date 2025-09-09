<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use Illuminate\Support\Facades\Storage;

class EmpresaController extends Controller
{
    public function index()
    {
        $empresa = Empresa::firstOrCreate(
        ['id' => 1],
        [
            'qr' => null,
            'telefono'   => null
        ]
        ); // solo 1 registro
        return view('empresa.index', compact('empresa'));
    }

    public function update(Request $request)
    {
        $empresa = Empresa::first();
        
        $request->validate([
            'qr' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'telefono' => 'nullable'
        ]);

        if ($request->hasFile('qr')) {
            // Borrar logo anterior si existe
            if ($empresa->qr && Storage::disk('public')->exists($empresa->qr)) {
                Storage::disk('public')->delete($empresa->qr);
            }

            // Guardar nuevo logo
            $path = $request->file('qr')->store('logos', 'public');
            $empresa->qr = $path;
        }
        $empresa->telefono = $request?->telefono;
        $empresa->save();

        return back()->with('success', 'Logo actualizado correctamente.');
    }

    public function destroy()
    {
        $empresa = Empresa::first();

        if ($empresa->qr && Storage::disk('public')->exists($empresa->qr)) {
            Storage::disk('public')->delete($empresa->qr);
            $empresa->qr = null;
            $empresa->save();
        }

        return back()->with('success', 'Logo eliminado correctamente.');
    }
}