<?php

namespace App\Http\Controllers;


use App\Models\CategoriaProduto;
use App\Models\Produto;
use App\Models\ProdutoUnidade;
use App\Models\UnidadeMedida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProdutoController extends Controller
{
    public function index(Request $request)
    {
        $produtos = Produto::with(['categoria', 'unidadeBase'])
            ->when($request->filled('pesquisa'), function ($query) use ($request) {
                $pesquisa = $request->pesquisa;

                $query->where(function ($subquery) use ($pesquisa) {
                    $subquery->where('nome', 'like', "%{$pesquisa}%")
                        ->orWhere('codigo', 'like', "%{$pesquisa}%")
                        ->orWhere('codigo_barras', 'like', "%{$pesquisa}%");
                });
            })
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString();

        return view('produtos.index', compact('produtos'));
    }

    public function create()
    {
        $categorias = CategoriaProduto::where('ativo', true)
            ->orderBy('nome')
            ->get();

        $unidades = UnidadeMedida::where('ativo', true)
            ->orderBy('nome')
            ->get();

        return view('produtos.create', compact('categorias', 'unidades'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'categoria_produto_id' => [
                'required',
                'exists:categorias_produtos,id',
            ],

            'unidade_base_id' => [
                'required',
                'exists:unidades_medida,id',
            ],

            'codigo' => [
                'required',
                'string',
                'max:50',
                'unique:produtos,codigo',
            ],

            'codigo_barras' => [
                'nullable',
                'string',
                'max:100',
                'unique:produtos,codigo_barras',
            ],

            'nome' => [
                'required',
                'string',
                'max:150',
            ],

            'descricao' => [
                'nullable',
                'string',
            ],

            'controlar_estoque' => [
                'required',
                'boolean',
            ],

            'estoque_minimo' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        // Por padrão, o preço progressivo fica desactivado.
        $dados['permite_preco_progressivo'] =
            $request->boolean('permite_preco_progressivo');

        $categoria = CategoriaProduto::findOrFail(
            $dados['categoria_produto_id']
        );

        $unidade = UnidadeMedida::findOrFail(
            $dados['unidade_base_id']
        );

        if (!$categoria->ativo || !$unidade->ativo) {
            return back()
                ->withInput()
                ->withErrors([
                    'categoria_produto_id' =>
                        'A categoria ou unidade seleccionada está inactiva.',
                ]);
        }

        DB::transaction(function () use ($dados) {
            $produto = Produto::create([
                ...$dados,
                'ativo' => true,
            ]);

            // A unidade base é também a unidade inicial
            // de compra e venda do produto.
            ProdutoUnidade::create([
                'produto_id' => $produto->id,
                'unidade_medida_id' => $produto->unidade_base_id,
                'fator_conversao' => 1,
                'permite_compra' => true,
                'permite_venda' => true,
                'principal_compra' => true,
                'principal_venda' => true,
                'ativo' => true,
            ]);
        });

        return redirect()
            ->route('produtos.index')
            ->with('sucesso', 'Produto cadastrado com sucesso!');
    }

    public function edit(Produto $produto)
    {
        $categorias = CategoriaProduto::where('ativo', true)
            ->orderBy('nome')
            ->get();

        $unidades = UnidadeMedida::where('ativo', true)
            ->orderBy('nome')
            ->get();

        $produto->load(['categoria', 'unidadeBase', 'unidades.precos']);

        return view('produtos.edit', compact(
            'produto',
            'categorias',
            'unidades'
        ));
    }

    public function update(Request $request, Produto $produto)
    {
        $dados = $request->validate([
            'categoria_produto_id' => [
                'required',
                'exists:categorias_produtos,id',
            ],

            'codigo' => [
                'required',
                'string',
                'max:50',
                Rule::unique('produtos', 'codigo')->ignore($produto->id),
            ],

            'codigo_barras' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('produtos', 'codigo_barras')->ignore($produto->id),
            ],

            'nome' => [
                'required',
                'string',
                'max:150',
            ],

            'descricao' => [
                'nullable',
                'string',
            ],

            'controlar_estoque' => [
                'required',
                'boolean',
            ],

            'estoque_minimo' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        // Permite activar ou desactivar o preço progressivo.
        // Se o campo não for enviado, fica desactivado.
        $dados['permite_preco_progressivo'] =
            $request->boolean('permite_preco_progressivo');

        $produto->update($dados);

        return redirect()
            ->route('produtos.index')
            ->with('sucesso', 'Produto actualizado com sucesso!');
    }

    public function alternarEstado(Produto $produto)
    {
        $produto->update([
            'ativo' => !$produto->ativo,
        ]);

        return redirect()
            ->route('produtos.index')
            ->with('sucesso', 'Estado do produto alterado com sucesso!');
    }
}
