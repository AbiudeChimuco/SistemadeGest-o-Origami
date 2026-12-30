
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

        <h4 class="fw-bold mt-3 mb-1">Editar Categoria</h4>

        <p class="text-muted mb-0">
            Actualize as informações da categoria seleccionada.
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
                        <i class="bi bi-pencil-square text-primary me-2"></i>
                        Informações da Categoria
                    </h6>

                </div>

                <div class="card-body p-4">

                    <form action="{{ route('categorias-produtos.update', $categoriaProduto->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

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
                                   value="{{ old('nome', $categoriaProduto->nome) }}"
                                   maxlength="100"
                                   required>

                            @error('nome')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Descrição --}}
                        <div class="mb-4">

                            <label for="descricao" class="form-label fw-semibold">
                                Descrição
                            </label>

                            <textarea name="descricao"
                                      id="descricao"
                                      rows="4"
                                      class="form-control @error('descricao') is-invalid @enderror"
                                      placeholder="Descreva esta categoria...">{{ old('descricao', $categoriaProduto->descricao) }}</textarea>

                            @error('descricao')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- Estado actual --}}
                        <div class="alert alert-light border">

                            <strong>Estado actual:</strong>

                            @if($categoriaProduto->ativo)
                                <span class="badge bg-success ms-2">Activa</span>
                            @else
                                <span class="badge bg-danger ms-2">Inactiva</span>
                            @endif

                            <p class="small text-muted mb-0 mt-2">
                                Para alterar o estado, utilize o botão de activação
                                ou desactivação na listagem de categorias.
                            </p>

                        </div>

                        {{-- Botões --}}
                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <a href="{{ route('categorias-produtos.index') }}"
                               class="btn btn-light border">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-primary">

                                <i class="bi bi-save me-1"></i>
                                Actualizar Categoria

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
