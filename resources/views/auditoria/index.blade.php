
@extends('layouts.app')

@section('title', 'Auditoria')

@section('content')

<div class="container-fluid">

    {{-- CABEÇALHO --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-shield-check text-success me-2"></i>
                Histórico de Auditoria
            </h3>

            <p class="text-muted mb-0">
                Registo das actividades realizadas no SIGEF.
            </p>
        </div>

        <span class="badge bg-success fs-6">
            <i class="bi bi-lock-fill me-1"></i>
            Acesso restrito
        </span>
    </div>

    {{-- TOTAL DE REGISTOS --}}
    <div class="card stat-card mb-4">
        <div class="card-body d-flex align-items-center gap-3">
            <div class="bg-success bg-opacity-10 rounded p-3">
                <i class="bi bi-clock-history text-success fs-3"></i>
            </div>

            <div>
                <div class="text-muted small">Registos encontrados</div>
                <h4 class="fw-bold mb-0">
                    {{ $atividades->total() }}
                </h4>
            </div>
        </div>
    </div>

    {{-- FILTROS --}}
    <div class="card stat-card mb-4">
        <div class="card-body">

            <h6 class="fw-bold mb-3">
                <i class="bi bi-funnel me-2"></i>
                Filtrar actividades
            </h6>

            <form method="GET" action="{{ route('auditoria.index') }}">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">
                            Utilizador responsável
                        </label>

                        <select name="utilizador" class="form-select">
                            <option value="">Todos os utilizadores</option>

                            @foreach($utilizadores as $utilizador)
                                <option value="{{ $utilizador->id }}"
                                    @selected(request('utilizador') == $utilizador->id)>
                                    {{ $utilizador->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Operação</label>

                        <select name="evento" class="form-select">
                            <option value="">Todas as operações</option>

                            @foreach([
                                'created' => 'Criação',
                                'updated' => 'Actualização',
                                'deleted' => 'Eliminação'
                            ] as $valor => $descricao)

                                <option value="{{ $valor }}"
                                    @selected(request('evento') == $valor)>
                                    {{ $descricao }}
                                </option>

                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Módulo</label>

                        <select name="modulo" class="form-select">
                            <option value="">Todos os módulos</option>

                            @foreach($modulos as $modulo)
                                <option value="{{ $modulo }}"
                                    @selected(request('modulo') == $modulo)>
                                    {{ class_basename($modulo) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2">

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-search me-1"></i>
                            Filtrar
                        </button>

                        <a href="{{ route('auditoria.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Limpar
                        </a>

                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- TABELA DE ACTIVIDADES --}}
    <div class="card stat-card mb-4">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-list-ul me-2"></i>
                Registo de actividades
            </h6>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Data e hora</th>
                            <th>Responsável</th>
                            <th>Operação</th>
                            <th>Módulo</th>
                            <th>Endereço IP</th>
                            <th>Detalhes</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($atividades as $atividade)

                            @php
                                $evento = [
                                    'created' => 'Criação',
                                    'updated' => 'Actualização',
                                    'deleted' => 'Eliminação',
                                ][$atividade->event] ?? ($atividade->description ?? 'Actividade');

                                $modulo = $atividade->subject_type
                                    ? class_basename($atividade->subject_type)
                                    : 'Geral';

                                $ip = $atividade->properties['ip'] ?? 'Não disponível';
                            @endphp

                            <tr>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $atividade->created_at->format('d/m/Y') }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $atividade->created_at->format('H:i:s') }}
                                    </small>
                                </td>

                                <td>
                                    {{ $atividade->causer?->name ?? 'Sistema' }}
                                </td>

                                <td>
                                    <span class="badge
                                        {{ $atividade->event === 'created' ? 'bg-success' :
                                           ($atividade->event === 'updated' ? 'bg-primary' :
                                           ($atividade->event === 'deleted' ? 'bg-danger' : 'bg-secondary')) }}">
                                        {{ $evento }}
                                    </span>
                                </td>

                                <td>
                                    {{ $modulo }}
                                </td>

                                <td>
                                    <small>{{ $ip }}</small>
                                </td>

                                <td>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-success"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detalhes{{ $atividade->id }}">

                                        <i class="bi bi-eye"></i>
                                        Consultar

                                    </button>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5">

                                    <i class="bi bi-inbox fs-1 text-muted"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        Nenhuma actividade encontrada.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- PAGINAÇÃO --}}
        <div class="card-footer bg-white">
            {{ $atividades->links('pagination::bootstrap-5') }}
        </div>

    </div>

    {{-- MODAIS DE DETALHES --}}
    @foreach($atividades as $atividade)

        @php
            $alteracoes = json_decode(
                $atividade->attribute_changes ?? '{}',
                true
            ) ?? [];

            $ip = $atividade->properties['ip'] ?? 'Não disponível';

            $evento = [
                'created' => 'Criação',
                'updated' => 'Actualização',
                'deleted' => 'Eliminação',
            ][$atividade->event] ?? ($atividade->description ?? 'Actividade');

            $modulo = $atividade->subject_type
                ? class_basename($atividade->subject_type)
                : 'Geral';
        @endphp

        <div class="modal fade"
             id="detalhes{{ $atividade->id }}"
             tabindex="-1"
             aria-hidden="true">

            <div class="modal-dialog modal-lg modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-shield-check text-success me-2"></i>
                            Detalhes da actividade #{{ $atividade->id }}
                        </h5>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body">

                        {{-- INFORMAÇÕES DA ACTIVIDADE --}}
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="text-muted small">
                                    Responsável
                                </label>

                                <div class="fw-semibold">
                                    {{ $atividade->causer?->name ?? 'Sistema' }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small">
                                    Operação
                                </label>

                                <div>
                                    <span class="badge bg-success">
                                        {{ $evento }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small">
                                    Módulo
                                </label>

                                <div class="fw-semibold">
                                    {{ $modulo }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small">
                                    Endereço IP
                                </label>

                                <div class="fw-semibold">
                                    {{ $ip }}
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="text-muted small">
                                    Data e hora
                                </label>

                                <div class="fw-semibold">
                                    {{ $atividade->created_at->format('d/m/Y H:i:s') }}
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="text-muted small">
                                    Descrição
                                </label>

                                <div>
                                    {{ $atividade->description }}
                                </div>
                            </div>

                        </div>

                        <hr>

                        {{-- ALTERAÇÕES --}}
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-arrow-left-right text-success me-2"></i>
                            Alterações registadas
                        </h6>

                        @if(!empty($alteracoes))

                            @foreach($alteracoes as $tipo => $campos)

                                @if(is_array($campos))

                                    <h6 class="text-success mt-3">
                                        {{ $tipo === 'attributes' ? 'Novos valores' : 'Valores anteriores' }}
                                    </h6>

                                    <div class="table-responsive">

                                        <table class="table table-bordered table-sm">

                                            <thead class="table-light">
                                                <tr>
                                                    <th>Campo</th>
                                                    <th>Valor</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                @foreach($campos as $campo => $valor)

                                                    <tr>
                                                        <td class="fw-semibold">
                                                            {{ $campo }}
                                                        </td>

                                                        <td>
                                                            @if(is_bool($valor))
                                                                {{ $valor ? 'Sim' : 'Não' }}
                                                            @elseif(is_null($valor))
                                                                Vazio
                                                            @elseif(is_scalar($valor))
                                                                {{ $valor }}
                                                            @else
                                                                {{ json_encode($valor, JSON_UNESCAPED_UNICODE) }}
                                                            @endif
                                                        </td>
                                                    </tr>

                                                @endforeach

                                            </tbody>

                                        </table>

                                    </div>

                                @endif

                            @endforeach

                        @else

                            <div class="alert alert-light border mb-0">
                                <i class="bi bi-info-circle me-2"></i>
                                Não existem detalhes de alterações para esta actividade.
                            </div>

                        @endif

                    </div>

                    <div class="modal-footer">

                        <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">

                            <i class="bi bi-x-circle me-1"></i>
                            Fechar

                        </button>

                    </div>

                </div>

            </div>

        </div>

    @endforeach

    {{-- AVISO DE SEGURANÇA --}}
    <div class="alert alert-info mt-4">
        <i class="bi bi-shield-lock me-2"></i>

        Os registos de auditoria são apresentados apenas para consulta.
        Não existem operações de edição ou eliminação nesta página.
    </div>

</div>

@endsection
