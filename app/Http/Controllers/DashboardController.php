<?php

namespace App\Http\Controllers;

use App\Models\Conductor;
use App\Models\Unidad;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $stats = [
            'total_unidades' => Unidad::count(),
            'total_conductores' => Conductor::count(),
        ];

        foreach (array_keys(Unidad::CATEGORIAS) as $categoria) {
            $stats['categorias'][$categoria] = Unidad::where('categoria', $categoria)->count();
        }

        $stats['activos'] = Unidad::where('estado', 'activo')->count();
        $stats['mantenimiento'] = Unidad::where('estado', 'mantenimiento')->count();

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'categorias' => Unidad::CATEGORIAS,
        ]);
    }
}
