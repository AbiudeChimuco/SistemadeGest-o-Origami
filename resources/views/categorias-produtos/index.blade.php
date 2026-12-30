
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Cabeçalho --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1">Categorias de Produtos</h4>
            <p class="text-muted mb-0">
                Organize e gira as categorias dos produtos.
            </p>
        </div>

        @can('gerir categorias')
            <a href="{{ route('categorias-produtos.create') }}"
               class="btn btn-success">
                <i class="bi bi-plus-circle me-1"></i>
                Nova Categoria
            </a>
        @endcan
    </div>

    {{-- Mensagem de sucesso --}}
    @if(session('sucesso'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('sucesso') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Cartão principal --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-tags me-2 text-success"></i>
                    Lista de Categorias
                </h6>

                <span class="badge bg-light text-dark border">
                    {{ $categorias->total() }} registos
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Nome da Categoria</th>
                            <th>Descrição</th>
                            <th>Estado</th>
                            <th class="text-end pe-4">Acções</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($categorias as $categoria)

                            <tr>
                                <td class="ps-4 text-muted">
                                    {{ $categorias->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $categoria->nome }}
                                    </div>
                                </td>

                                <td>
                                    <span class="text-muted">
                                        {{ $categoria->descricao ?: 'Sem descrição' }}
                                    </span>
                                </td>

                                <td>
                                    @if($categoria->ativo)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            Activa
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                            Inactiva
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end pe-4">

                                    @can('gerir categorias')

                                        <a href="{{ route('categorias-produtos.edit', $categoria->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Editar categoria">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('categorias-produtos.estado', $categoria->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Tens a certeza de que pretendes alterar o estado desta categoria?')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-{{ $categoria->ativo ? 'danger' : 'success' }}"
                                                    title="{{ $categoria->ativo ? 'Desactivar' : 'Activar' }}">

                                                <i class="bi bi-{{ $categoria->ativo ? 'toggle-on' : 'toggle-off' }}"></i>

                                            </button>
                                        </form>

                                    @else
                                        <span class="text-muted">Sem permissões</span>
                                    @endcan

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-5">

                                    <i class="bi bi-tags text-muted"
                                       style="font-size: 42px;"></i>

                                    <h6 class="mt-3 fw-semibold">
                                        Nenhuma categoria encontrada
                                    </h6>

                                    <p class="text-muted mb-0">
                                        Ainda não existem categorias de produtos cadastradas.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>

        {{-- Paginação --}}
        @if($categorias->hasPages())
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <small class="text-muted">
                        A mostrar {{ $categorias->firstItem() }}
                        a {{ $categorias->lastItem() }}
                        de {{ $categorias->total() }} categorias.
                    </small>

                    {{ $categorias->links() }}

                </div>
            </div>
        @endif

    </div>

</div>

@endsection
