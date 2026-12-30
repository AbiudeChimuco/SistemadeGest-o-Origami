
@extends('layouts.app')

@section('title', 'Gestão de Utilizadores')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Gestão de Utilizadores</h3>
        <p class="text-muted mb-0">Gerir contas e perfis de acesso ao SIGEF.</p>
    </div>

    @can('gerir utilizadores')
        <a href="{{ route('utilizadores.create') }}" class="btn btn-success">
            <i class="bi bi-person-plus me-2"></i>
            Novo utilizador
        </a>
    @endcan
</div>

@if(session('sucesso'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('sucesso') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('erro'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('erro') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Perfil</th>
                        <th>Estado</th>
                        <th>Data de registo</th>
                        <th class="text-center">Acções</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($utilizadores as $utilizador)
                        <tr>
                            <td class="fw-semibold">
                                {{ $utilizador->name }}
                            </td>

                            <td>{{ $utilizador->email }}</td>

                            <td>
                                @forelse($utilizador->roles as $perfil)
                                    <span class="badge bg-success">
                                        {{ $perfil->name }}
                                    </span>
                                @empty
                                    <span class="text-muted">Sem perfil</span>
                                @endforelse
                            </td>

                            <td>
                                @if($utilizador->activo)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-danger">Inactivo</span>
                                @endif
                            </td>

                            <td>
                                {{ $utilizador->created_at->format('d/m/Y') }}
                            </td>

                            <td class="text-center">
                                @can('gerir utilizadores')

                                    <a href="{{ route('utilizadores.edit', $utilizador->id) }}"
                                       class="btn btn-sm btn-outline-primary mb-1"
                                       title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    @if(auth()->id() !== $utilizador->id)
                                        <form action="{{ route('utilizadores.estado', $utilizador->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Tens a certeza de que pretendes alterar o estado deste utilizador?')">

                                            @csrf
                                            @method('PATCH')

                                            @if($utilizador->activo)
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger mb-1"
                                                        title="Desactivar">
                                                    <i class="bi bi-person-x"></i>
                                                    Desactivar
                                                </button>
                                            @else
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-success mb-1"
                                                        title="Activar">
                                                    <i class="bi bi-person-check"></i>
                                                    Activar
                                                </button>
                                            @endif

                                        </form>
                                    @endif

                                @endcan
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Nenhum utilizador encontrado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $utilizadores->links() }}
        </div>

    </div>
</div>

@endsection
