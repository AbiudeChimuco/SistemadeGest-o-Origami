
@extends('layouts.app')

@section('title', 'Editar utilizador')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Editar utilizador</h3>
            <p class="text-muted mb-0">
                Actualizar os dados e o perfil de acesso.
            </p>
        </div>

        <a href="{{ route('utilizadores.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('utilizadores.update', $utilizador->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nome completo</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $utilizador->name) }}"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">E-mail</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $utilizador->email) }}"
                            required
                        >

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Perfil de acesso</label>

                        <select
                            name="perfil"
                            class="form-select @error('perfil') is-invalid @enderror"
                            required
                        >
                            <option value="">Seleccione um perfil</option>

                            @foreach($perfis as $perfil)
                                <option
                                    value="{{ $perfil->name }}"
                                    {{ old('perfil', $utilizador->getRoleNames()->first()) == $perfil->name ? 'selected' : '' }}
                                >
                                    {{ $perfil->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('perfil')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <hr class="my-3">
                        <h6 class="fw-bold">Alterar palavra-passe</h6>
                        <p class="text-muted small">
                            Deixa os campos vazios se não pretenderes alterar a palavra-passe.
                        </p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nova palavra-passe</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            autocomplete="new-password"
                        >

                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Confirmar palavra-passe</label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            autocomplete="new-password"
                        >
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="{{ route('utilizadores.index') }}" class="btn btn-light">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i>
                        Guardar alterações
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
