
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Cabeçalho --}}
    <div class="mb-4">
        <a href="{{ route('categorias-produtos.index') }}"
           class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i>
            Voltar às categorias
        </a>

        <h4 class="fw-bold mt-3 mb-1">Nova Categoria</h4>

        <p class="text-muted mb-0">
            Preencha os dados para cadastrar uma nova categoria de produtos.
        </p>
    </div>

    {{-- Erros de validação --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Verifique os seguintes campos:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        <div class="col-lg-8 col-xl-7">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-tags text-success me-2"></i>
                        Informações da Categoria
                    </h6>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('categorias-produtos.store') }}"
                          method="POST">

                        @csrf

                        {{-- Nome --}}
                        <div class="mb-4">

                            <label for="nome" class="form-label fw-semibold">
                                Nome da Categoria
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="nome"
                                   id="nome"
                                   class="form-control @error('nome') is-invalid @enderror"
                                   value="{{ old('nome') }}"
                                   placeholder="Ex.: Informática, Alimentação, Bebidas..."
                                   maxlength="100"
                                   required
                                   autofocus>

                            @error('nome')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                O nome deve ser único e ter no máximo 100 caracteres.
                            </small>

                        </div>

                        {{-- Descrição --}}
                        <div class="mb-4">

                            <label for="descricao" class="form-label fw-semibold">
                                Descrição
                            </label>

                            <textarea name="descricao"
                                      id="descricao"
                                      class="form-control @error('descricao') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Descreva brevemente esta categoria...">{{ old('descricao') }}</textarea>

                            @error('descricao')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Campo opcional.
                            </small>

                        </div>

                        {{-- Informação do estado --}}
                        <div class="alert alert-light border d-flex align-items-center">

                            <i class="bi bi-check-circle-fill text-success me-2"></i>

                            <div>
                                <strong>Estado inicial: Activa</strong>
                                <div class="small text-muted">
                                    A categoria ficará disponível para associação aos produtos.
                                </div>
                            </div>

                        </div>

                        {{-- Botões --}}
                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <a href="{{ route('categorias-produtos.index') }}"
                               class="btn btn-light border">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Guardar Categoria
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection
