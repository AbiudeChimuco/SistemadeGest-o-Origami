
@extends('layouts.app')

@section('title', 'Novo Produto')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Novo produto</h3>
            <p class="text-muted mb-0">Preencha os dados para cadastrar um produto.</p>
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

    <form action="{{ route('produtos.store') }}" method="POST">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Informações gerais</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Código do produto *</label>
                        <input type="text" name="codigo" class="form-control"
                               value="{{ old('codigo') }}" maxlength="50" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Código de barras</label>
                        <input type="text" name="codigo_barras" class="form-control"
                               value="{{ old('codigo_barras') }}" maxlength="100">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Nome do produto *</label>
                        <input type="text" name="nome" class="form-control"
                               value="{{ old('nome') }}" maxlength="150" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Categoria *</label>
                        <select name="categoria_produto_id" class="form-select" required>
                            <option value="">Seleccione uma categoria</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}"
                                    @selected(old('categoria_produto_id') == $categoria->id)>
                                    {{ $categoria->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Unidade base de stock *</label>
                        <select name="unidade_base_id" class="form-select" required>
                            <option value="">Seleccione uma unidade</option>
                            @foreach ($unidades as $unidade)
                                <option value="{{ $unidade->id }}"
                                    @selected(old('unidade_base_id') == $unidade->id)>
                                    {{ $unidade->nome }} ({{ $unidade->sigla }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">
                            O stock será sempre controlado nesta unidade.
                        </small>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Descrição</label>
                        <textarea name="descricao" class="form-control" rows="3">{{ old('descricao') }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        {{-- CONTROLO DE STOCK --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Controlo de stock</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Controlar stock? *</label>
                        <select name="controlar_estoque" class="form-select" required>
                            <option value="1" @selected(old('controlar_estoque', '1') == '1')>
                                Sim
                            </option>
                            <option value="0" @selected(old('controlar_estoque') == '0')>
                                Não
                            </option>
                        </select>
                        <small class="text-muted">
                            Seleccione Não para produtos cuja quantidade não precisa de controlo de stock.
                        </small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Stock mínimo *</label>
                        <input type="number" name="estoque_minimo" class="form-control"
                               value="{{ old('estoque_minimo', '0') }}"
                               min="0" step="0.0001" required>
                        <small class="text-muted">
                            Quantidade mínima que deverá existir em stock, na unidade base.
                        </small>
                    </div>

                </div>
            </div>
        </div>

        {{-- CONFIGURAÇÃO DE PREÇOS --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Configuração de preços</h5>
            </div>

            <div class="card-body">
                <div class="form-check form-switch">
                    <input type="hidden" name="permite_preco_progressivo" value="0">

                    <input class="form-check-input"
                           type="checkbox"
                           role="switch"
                           id="permite_preco_progressivo"
                           name="permite_preco_progressivo"
                           value="1"
                           @checked(old('permite_preco_progressivo', false))>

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
                Guardar produto
            </button>
        </div>

    </form>
</div>
@endsection
