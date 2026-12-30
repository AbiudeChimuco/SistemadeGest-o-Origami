<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class UtilizadorController extends Controller
{
    public function index()
    {
        $utilizadores = User::with('roles')
            ->latest()
            ->paginate(10);

        return view('utilizadores.index', compact('utilizadores'));
    }

    public function create()
    {
        $perfis = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('utilizadores.create', compact('perfis'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'perfil' => ['required', 'exists:roles,name'],
        ]);

        $utilizador = User::create([
            'name' => $dados['name'],
            'email' => $dados['email'],
            'password' => Hash::make($dados['password']),
        ]);

        $utilizador->assignRole($dados['perfil']);

        return redirect()
            ->route('utilizadores.index')
            ->with('sucesso', 'Utilizador criado com sucesso!');
    }

    public function edit(User $utilizador)
    {
        $perfis = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('utilizadores.edit', compact('utilizador', 'perfis'));
    }

    public function update(Request $request, User $utilizador)
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($utilizador->id),
            ],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'perfil' => ['required', 'exists:roles,name'],
        ]);

        $utilizador->update([
            'name' => $dados['name'],
            'email' => $dados['email'],
        ]);

        if (!empty($dados['password'])) {
            $utilizador->update([
                'password' => Hash::make($dados['password']),
            ]);
        }

        $utilizador->syncRoles([$dados['perfil']]);

        return redirect()
            ->route('utilizadores.index')
            ->with('sucesso', 'Utilizador actualizado com sucesso!');
    }
    
    public function alternarEstado(User $utilizador)
    {
        // Impedir que o utilizador desactive a própria conta
        if (auth()->id() === $utilizador->id) {
            return redirect()
                ->route('utilizadores.index')
                ->with('erro', 'Não podes desactivar a tua própria conta.');
        }

        // Alterar o estado da conta
        $utilizador->activo = !$utilizador->activo;
        $utilizador->save();

        $mensagem = $utilizador->activo
            ? 'Utilizador activado com sucesso!'
            : 'Utilizador desactivado com sucesso!';

        return redirect()
            ->route('utilizadores.index')
            ->with('sucesso', $mensagem);
    }

}
