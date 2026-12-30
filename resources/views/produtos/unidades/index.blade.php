
@extends('layouts.app')

@section('title', 'Unidades do Produto')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Unidades de Compra e Venda</h3>
            <p class="text-muted mb-0">
                Produto: <strong>{{ $produto->nome }}</strong>
                ({{ $produto->codigo }})
            </p>
        </div>

        <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Voltar aos produtos
        </a>
    </div>

    @if(session('sucesso'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('sucesso') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Verifique os seguintes erros:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ADICIONAR UNIDADE --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-plus-circle me-2"></i>
                Adicionar nova unidade
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('produtos.unidades.store', $produto) }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Unidade de medida *</label>
                        <select name="unidade_medida_id" class="form-select" required>
                            <option value="">Seleccione uma unidade</option>

                            @foreach(\App\Models\UnidadeMedida::where('ativo', true)->orderBy('nome')->get() as $unidade)
                                <option value="{{ $unidade->id }}"
                                    @selected(old('unidade_medida_id') == $unidade->id)>
                                    {{ $unidade->nome }} ({{ $unidade->sigla }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Factor de conversão *</label>
                        <input type="number"
                               name="fator_conversao"
                               class="form-control"
                               min="0.0001"
                               step="0.0001"
                               value="{{ old('fator_conversao', '1') }}"
                               required>
                        <small class="text-muted">
                            Quantidade equivalente na unidade base.
                        </small>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Permite compra?</label>
                        <select name="permite_compra" class="form-select" required>
                            <option value="1" @selected(old('permite_compra', '1') == '1')>Sim</option>
                            <option value="0" @selected(old('permite_compra') == '0')>Não</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Permite venda?</label>
                        <select name="permite_venda" class="form-select" required>
                            <option value="1" @selected(old('permite_venda', '1') == '1')>Sim</option>
                            <option value="0" @selected(old('permite_venda') == '0')>Não</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Modalidade de preço *</label>
                        <select name="permite_preco_progressivo" class="form-select" required>
                            <option value="0"
                                @selected(old('permite_preco_progressivo', '0') == '0')>
                                Preço fixo
                            </option>
                            <option value="1"
                                @selected(old('permite_preco_progressivo') == '1')>
                                Preço progressivo
                            </option>
                        </select>
                        <small class="text-muted">
                            Define como o preço será calculado nesta unidade.
                        </small>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-plus-lg me-1"></i> Adicionar
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- LISTAGEM DE UNIDADES --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">
                Unidades configuradas
            </h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Unidade</th>
                            <th>Factor de conversão</th>
                            <th>Compra</th>
                            <th>Venda</th>
                            <th>Modalidade de preço</th>
                            <th>Estado</th>
                            <th class="text-end">Acções</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($unidades as $produtoUnidade)
                            <tr>
                                <td>
                                    <strong>{{ $produtoUnidade->unidadeMedida->nome }}</strong>
                                    <div class="text-muted small">
                                        {{ $produtoUnidade->unidadeMedida->sigla }}
                                    </div>
                                </td>

                                <td>
                                    {{ number_format((float) $produtoUnidade->fator_conversao, 4, ',', '.') }}
                                    {{ $produto->unidadeBase->sigla }}
                                </td>

                                <td>
                                    {{ $produtoUnidade->permite_compra ? 'Sim' : 'Não' }}
                                </td>

                                <td>
                                    {{ $produtoUnidade->permite_venda ? 'Sim' : 'Não' }}
                                </td>

                                <td>
                                    @if($produtoUnidade->permite_preco_progressivo)
                                        <span class="badge bg-info text-dark">
                                            Progressivo
                                        </span>
                                    @else
                                        <span class="badge bg-primary">
                                            Fixo
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($produtoUnidade->ativo)
                                        <span class="badge bg-success">Activa</span>
                                    @else
                                        <span class="badge bg-danger">Inactiva</span>
                                    @endif
                                </td>

                                <td class="text-end text-nowrap">

                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editarUnidade{{ $produtoUnidade->id }}"
                                            title="Editar unidade">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form action="{{ route('produtos.unidades.estado', [$produto, $produtoUnidade]) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-warning"
                                                onclick="return confirm('Deseja alterar o estado desta unidade?')"
                                                title="Alterar estado">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>
                                    </form>

                                    <a href="{{ route('produtos.precos.index', [$produto, $produtoUnidade]) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Gerir preços">
                                        <i class="bi bi-currency-exchange"></i>
                                        Preços
                                    </a>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Nenhuma unidade encontrada.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    {{-- MODAIS DE EDIÇÃO --}}
    @foreach($unidades as $produtoUnidade)

        <div class="modal fade"
             id="editarUnidade{{ $produtoUnidade->id }}"
             tabindex="-1"
             aria-hidden="true">

            <div class="modal-dialog">
                <div class="modal-content">

                    <form action="{{ route('produtos.unidades.update', [$produto, $produtoUnidade]) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title">Editar unidade</h5>
                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <p>
                                Unidade:
                                <strong>{{ $produtoUnidade->unidadeMedida->nome }}</strong>
                            </p>

                            <div class="mb-3">
                                <label class="form-label">Factor de conversão *</label>
                                <input type="number"
                                       name="fator_conversao"
                                       class="form-control"
                                       min="0.0001"
                                       step="0.0001"
                                       value="{{ $produtoUnidade->fator_conversao }}"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Permite compra?</label>
                                <select name="permite_compra" class="form-select" required>
                                    <option value="1" @selected($produtoUnidade->permite_compra)>Sim</option>
                                    <option value="0" @selected(!$produtoUnidade->permite_compra)>Não</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Permite venda?</label>
                                <select name="permite_venda" class="form-select" required>
                                    <option value="1" @selected($produtoUnidade->permite_venda)>Sim</option>
                                    <option value="0" @selected(!$produtoUnidade->permite_venda)>Não</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Modalidade de preço *</label>
                                <select name="permite_preco_progressivo" class="form-select" required>
                                    <option value="0"
                                        @selected(!$produtoUnidade->permite_preco_progressivo)>
                                        Preço fixo
                                    </option>
                                    <option value="1"
                                        @selected($produtoUnidade->permite_preco_progressivo)>
                                        Preço progressivo
                                    </option>
                                </select>
                                <small class="text-muted">
                                    Esta configuração aplica-se apenas a esta unidade.
                                </small>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button"
                                    class="btn btn-light"
                                    data-bs-dismiss="modal">
                                Cancelar
                            </button>

                            <button type="submit" class="btn btn-success">
                                Guardar alterações
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    @endforeach

</div>
@endsection
