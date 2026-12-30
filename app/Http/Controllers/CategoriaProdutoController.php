<?php

namespace App\Http\Controllers;



use App\Models\CategoriaProduto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaProdutoController extends Controller
{
    public function index()
    {
        $categorias = CategoriaProduto::orderBy('nome')
            ->paginate(15);

        return view('categorias-produtos.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias-produtos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100', 'unique:categorias_produtos,nome'],
            'descricao' => ['nullable', 'string'],
        ]);

        $dados['ativo'] = true;

        CategoriaProduto::create($dados);

        return redirect()
            ->route('categorias-produtos.index')
            ->with('sucesso', 'Categoria cadastrada com sucesso!');
    }

    public function edit(CategoriaProduto $categoriaProduto)
    {
        return view('categorias-produtos.edit', compact('categoriaProduto'));
    }

    public function update(Request $request, CategoriaProduto $categoriaProduto)
    {
        $dados = $request->validate([
            'nome' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias_produtos', 'nome')
                    ->ignore($categoriaProduto->id),
            ],
            'descricao' => ['nullable', 'string'],
        ]);

        $categoriaProduto->update($dados);

        return redirect()
            ->route('categorias-produtos.index')
            ->with('sucesso', 'Categoria actualizada com sucesso!');
    }

    public function alternarEstado(CategoriaProduto $categoriaProduto)
    {
        $categoriaProduto->update([
            'ativo' => !$categoriaProduto->ativo,
        ]);

        return redirect()
            ->route('categorias-produtos.index')
            ->with('sucesso', 'Estado da categoria alterado com sucesso!');
    }
}
