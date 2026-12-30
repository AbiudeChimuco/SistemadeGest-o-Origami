
@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- CABEÇALHO --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Gestão de Preços</h3>

            <p class="text-muted mb-0">
                Produto: <strong>{{ $produto->nome }}</strong>
                |
                Unidade: <strong>{{ $produtoUnidade->unidadeMedida->nome }}</strong>
            </p>

            <small class="text-muted">
                1 {{ $produtoUnidade->unidadeMedida->sigla }}
                =
                {{ number_format((float) $produtoUnidade->fator_conversao, 4, ',', '.') }}
                {{ $produto->unidadeBase->sigla ?? $produto->unidadeBase->nome }}
            </small>
        </div>

        <a href="{{ route('produtos.unidades.index', $produto) }}"
           class="btn btn-outline-secondary">
            Voltar às unidades
        </a>
    </div>

    {{-- MENSAGENS --}}
    @if(session('sucesso'))
        <div class="alert alert-success">
            {{ session('sucesso') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Verifica os seguintes dados:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- REGISTAR NOVO PREÇO --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-white">
            <h5 class="mb-0">Registar novo preço</h5>
        </div>

        <div class="card-body">

            @if($produtoUnidade->permite_preco_progressivo)

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-1"></i>
                    Esta unidade utiliza a modalidade
                    <strong>Preço progressivo</strong>.
                </div>

            @else

                <div class="alert alert-secondary">
                    <i class="bi bi-info-circle me-1"></i>
                    Esta unidade utiliza a modalidade
                    <strong>Preço fixo</strong>.
                </div>

            @endif

            <form method="POST"
                  action="{{ route('produtos.precos.store', [$produto, $produtoUnidade]) }}">

                @csrf

                <div class="row g-3">

                    {{-- PREÇO BASE --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            @if($produtoUnidade->permite_preco_progressivo)
                                Preço da primeira unidade (Kz) *
                            @else
                                Preço por unidade (Kz) *
                            @endif
                        </label>

                        <input type="number"
                               name="preco_base"
                               class="form-control"
                               min="0.01"
                               max="9999999999999.99"
                               step="0.01"
                               value="{{ old('preco_base') }}"
                               placeholder="Ex.: 5000.00"
                               required>

                        <small class="text-muted">
                            @if($produtoUnidade->permite_preco_progressivo)
                                Valor cobrado pela primeira unidade vendida.
                            @else
                                Valor cobrado por cada unidade vendida.
                            @endif
                        </small>

                    </div>

                    {{-- ACRÉSCIMO PROGRESSIVO --}}
                    @if($produtoUnidade->permite_preco_progressivo)

                        <div class="col-md-6">

                            <label class="form-label">
                                Acréscimo por unidade adicional (Kz) *
                            </label>

                            <input type="number"
                                   name="acrescimo_por_unidade"
                                   class="form-control"
                                   min="0"
                                   max="9999999999999.99"
                                   step="0.01"
                                   value="{{ old('acrescimo_por_unidade') }}"
                                   placeholder="Ex.: 2000.00"
                                   required>

                            <small class="text-muted">
                                Valor acrescentado ao preço por cada unidade adicional.
                            </small>

                        </div>

                    @endif

                    {{-- INÍCIO DA VALIDADE --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            Início da validade *
                        </label>

                        <input type="date"
                               name="vigencia_inicio"
                               class="form-control"
                               value="{{ old('vigencia_inicio', now()->format('Y-m-d')) }}"
                               required>

                    </div>

                    {{-- FIM DA VALIDADE --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            Fim da validade
                        </label>

                        <input type="date"
                               name="vigencia_fim"
                               class="form-control"
                               value="{{ old('vigencia_fim') }}">

                        <small class="text-muted">
                            Deixa vazio se o preço não tiver data de término.
                        </small>

                    </div>

                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i>
                        Guardar preço
                    </button>
                </div>

            </form>

        </div>
    </div>

    {{-- HISTÓRICO DE PREÇOS --}}
    <div class="card shadow-sm">

        <div class="card-header bg-white">
            <h5 class="mb-0">Histórico de preços</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Modalidade</th>
                            <th>Preço base</th>
                            <th>Acréscimo</th>
                            <th>Início</th>
                            <th>Fim</th>
                            <th>Estado</th>
                            <th>Acção</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($precos as $preco)

                            <tr>

                                <td>
                                    @if($preco->tipo_preco === 'fixo')
                                        <span class="badge bg-primary">
                                            Preço fixo
                                        </span>
                                    @else
                                        <span class="badge bg-info text-dark">
                                            Preço progressivo
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ number_format((float) $preco->preco_base, 2, ',', '.') }}
                                    Kz
                                </td>

                                <td>
                                    @if($preco->tipo_preco === 'acrescimo_quantidade')

                                        {{ number_format((float) $preco->acrescimo_por_unidade, 2, ',', '.') }}
                                        Kz

                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    {{ $preco->vigencia_inicio->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $preco->vigencia_fim
                                        ? $preco->vigencia_fim->format('d/m/Y')
                                        : 'Sem término' }}
                                </td>

                                <td>
                                    @if($preco->ativo)
                                        <span class="badge bg-success">
                                            Activo
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Inactivo
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        {{-- BOTÃO EDITAR --}}
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditarPreco{{ $preco->id }}">

                                            <i class="bi bi-pencil-square"></i>
                                            Editar

                                        </button>

                                        {{-- ACTIVAR / DESACTIVAR --}}
                                        <form method="POST"
                                              action="{{ route('produtos.precos.estado', [$produto, $produtoUnidade, $preco]) }}"
                                              onsubmit="return confirm('Tens a certeza de que pretendes {{ $preco->ativo ? 'desactivar' : 'activar novamente' }} este preço?')">

                                            @csrf
                                            @method('PATCH')

                                            @if($preco->ativo)

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-x-circle"></i>
                                                    Desactivar
                                                </button>

                                            @else

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-success">
                                                    <i class="bi bi-check-circle"></i>
                                                    Activar
                                                </button>

                                            @endif

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted py-4">

                                    Ainda não existem preços registados
                                    para esta unidade.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{ $precos->links() }}

        </div>
    </div>

    {{-- JANELAS DE EDIÇÃO DOS PREÇOS --}}
    @foreach($precos as $preco)

        <div class="modal fade"
             id="modalEditarPreco{{ $preco->id }}"
             tabindex="-1"
             aria-labelledby="tituloModalPreco{{ $preco->id }}"
             aria-hidden="true">

            <div class="modal-dialog modal-lg modal-dialog-centered">

                <div class="modal-content">

                    <form method="POST"
                          action="{{ route('produtos.precos.update', [$produto, $produtoUnidade, $preco]) }}">

                        @csrf
                        @method('PUT')

                        <div class="modal-header">

                            <h5 class="modal-title"
                                id="tituloModalPreco{{ $preco->id }}">
                                Editar preço
                            </h5>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Fechar">
                            </button>

                        </div>

                        <div class="modal-body">

                            <div class="alert alert-light border">
                                Produto: <strong>{{ $produto->nome }}</strong>
                                <br>
                                Unidade: <strong>{{ $produtoUnidade->unidadeMedida->nome }}</strong>
                                <br>
                                Modalidade:
                                <strong>
                                    {{ $produtoUnidade->permite_preco_progressivo
                                        ? 'Preço progressivo'
                                        : 'Preço fixo' }}
                                </strong>
                            </div>

                            <div class="row g-3">

                                {{-- PREÇO BASE --}}
                                <div class="col-md-6">

                                    <label class="form-label">
                                        @if($produtoUnidade->permite_preco_progressivo)
                                            Preço da primeira unidade (Kz) *
                                        @else
                                            Preço por unidade (Kz) *
                                        @endif
                                    </label>

                                    <input type="number"
                                           name="preco_base"
                                           class="form-control"
                                           min="0.01"
                                           max="9999999999999.99"
                                           step="0.01"
                                           value="{{ $preco->preco_base }}"
                                           required>

                                </div>

                                {{-- ACRÉSCIMO --}}
                                @if($produtoUnidade->permite_preco_progressivo)

                                    <div class="col-md-6">

                                        <label class="form-label">
                                            Acréscimo por unidade adicional (Kz) *
                                        </label>

                                        <input type="number"
                                               name="acrescimo_por_unidade"
                                               class="form-control"
                                               min="0"
                                               max="9999999999999.99"
                                               step="0.01"
                                               value="{{ $preco->acrescimo_por_unidade }}"
                                               required>

                                    </div>

                                @endif

                                {{-- INÍCIO --}}
                                <div class="col-md-6">

                                    <label class="form-label">
                                        Início da validade *
                                    </label>

                                    <input type="date"
                                           name="vigencia_inicio"
                                           class="form-control"
                                           value="{{ $preco->vigencia_inicio->format('Y-m-d') }}"
                                           required>

                                </div>

                                {{-- FIM --}}
                                <div class="col-md-6">

                                    <label class="form-label">
                                        Fim da validade
                                    </label>

                                    <input type="date"
                                           name="vigencia_fim"
                                           class="form-control"
                                           value="{{ $preco->vigencia_fim
                                                ? $preco->vigencia_fim->format('Y-m-d')
                                                : '' }}">

                                    <small class="text-muted">
                                        Deixa vazio se não existir data de término.
                                    </small>

                                </div>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    data-bs-dismiss="modal">
                                Cancelar
                            </button>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>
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
