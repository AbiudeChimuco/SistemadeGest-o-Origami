<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Activitylog\Models\Activity;

class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Activity::with(['causer', 'subject'])
            ->latest('created_at');

        // Filtrar por utilizador
        if ($request->filled('utilizador')) {
            $consulta->where('causer_id', $request->utilizador);
        }

        // Filtrar por operação
        if ($request->filled('evento')) {
            $consulta->where('event', $request->evento);
        }

        // Filtrar por módulo
        if ($request->filled('modulo')) {
            $consulta->where('subject_type', $request->modulo);
        }

        $atividades = $consulta->paginate(15)->withQueryString();

        $utilizadores = User::orderBy('name')->get();

        $modulos = Activity::whereNotNull('subject_type')
            ->distinct()
            ->pluck('subject_type');

        return view('auditoria.index', compact(
            'atividades',
            'utilizadores',
            'modulos'
        ));
    }
}
