@extends('layouts.app')

@section('title', 'Gestão de Produtos')

@section('content')

<div class="container-fluid py-3">

    {{-- Cabeçalho --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Gestão de Produtos</h3>
            <p class="text-muted mb-0">
                Consulte, cadastre e faça a gestão dos seus produtos.
            </p>
        </div>

        <a href="{{ route('produtos.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-2"></i>
            Novo Produto
        </a>
    </div>

    {{-- Mensagem de sucesso --}}
    @if(session('sucesso'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('sucesso') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pesquisa --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('produtos.index') }}">
                <div class="row g-2">

                    <div class="col-md-10">
                        <input
                            type="text"
                            name="pesquisa"
                            class="form-control"
                            placeholder="Pesquisar por nome, código ou código de barras..."
                            value="{{ request('pesquisa') }}"
                        >
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-dark w-100">
                            <i class="bi bi-search me-1"></i>
                            Pesquisar
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Tabela de produtos --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-box-seam me-2"></i>
                Lista de Produtos
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Produto</th>
                            <th>Categoria</th>
                            <th>Unidade Base</th>
                            <th>Controlo de Stock</th>
                            <th>Estado</th>
                            <th class="text-end">Acções</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($produtos as $produto)

                            <tr>
                                <td>
                                    <span class="fw-semibold">
                                        {{ $produto->codigo }}
                                    </span>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $produto->nome }}
                                    </div>

                                    @if($produto->codigo_barras)
                                        <small class="text-muted">
                                            {{ $produto->codigo_barras }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    {{ $produto->categoria->nome ?? '—' }}
                                </td>

                                <td>
                                    {{ $produto->unidadeBase->sigla ?? '—' }}
                                </td>

                                <td>
                                    @if($produto->controlar_estoque)
                                        <span class="badge bg-info text-dark">
                                            Sim
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Não
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($produto->ativo)
                                        <span class="badge bg-success">
                                            Activo
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Inactivo
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end">

                                    <a href="{{ route('produtos.unidades.index', $produto) }}"
   class="btn btn-sm btn-outline-success"
   title="Gerir unidades">
    <i class="bi bi-rulers"></i>
</a>

                                    <a href="{{ route('produtos.edit', $produto) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Editar produto">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('produtos.estado', $produto) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-warning"
                                                title="Alterar estado"
                                                onclick="return confirm('Deseja alterar o estado deste produto?')">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-inbox fs-1 text-muted"></i>

                                    <h6 class="mt-3">
                                        Nenhum produto cadastrado
                                    </h6>

                                    <p class="text-muted mb-3">
                                        Comece por adicionar o primeiro produto.
                                    </p>

                                    <a href="{{ route('produtos.create') }}"
                                       class="btn btn-success">
                                        <i class="bi bi-plus-circle me-2"></i>
                                        Cadastrar Primeiro Produto
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Paginação --}}
            <div class="mt-3">
                {{ $produtos->links() }}
            </div>

        </div>
    </div>

</div>

@endsection