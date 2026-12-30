
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="mb-4">
        <h3 class="fw-bold">Dashboard</h3>
        <p class="text-muted">
            Bem-vindo ao painel de gestão do SIGEF.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Produtos</p>
                        <h3 class="fw-bold">0</h3>
                        <small class="text-muted">Produtos registados</small>
                    </div>
                    <i class="bi bi-box-seam fs-2 text-success"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Vendas</p>
                        <h3 class="fw-bold">0,00 Kz</h3>
                        <small class="text-muted">Total de vendas</small>
                    </div>
                    <i class="bi bi-cart-check fs-2 text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Clientes</p>
                        <h3 class="fw-bold">0</h3>
                        <small class="text-muted">Clientes registados</small>
                    </div>
                    <i class="bi bi-people fs-2 text-warning"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted mb-1">Stock</p>
                        <h3 class="fw-bold">0</h3>
                        <small class="text-muted">Produtos em stock</small>
                    </div>
                    <i class="bi bi-boxes fs-2 text-danger"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="row mt-4 g-4">

        <div class="col-lg-8">
            <div class="card stat-card p-4">
                <h5 class="fw-bold mb-3">Resumo das operações</h5>

                <p class="text-muted mb-0">
                    Nesta área serão apresentados os gráficos de vendas,
                    compras e desempenho do negócio.
                </p>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card stat-card p-4">
                <h5 class="fw-bold mb-3">Acesso rápido</h5>

                <div class="d-grid gap-2">
                    <button class="btn btn-outline-success text-start">
                        <i class="bi bi-plus-circle me-2"></i>
                        Registar venda
                    </button>

                    <button class="btn btn-outline-success text-start">
                        <i class="bi bi-box-seam me-2"></i>
                        Cadastrar produto
                    </button>

                    <button class="btn btn-outline-success text-start">
                        <i class="bi bi-person-plus me-2"></i>
                        Cadastrar cliente
                    </button>
                </div>
            </div>
        </div>

    </div>

@endsection
