<?php

namespace App\Http\Controllers;

use App\Models\Cuota;
use App\Models\Cliente;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Cliente::query()->with(['cuotas']);
        
        // Búsqueda
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido', 'like', "%{$search}%")
                  ->orWhere('codigoIdentificador', 'like', "%{$search}%")
                  ->orWhere('telefono', 'like', "%{$search}%");
            });
        }
        // Si es una petición AJAX, devolver solo el contenido necesario
        if ($request->ajax()) {
            $clientes = $query->orderBy('created_at', 'desc')->get();
            return response()->json([
                'clientes' => $clientes,                
                'search' => $request->search
            ]);
        }
        $clientes = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('cliente.index', compact('clientes'));
    }
    public function show(Cliente $cliente)
    {
        return response()->json($cliente);
    }

    public function edit(Cliente $cliente)
    {
        return response()->json($cliente);
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'codigoIdentificador' => 'required|string|unique:clientes,codigoIdentificador,' . $cliente->id,
            'telefono' => 'nullable|string|max:20'
        ]);

        try {
            DB::beginTransaction();
            
            $cliente->update($request->all());

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Cliente actualizado exitosamente.',
                'cliente' => $cliente
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el cliente: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Cliente $cliente)
    {
        try {
            DB::beginTransaction();
            
            $cliente->delete();

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Cliente eliminado exitosamente.'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el cliente: ' . $e->getMessage()
            ], 500);
        }
    }
}