
@extends('layouts.app')

@section('title', 'Editar Produto')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Editar Produto</h3>
            <p class="text-muted mb-0">
                Actualize as informações de {{ $produto->nome }}.
            </p>
        </div>

        <a href="{{ route('produtos.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Voltar
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Verifique os seguintes erros:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produtos.update', $produto) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Informações gerais</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Código *</label>
                        <input type="text" name="codigo" class="form-control"
                               value="{{ old('codigo', $produto->codigo) }}"
                               maxlength="50" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Código de barras</label>
                        <input type="text" name="codigo_barras" class="form-control"
                               value="{{ old('codigo_barras', $produto->codigo_barras) }}"
                               maxlength="100">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Nome do produto *</label>
                        <input type="text" name="nome" class="form-control"
                               value="{{ old('nome', $produto->nome) }}"
                               maxlength="150" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Categoria *</label>
                        <select name="categoria_produto_id" class="form-select" required>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}"
                                    @selected(old('categoria_produto_id', $produto->categoria_produto_id) == $categoria->id)>
                                    {{ $categoria->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Unidade base de stock</label>
                        <input type="text" class="form-control"
                               value="{{ $produto->unidadeBase->nome }} ({{ $produto->unidadeBase->sigla }})"
                               disabled>
                        <small class="text-muted">
                            A unidade base não pode ser alterada nesta página, para proteger as conversões e o histórico de stock.
                        </small>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Descrição</label>
                        <textarea name="descricao" class="form-control"
                                  rows="3">{{ old('descricao', $produto->descricao) }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Controlo de stock</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Controlar stock? *</label>
                        <select name="controlar_estoque" class="form-select" required>
                            <option value="1"
                                @selected(old('controlar_estoque', $produto->controlar_estoque ? '1' : '0') == '1')>
                                Sim
                            </option>
                            <option value="0"
                                @selected(old('controlar_estoque', $produto->controlar_estoque ? '1' : '0') == '0')>
                                Não
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Stock mínimo *</label>
                        <input type="number" name="estoque_minimo" class="form-control"
                               value="{{ old('estoque_minimo', $produto->estoque_minimo) }}"
                               min="0" step="0.0001" required>
                    </div>

                </div>
            </div>
        </div>

        {{-- Configuração de preços --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Configuração de preços</h5>
            </div>

            <div class="card-body">
                <input type="hidden" name="permite_preco_progressivo" value="0">

                <div class="form-check form-switch">
                    <input class="form-check-input"
                           type="checkbox"
                           role="switch"
                           id="permite_preco_progressivo"
                           name="permite_preco_progressivo"
                           value="1"
                           @checked(old('permite_preco_progressivo', $produto->permite_preco_progressivo))>

                    <label class="form-check-label fw-semibold"
                           for="permite_preco_progressivo">
                        Permitir preço progressivo
                    </label>
                </div>

                <small class="text-muted d-block mt-2">
                    Active esta opção apenas para produtos cujo preço aumenta
                    por cada unidade adicional, como buquês de flores.
                    Os produtos normais utilizam preço fixo multiplicado
                    pela quantidade.
                </small>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('produtos.index') }}" class="btn btn-light">
                Cancelar
            </a>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle me-1"></i>
                Actualizar Produto
            </button>
        </div>

    </form>
</div>
@endsection
