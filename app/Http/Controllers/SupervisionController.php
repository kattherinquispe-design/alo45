<?php

namespace App\Http\Controllers;

use App\Models\Falta;
use App\Models\Unidad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SupervisionController extends Controller
{
    /**
     * Página principal de supervisión por categoría.
     */
    public function index(Request $request): Response
    {
        $categoria = $request->string('categoria')->toString() ?: 'supervision';
        $search    = $request->string('search')->trim()->toString();

        // Validar categoría
        if (! array_key_exists($categoria, Unidad::CATEGORIAS)) {
            $categoria = 'supervision';
        }

        // Buscar unidad por código exacto dentro de la categoría
        $unidadEncontrada = null;
        if ($search !== '') {
            $unidadEncontrada = Unidad::with(['conductor', 'faltas' => fn ($q) => $q->orderByDesc('fecha_falta')])
                ->where('categoria', $categoria)
                ->whereRaw('UPPER(codigo) = ?', [strtoupper($search)])
                ->first();

            // Si no encuentra en la categoría, buscar en todas
            if (! $unidadEncontrada) {
                $unidadEncontrada = Unidad::with(['conductor', 'faltas' => fn ($q) => $q->orderByDesc('fecha_falta')])
                    ->whereRaw('UPPER(codigo) = ?', [strtoupper($search)])
                    ->first();
            }
        }

        // Últimas faltas de la categoría (historial general)
        $historial = Falta::with(['unidad', 'conductor'])
            ->whereHas('unidad', fn ($q) => $q->where('categoria', $categoria))
            ->orderByDesc('fecha_falta')
            ->limit(30)
            ->get()
            ->map(fn (Falta $f) => [
                'id'           => $f->id,
                'unidad_codigo'=> $f->unidad->codigo ?? '—',
                'conductor'    => $f->conductor->nombre ?? '—',
                'tipo'         => $f->tipo,
                'tipo_label'   => $f->tipo_label,
                'tipo_color'   => Falta::TIPO_COLORS[$f->tipo] ?? '',
                'descripcion'  => $f->descripcion,
                'supervisor'   => $f->supervisor,
                'fecha_falta'  => $f->fecha_falta->format('d/m/Y H:i'),
            ]);

        // Stats rápidas
        $stats = [];
        foreach (array_keys(Falta::TIPOS) as $tipo) {
            $stats[$tipo] = Falta::where('tipo', $tipo)
                ->whereHas('unidad', fn ($q) => $q->where('categoria', $categoria))
                ->count();
        }

        return Inertia::render('Supervision/Index', [
            'categoria'        => $categoria,
            'categorias'       => Unidad::CATEGORIAS,
            'search'           => $search,
            'unidadEncontrada' => $unidadEncontrada ? [
                'id'        => $unidadEncontrada->id,
                'codigo'    => $unidadEncontrada->codigo,
                'placa'     => $unidadEncontrada->placa,
                'categoria' => $unidadEncontrada->categoria,
                'estado'    => $unidadEncontrada->estado,
                'marca'     => $unidadEncontrada->marca,
                'modelo'    => $unidadEncontrada->modelo,
                'color'     => $unidadEncontrada->color,
                'anio'      => $unidadEncontrada->anio,
                'conductor' => $unidadEncontrada->conductor ? [
                    'id'      => $unidadEncontrada->conductor->id,
                    'nombre'  => $unidadEncontrada->conductor->nombre,
                    'dni'     => $unidadEncontrada->conductor->dni,
                    'telefono'=> $unidadEncontrada->conductor->telefono,
                ] : null,
                'faltas'    => $unidadEncontrada->faltas->map(fn (Falta $f) => [
                    'id'          => $f->id,
                    'tipo'        => $f->tipo,
                    'tipo_label'  => $f->tipo_label,
                    'tipo_color'  => Falta::TIPO_COLORS[$f->tipo] ?? '',
                    'descripcion' => $f->descripcion,
                    'supervisor'  => $f->supervisor,
                    'fecha_falta' => $f->fecha_falta->format('d/m/Y H:i'),
                ])->values(),
            ] : null,
            'historial' => $historial,
            'stats'     => $stats,
            'tipos'     => Falta::TIPOS,
        ]);
    }

    /**
     * Registrar una falta a una unidad.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'unidad_id'   => ['required', 'exists:unidades,id'],
            'tipo'        => ['required', 'in:observacion,falta_grave,expulsado,tarifa_negociable,libre'],
            'descripcion' => ['required', 'string', 'max:1000'],
        ]);

        $unidad = Unidad::findOrFail($data['unidad_id']);

        Falta::create([
            'unidad_id'    => $unidad->id,
            'conductor_id' => $unidad->conductor_id,
            'tipo'         => $data['tipo'],
            'descripcion'  => $data['descripcion'],
            'supervisor'   => auth()->user()->name,
            'fecha_falta'  => now(),
        ]);

        return back()->with('success', 'Falta registrada correctamente.');
    }

    /**
     * Eliminar una falta.
     */
    public function destroyFalta(Falta $falta): RedirectResponse
    {
        $falta->delete();
        return back()->with('success', 'Falta eliminada.');
    }
}
