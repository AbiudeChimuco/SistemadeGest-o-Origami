
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SIGEF') | Sistema de Gestão</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f5f7f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: #14532d;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: #86efac #14532d;
        }

        .sidebar::-webkit-scrollbar {
            width: 7px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #14532d;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #86efac;
            border-radius: 10px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #bbf7d0;
        }

        .sidebar-brand {
            padding: 25px 20px;
            font-size: 23px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,.15);
            color: white;
        }

        .sidebar-menu {
            padding: 20px 12px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            margin-bottom: 5px;
            color: #dcfce7;
            text-decoration: none;
            border-radius: 8px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #166534;
            color: white;
        }

        .sidebar-menu .section-title {
            font-size: 11px;
            color: #bbf7d0;
            text-transform: uppercase;
            margin: 22px 12px 10px;
        }

        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 16px 25px;
            border-bottom: 1px solid #e5e7eb;
        }

        .content-area {
            padding: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        @media (max-width: 767px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                max-height: 80vh;
                overflow-y: auto;
            }

            .sidebar-menu {
                display: none;
            }

            .sidebar-menu.show {
                display: block;
            }

            .main-content {
                margin-left: 0;
            }

            .content-area {
                padding: 18px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">

        <div class="sidebar-brand">
            <i class="bi bi-grid-1x2-fill me-2"></i>
            SIGEF

            <div class="small fw-normal mt-1" style="font-size: 11px;">
                Gestão, Estoque e Facturação
            </div>
        </div>

        <div class="sidebar-menu" id="sidebarMenu">

            {{-- PRINCIPAL --}}
            <div class="section-title">Principal</div>

            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>


            {{-- GESTÃO COMERCIAL --}}
            <div class="section-title">Gestão comercial</div>

            @can('visualizar produtos')
                <a href="{{ route('produtos.index') }}"
                   class="{{ request()->routeIs('produtos.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    Produtos
                </a>
            @endcan

            @can('visualizar categorias')
                <a href="{{ route('categorias-produtos.index') }}"
                   class="{{ request()->routeIs('categorias-produtos.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    Categorias de produtos
                </a>
            @endcan


            {{-- OPERAÇÕES --}}
            <div class="section-title">Operações</div>

            {{-- Estas áreas ainda não têm rotas implementadas --}}
            <a href="#" class="text-white-50" title="Em desenvolvimento">
                <i class="bi bi-cart-plus"></i>
                Compras
                <small class="ms-auto">Brevemente</small>
            </a>

            <a href="#" class="text-white-50" title="Em desenvolvimento">
                <i class="bi bi-cart-check"></i>
                Vendas
                <small class="ms-auto">Brevemente</small>
            </a>

            <a href="#" class="text-white-50" title="Em desenvolvimento">
                <i class="bi bi-boxes"></i>
                Gestão de stock
                <small class="ms-auto">Brevemente</small>
            </a>

            <a href="#" class="text-white-50" title="Em desenvolvimento">
                <i class="bi bi-tools"></i>
                Serviços
                <small class="ms-auto">Brevemente</small>
            </a>

            <a href="#" class="text-white-50" title="Em desenvolvimento">
                <i class="bi bi-receipt"></i>
                Facturação
                <small class="ms-auto">Brevemente</small>
            </a>


            {{-- ADMINISTRAÇÃO --}}
            <div class="section-title">Administração</div>

            @can('visualizar utilizadores')
                <a href="{{ route('utilizadores.index') }}"
                   class="{{ request()->routeIs('utilizadores.*') ? 'active' : '' }}">
                    <i class="bi bi-person-lock"></i>
                    Utilizadores e acessos
                </a>
            @endcan

            @can('visualizar auditoria')
                <a href="{{ route('auditoria.index') }}"
                   class="{{ request()->routeIs('auditoria.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-check"></i>
                    Auditoria
                </a>
            @endcan

            <a href="#" class="text-white-50" title="Em desenvolvimento">
                <i class="bi bi-bar-chart"></i>
                Relatórios
                <small class="ms-auto">Brevemente</small>
            </a>

            <a href="#" class="text-white-50" title="Em desenvolvimento">
                <i class="bi bi-gear"></i>
                Configurações
                <small class="ms-auto">Brevemente</small>
            </a>

        </div>
    </aside>


    <main class="main-content">

        <header class="topbar d-flex justify-content-between align-items-center">

            <div>
                <button class="btn btn-outline-success d-md-none me-2"
                        onclick="document.getElementById('sidebarMenu').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>

                <span class="fw-semibold">Painel de Gestão</span>
            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="text-end">
                    <div class="fw-semibold">
                        {{ auth()->user()->name }}
                    </div>

                    <small class="text-muted">
                        {{ auth()->user()->getRoleNames()->first() ?? 'Utilizador' }}
                    </small>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i>
                        Sair
                    </button>
                </form>

            </div>

        </header>

        <section class="content-area">
            @yield('content')
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
