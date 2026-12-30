<?php

namespace App\Http\Controllers;


use App\Models\Produto;
use App\Models\ProdutoUnidade;
use App\Models\PrecoProdutoUnidade;
use Illuminate\Http\Request;

class PrecoProdutoUnidadeController extends Controller
{
    /**
     * Listar os preços de uma unidade do produto.
     */
    public function index(Produto $produto, ProdutoUnidade $produtoUnidade)
    {
        $this->validarRelacionamento($produto, $produtoUnidade);

        $produtoUnidade->load('unidadeMedida');

        $precos = $produtoUnidade->precos()
            ->orderByDesc('vigencia_inicio')
            ->paginate(10);

        return view('produtos.precos.index', compact(
            'produto',
            'produtoUnidade',
            'precos'
        ));
    }

    /**
     * Registar um novo preço.
     */
    public function store(
        Request $request,
        Produto $produto,
        ProdutoUnidade $produtoUnidade
    ) {
        $this->validarRelacionamento($produto, $produtoUnidade);

        abort_unless($produtoUnidade->permite_venda, 403);

        $tipoPreco = $produtoUnidade->permite_preco_progressivo
            ? 'acrescimo_quantidade'
            : 'fixo';

        $dados = $this->validarDados($request, $tipoPreco);

        if ($this->existeSobreposicao(
            $produtoUnidade,
            $dados['vigencia_inicio'],
            $dados['vigencia_fim'] ?? null
        )) {
            return back()->withInput()->withErrors([
                'vigencia_inicio' => 'Já existe um preço activo para este período. Termine ou desactive o preço anterior primeiro.',
            ]);
        }

        PrecoProdutoUnidade::create([
            'produto_unidade_id' => $produtoUnidade->id,
            'tipo_preco' => $tipoPreco,
            'preco_base' => $dados['preco_base'],
            'acrescimo_por_unidade' => $tipoPreco === 'acrescimo_quantidade'
                ? $dados['acrescimo_por_unidade']
                : null,
            'vigencia_inicio' => $dados['vigencia_inicio'],
            'vigencia_fim' => $dados['vigencia_fim'] ?? null,
            'ativo' => true,
        ]);

        return redirect()
            ->route('produtos.precos.index', [$produto, $produtoUnidade])
            ->with('sucesso', 'Preço registado com sucesso!');
    }

    /**
     * Actualizar um preço existente.
     */
    public function update(
        Request $request,
        Produto $produto,
        ProdutoUnidade $produtoUnidade,
        PrecoProdutoUnidade $preco
    ) {
        $this->validarRelacionamento($produto, $produtoUnidade);

        abort_unless(
            $preco->produto_unidade_id === $produtoUnidade->id,
            404
        );

        abort_unless($produtoUnidade->permite_venda, 403);

        $tipoPreco = $produtoUnidade->permite_preco_progressivo
            ? 'acrescimo_quantidade'
            : 'fixo';

        $dados = $this->validarDados($request, $tipoPreco);

        if ($preco->ativo && $this->existeSobreposicao(
            $produtoUnidade,
            $dados['vigencia_inicio'],
            $dados['vigencia_fim'] ?? null,
            $preco->id
        )) {
            return back()->withInput()->withErrors([
                'vigencia_inicio' => 'As novas datas coincidem com o período de outro preço activo.',
            ]);
        }

        $preco->update([
            'tipo_preco' => $tipoPreco,
            'preco_base' => $dados['preco_base'],
            'acrescimo_por_unidade' => $tipoPreco === 'acrescimo_quantidade'
                ? $dados['acrescimo_por_unidade']
                : null,
            'vigencia_inicio' => $dados['vigencia_inicio'],
            'vigencia_fim' => $dados['vigencia_fim'] ?? null,
        ]);

        return redirect()
            ->route('produtos.precos.index', [$produto, $produtoUnidade])
            ->with('sucesso', 'Preço actualizado com sucesso!');
    }

    /**
     * Activar ou desactivar um preço.
     */
    public function alternarEstado(
        Produto $produto,
        ProdutoUnidade $produtoUnidade,
        PrecoProdutoUnidade $preco
    ) {
        $this->validarRelacionamento($produto, $produtoUnidade);

        abort_unless(
            $preco->produto_unidade_id === $produtoUnidade->id,
            404
        );

        if (!$preco->ativo) {
            if (!$produtoUnidade->permite_venda) {
                return back()->withErrors([
                    'preco' => 'Esta unidade não está configurada para venda.',
                ]);
            }

            if ($this->existeSobreposicao(
                $produtoUnidade,
                $preco->vigencia_inicio->format('Y-m-d'),
                $preco->vigencia_fim?->format('Y-m-d'),
                $preco->id
            )) {
                return back()->withErrors([
                    'preco' => 'Não é possível activar este preço porque existe outro preço activo com validade coincidente.',
                ]);
            }
        }

        $preco->update([
            'ativo' => !$preco->ativo,
        ]);

        $mensagem = $preco->ativo
            ? 'Preço activado com sucesso!'
            : 'Preço desactivado com sucesso!';

        return redirect()
            ->route('produtos.precos.index', [$produto, $produtoUnidade])
            ->with('sucesso', $mensagem);
    }

    /**
     * Validar os dados de um preço.
     */
    private function validarDados(Request $request, string $tipoPreco): array
    {
        $regras = [
            'preco_base' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999999999999.99',
            ],
            'vigencia_inicio' => [
                'required',
                'date',
            ],
            'vigencia_fim' => [
                'nullable',
                'date',
                'after_or_equal:vigencia_inicio',
            ],
        ];

        if ($tipoPreco === 'acrescimo_quantidade') {
            $regras['acrescimo_por_unidade'] = [
                'required',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ];
        }

        return $request->validate($regras);
    }

    /**
     * Verificar se existe outro preço activo com datas coincidentes.
     */
    private function existeSobreposicao(
        ProdutoUnidade $produtoUnidade,
        string $inicio,
        ?string $fim,
        ?int $ignorarPrecoId = null
    ): bool {
        return $produtoUnidade->precos()
            ->where('ativo', true)
            ->when($ignorarPrecoId, function ($query, $id) {
                $query->where('id', '!=', $id);
            })
            ->where(function ($query) use ($fim) {
                if ($fim !== null) {
                    $query->whereDate('vigencia_inicio', '<=', $fim);
                }
            })
            ->where(function ($query) use ($inicio) {
                $query->whereNull('vigencia_fim')
                    ->orWhereDate('vigencia_fim', '>=', $inicio);
            })
            ->exists();
    }

    /**
     * Confirmar que a unidade pertence ao produto.
     */
    private function validarRelacionamento(
        Produto $produto,
        ProdutoUnidade $produtoUnidade
    ): void {
        abort_unless(
            $produtoUnidade->produto_id === $produto->id,
            404
        );
    }
}
