<?php

namespace App\Http\Controllers;

use App\Models\Unidad;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UnidadController extends Controller
{
    public function index(Request $request): Response
    {
        $categoria = $request->string('categoria')->toString();
        $search = $request->string('search')->trim()->toString();

        $query = Unidad::query()->with('conductor');

        if ($categoria && array_key_exists($categoria, Unidad::CATEGORIAS)) {
            $query->where('categoria', $categoria);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                // Búsqueda exacta por código de unidad
                $q->whereRaw('UPPER(codigo) = ?', [strtoupper($search)])
                    // O búsqueda parcial por placa o conductor
                    ->orWhere('placa', 'like', "%{$search}%")
                    ->orWhereHas('conductor', function ($cq) use ($search) {
                        $cq->where('nombre', 'like', "%{$search}%")
                            ->orWhere('dni', 'like', "%{$search}%");
                    });
            });
        }

        $stats = ['total' => Unidad::count()];
        foreach (array_keys(Unidad::CATEGORIAS) as $cat) {
            $stats[$cat] = Unidad::where('categoria', $cat)->count();
        }

        return Inertia::render('Unidades/Index', [
            'unidades' => $query->orderBy('codigo')->paginate(30)->withQueryString(),
            'filters' => [
                'categoria' => $categoria ?: null,
                'search' => $search ?: null,
            ],
            'stats' => $stats,
            'categorias' => Unidad::CATEGORIAS,
        ]);
    }
}
