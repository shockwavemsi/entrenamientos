<?php

namespace App\Http\Controllers;

use App\Models\PlanEntrenamiento;
use App\Models\SesionEntrenamiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesionEntrenamientoController extends Controller
{
    /**
     * API: devolver sesiones en JSON
     */
    public function index(Request $request)
    {
        $idCiclista = Auth::id();

        // Leer offset y limit de la URL
        $offset = $request->query('offset', 0);
        $limit = $request->query('limit', 10);

        // Obtener los planes del ciclista
        $planes = PlanEntrenamiento::where('id_ciclista', $idCiclista)->pluck('id');

        // Obtener sesiones paginadas
        $sesiones = SesionEntrenamiento::whereIn('id_plan', $planes)
            ->orderBy('fecha', 'desc')
            ->offset($offset)
            ->limit($limit)
            ->get();

        return response()->json($sesiones);
    }

    public function destroySesionEntrenamiento($id)
    {
        $sesion = SesionEntrenamiento::findOrFail($id);
        $sesion->delete();

        return response()->json(['message' => 'Sesión eliminada correctamente']);
    }

    /**
     * Vista HTML que mostrará las sesiones
     */
    public function mostrarSesiones()
    {
        return view('menu.sesionEntrenamiento');
    }

    /**
     * API: Devuelve los datos básicos de una sesión específica (sin relaciones completas)
     */
    public function buscarSesion($id)
    {
        $userId = auth()->id();

        $sesion = SesionEntrenamiento::select('id', 'id_plan', 'fecha', 'nombre', 'descripcion', 'completada')
            ->whereHas('plan', function ($q) use ($userId) {
                $q->where('id_ciclista', $userId);
            })
            ->find($id);

        if (!$sesion) {
            return response()->json(['error' => 'Sesión no encontrada'], 404);
        }

        return response()->json($sesion);
    }

    public function create()
    {
        // Obtener los planes del ciclista logueado
        $planes = PlanEntrenamiento::where('id_ciclista', Auth::id())->get();

        return view('form.sesionCrear', compact('planes'));
    }

    /**
     * Guardar sesión
     */
    public function store(Request $request)
    {
        SesionEntrenamiento::create([
            'id_ciclista' => Auth::id(),
            'id_plan' => $request->id_plan,
            'nombre' => $request->nombre,
            'fecha' => $request->fecha,
            'descripcion' => $request->descripcion,
            'completada' => false
        ]);
        return redirect('/sesion');
    }

    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
}
