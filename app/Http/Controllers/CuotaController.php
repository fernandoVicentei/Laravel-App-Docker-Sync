<?php

namespace App\Http\Controllers;

use App\Models\Cuota;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class CuotaController extends Controller
{
    public function index(Request $request)
    {
        $query = Cuota::query()->with(['cliente', 'usuario']);

        // Búsqueda por cliente
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->whereHas('cliente', function($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido', 'like', "%{$search}%")
                  ->orWhere('codigoIdentificador', 'like', "%{$search}%");
            });
        }
        
        // Filtro por estado
        if ($request->has('estado') && !empty($request->estado)) {
            $query->where('estado', $request->estado);
        }
        
        $cuotas = $query->orderBy('created_at', 'desc')->paginate(10);
        
        // Estadísticas para los badges
        $estadisticas = [
            'pendiente' => Cuota::where('estado', 'pendiente')->count(),
            'pagado' => Cuota::where('estado', 'pagado')->count(),
            'parcial' => Cuota::where('estado', 'parcial')->count(),
            'vencido' => Cuota::where('estado', 'vencido')->count(),
            'cancelado' => Cuota::where('estado', 'cancelado')->count(),
        ];
        
        // Si es una petición AJAX, devolver JSON
        if ($request->ajax()) {
            return response()->json([
                'cuotas' => $cuotas,
                'estadisticas' => $estadisticas
            ]);
        }
        
        $clientes = Cliente::all();
        return view('cuotas.index', compact('cuotas', 'estadisticas', 'clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'monto_pagar' => 'required|numeric|min:0',
            'fecha_estimada_pago' => 'required|date',
            'estado' => 'required|in:pendiente,pagado,parcial,vencido,cancelado',
            'cliente_type' => 'required|in:existente,nuevo'
        ]);

        try {
            DB::beginTransaction();
            
            // Manejar según el tipo de cliente
            if ($request->cliente_type === 'nuevo') {
                $request->validate([
                    'new_cliente.nombre' => 'required|string|max:100',
                    'new_cliente.apellido' => 'required|string|max:100',
                    'new_cliente.codigoIdentificador' => 'required|string|max:50|unique:clientes,codigoIdentificador',
                    'new_cliente.telefono' => 'nullable|string'
                ]);
                
                // Crear nuevo cliente
                $cliente = Cliente::create([
                    'nombre' => $request->new_cliente['nombre'],
                    'apellido' => $request->new_cliente['apellido'],
                    'codigoIdentificador' => $request->new_cliente['codigoIdentificador'],
                    'telefono' => $request->new_cliente['telefono'] ?? null
            ]);
            
                $clienteId = $cliente->id;
            } else {
                $request->validate([
                    'cliente_id' => 'required|exists:clientes,id'
                ]);
                
                $clienteId = $request->cliente_id;
            }

            // Crear la cuota
            $cuota = Cuota::create([
                'cliente_id' => $clienteId,
                'user_id' => auth()->id(),
                'monto_pagar' => $request->monto_pagar,
                'fecha_estimada_pago' => $request->fecha_estimada_pago,
                'estado' => $request->estado
            ]);

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Cuota creada exitosamente.',
                'cuota' => $cuota->load('cliente', 'usuario')
            ]);
        
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la cuota: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(Cuota $cuota)
    {
        $cuota->load(['cliente']);
        return response()->json($cuota);
    }

    public function update(Request $request, Cuota $cuota)
    {
        $request->validate([
            'cliente_id' => 'required',
            'monto_pagar' => 'required|numeric|min:0',
            'fecha_estimada_pago' => 'required|date',
            'estado' => 'required|in:pendiente,pagado'
        ]);

        try {
            DB::beginTransaction();
            
            // Preparar los datos para actualizar
            $datosActualizacion = $request->only(['cliente_id', 'monto_pagar', 'fecha_estimada_pago', 'estado']);
            if ($request->estado == 'pendiente') {
                $datosActualizacion['fecha_pago_real'] = null;
            } else {
                $datosActualizacion['fecha_pago_real'] = now();
            }
            $cuota->update($datosActualizacion);

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Cuota actualizada exitosamente.',
                'cuota' => $cuota->load('cliente')
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la cuota: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Cuota $cuota)
    {
        try {
            DB::beginTransaction();
            
            $cuota->delete();

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Cuota eliminada exitosamente.'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la cuota: ' . $e->getMessage()
            ], 500);
        }
    }

    public function registrarPago(Request $request, Cuota $cuota)
    {
        $request->validate([
            'monto' => 'required|numeric|min:0|max:' . ($cuota->monto_pagar - $cuota->monto_pagado),
            'metodo_pago' => 'required|in:efectivo,transferencia,tarjeta,otros',
            'referencia_pago' => 'nullable|string',
            'fecha_pago' => 'required|date',
            'observaciones' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();
            
            // Lógica de registro de pago aquí...
            // (Mantén tu código existente para procesar pagos)

            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Pago registrado exitosamente.'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar el pago: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getCuotarForClient(Request $request,  $codigoVerificador) {
         try {
            $cliente = Cliente::where('codigoIdentificador', $codigoVerificador)
                ->first();
            if (!$cliente) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cliente no encontrado'
                ], Response::HTTP_NOT_FOUND);
            }
            $cuotas = Cuota::with(['cliente' => function($query) {
                    $query->select('id', 'codigoIdentificador', 'nombre', 'apellido');
                }])
                ->where('cliente_id', $cliente->id)
                ->where('estado', 'pendiente')
                ->get();
            return response()->json([
                'success' => true,
                'cliente' => $cliente,
                'cuotas' => $cuotas
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}