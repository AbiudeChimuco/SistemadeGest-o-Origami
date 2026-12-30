<?php

namespace App\Http\Controllers;


use App\Models\Produto;
use App\Models\ProdutoUnidade;
use App\Models\UnidadeMedida;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProdutoUnidadeController extends Controller
{
    /**
     * Listar as unidades associadas a um produto.
     */
    public function index(Produto $produto)
    {
        $unidades = $produto->unidades()
            ->with('unidadeMedida')
            ->orderBy('id')
            ->get();

        return view('produtos.unidades.index', compact(
            'produto',
            'unidades'
        ));
    }

    /**
     * Guardar uma nova unidade para o produto.
     */
    public function store(Request $request, Produto $produto)
    {
        $dados = $request->validate([
            'unidade_medida_id' => [
                'required',
                'exists:unidades_medida,id',
                Rule::unique('produto_unidades', 'unidade_medida_id')
                    ->where('produto_id', $produto->id),
            ],
            'fator_conversao' => [
                'required',
                'numeric',
                'gt:0',
                'max:999999999',
            ],
            'permite_compra' => ['required', 'boolean'],
            'permite_venda' => ['required', 'boolean'],
            'permite_preco_progressivo' => ['required', 'boolean'],
        ]);

        $unidade = UnidadeMedida::findOrFail(
            $dados['unidade_medida_id']
        );

        if (!$unidade->ativo) {
            return back()->withInput()->withErrors([
                'unidade_medida_id' => 'A unidade seleccionada está inactiva.',
            ]);
        }

        if (!$dados['permite_compra'] && !$dados['permite_venda']) {
            return back()->withInput()->withErrors([
                'permite_compra' => 'A unidade deve permitir compra ou venda.',
            ]);
        }

        if (!$dados['permite_venda']) {
            $dados['permite_preco_progressivo'] = false;
        }

        ProdutoUnidade::create([
            'produto_id' => $produto->id,
            'unidade_medida_id' => $dados['unidade_medida_id'],
            'fator_conversao' => $dados['fator_conversao'],
            'permite_compra' => $dados['permite_compra'],
            'permite_venda' => $dados['permite_venda'],
            'permite_preco_progressivo' => $dados['permite_preco_progressivo'],
            'principal_compra' => false,
            'principal_venda' => false,
            'ativo' => true,
        ]);

        return redirect()
            ->route('produtos.unidades.index', $produto)
            ->with('sucesso', 'Unidade adicionada com sucesso!');
    }

    /**
     * Alterar uma unidade associada ao produto.
     */
    public function update(
        Request $request,
        Produto $produto,
        ProdutoUnidade $produtoUnidade
    ) {
        abort_unless(
            $produtoUnidade->produto_id === $produto->id,
            404
        );

        $dados = $request->validate([
            'fator_conversao' => [
                'required',
                'numeric',
                'gt:0',
                'max:999999999',
            ],
            'permite_compra' => ['required', 'boolean'],
            'permite_venda' => ['required', 'boolean'],
            'permite_preco_progressivo' => ['required', 'boolean'],
        ]);

        if (!$dados['permite_compra'] && !$dados['permite_venda']) {
            return back()->withErrors([
                'permite_compra' => 'A unidade deve permitir compra ou venda.',
            ]);
        }

        if (!$dados['permite_venda']) {
            $dados['permite_preco_progressivo'] = false;
        }

        $produtoUnidade->update($dados);

        return redirect()
            ->route('produtos.unidades.index', $produto)
            ->with('sucesso', 'Unidade actualizada com sucesso!');
    }

    /**
     * Activar ou desactivar uma unidade.
     */
    public function alternarEstado(
        Produto $produto,
        ProdutoUnidade $produtoUnidade
    ) {
        abort_unless(
            $produtoUnidade->produto_id === $produto->id,
            404
        );

        $produtoUnidade->update([
            'ativo' => !$produtoUnidade->ativo,
        ]);

        return redirect()
            ->route('produtos.unidades.index', $produto)
            ->with('sucesso', 'Estado da unidade alterado com sucesso!');
    }
}
