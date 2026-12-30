
@extends('layouts.app')

@section('title', 'Novo Utilizador')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Novo Utilizador</h3>
    <p class="text-muted">Criar uma conta e atribuir um perfil de acesso.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST" action="{{ route('utilizadores.store') }}">
            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nome completo</label>

                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">E-mail</label>

                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           required>

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Palavra-passe</label>

                    <input type="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           required>

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirmar palavra-passe</label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Perfil de acesso</label>

                    <select name="perfil"
                            class="form-select @error('perfil') is-invalid @enderror"
                            required>

                        <option value="">Seleccione um perfil</option>

                        @foreach($perfis as $perfil)
                            <option value="{{ $perfil->name }}"
                                {{ old('perfil') == $perfil->name ? 'selected' : '' }}>
                                {{ $perfil->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('perfil')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-2"></i>
                    Criar utilizador
                </button>

                <a href="{{ route('utilizadores.index') }}"
                   class="btn btn-outline-secondary">
                    Cancelar
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
