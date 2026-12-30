
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UtilizadorController;
use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\CategoriaProdutoController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\ProdutoUnidadeController;
use App\Http\Controllers\PrecoProdutoUnidadeController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::middleware('permission:visualizar utilizadores')->group(function () {
    Route::get('/utilizadores', [UtilizadorController::class, 'index'])
        ->name('utilizadores.index');
});

Route::middleware('permission:gerir utilizadores')->group(function () {
    Route::get('/utilizadores/criar', [UtilizadorController::class, 'create'])
        ->name('utilizadores.create');

    Route::post('/utilizadores', [UtilizadorController::class, 'store'])
        ->name('utilizadores.store');
        Route::get('/utilizadores/{utilizador}/editar', [UtilizadorController::class, 'edit'])
    ->name('utilizadores.edit');

Route::put('/utilizadores/{utilizador}', [UtilizadorController::class, 'update'])
    ->name('utilizadores.update');
});
Route::patch('/utilizadores/{utilizador}/estado', [UtilizadorController::class, 'alternarEstado'])
    ->name('utilizadores.estado');

    // Auditoria - acesso exclusivo ao Administrador
Route::middleware('permission:visualizar auditoria')->group(function () {

    Route::get('/auditoria', [AuditoriaController::class, 'index'])
        ->name('auditoria.index');

});

// CATEGORIAS DE PRODUTOS

Route::middleware('permission:visualizar categorias')->group(function () {

    Route::get('/categorias-produtos', [CategoriaProdutoController::class, 'index'])
        ->name('categorias-produtos.index');

});

Route::middleware('permission:gerir categorias')->group(function () {

    Route::get('/categorias-produtos/criar', [CategoriaProdutoController::class, 'create'])
        ->name('categorias-produtos.create');

    Route::post('/categorias-produtos', [CategoriaProdutoController::class, 'store'])
        ->name('categorias-produtos.store');

    Route::get('/categorias-produtos/{categoriaProduto}/editar', [CategoriaProdutoController::class, 'edit'])
        ->name('categorias-produtos.edit');

    Route::put('/categorias-produtos/{categoriaProduto}', [CategoriaProdutoController::class, 'update'])
        ->name('categorias-produtos.update');

    Route::patch('/categorias-produtos/{categoriaProduto}/estado', [CategoriaProdutoController::class, 'alternarEstado'])
        ->name('categorias-produtos.estado');

});

// Gestão de produtos
Route::middleware('permission:visualizar produtos')->group(function () {
    Route::get('/produtos', [ProdutoController::class, 'index'])
        ->name('produtos.index');
});

Route::middleware('permission:criar produtos')->group(function () {
    Route::get('/produtos/criar', [ProdutoController::class, 'create'])
        ->name('produtos.create');

    Route::post('/produtos', [ProdutoController::class, 'store'])
        ->name('produtos.store');
});

Route::middleware('permission:editar produtos')->group(function () {
    Route::get('/produtos/{produto}/editar', [ProdutoController::class, 'edit'])
        ->name('produtos.edit');

    Route::put('/produtos/{produto}', [ProdutoController::class, 'update'])
        ->name('produtos.update');

    Route::patch('/produtos/{produto}/estado', [ProdutoController::class, 'alternarEstado'])
        ->name('produtos.estado');
});

// Gestão das unidades dos produtos
Route::middleware('permission:visualizar produtos')->group(function () {
    Route::get(
        '/produtos/{produto}/unidades',
        [ProdutoUnidadeController::class, 'index']
    )->name('produtos.unidades.index');
});

Route::middleware('permission:editar produtos')->group(function () {

    Route::post(
        '/produtos/{produto}/unidades',
        [ProdutoUnidadeController::class, 'store']
    )->name('produtos.unidades.store');

    Route::put(
        '/produtos/{produto}/unidades/{produtoUnidade}',
        [ProdutoUnidadeController::class, 'update']
    )->name('produtos.unidades.update');

    Route::patch(
        '/produtos/{produto}/unidades/{produtoUnidade}/estado',
        [ProdutoUnidadeController::class, 'alternarEstado']
    )->name('produtos.unidades.estado');
});

// Consultar preços por unidade

// Consultar preços por unidade
Route::middleware('permission:visualizar produtos')->group(function () {
    Route::get(
        '/produtos/{produto}/unidades/{produtoUnidade}/precos',
        [PrecoProdutoUnidadeController::class, 'index']
    )
    ->withoutScopedBindings()
    ->name('produtos.precos.index');
});

// Registar e desactivar preços
// Registar, editar, activar e desactivar preços
Route::middleware('permission:editar produtos')->group(function () {

    // Registar preço
    Route::post(
        '/produtos/{produto}/unidades/{produtoUnidade}/precos',
        [PrecoProdutoUnidadeController::class, 'store']
    )
    ->withoutScopedBindings()
    ->name('produtos.precos.store');

    // Editar preço
    Route::put(
        '/produtos/{produto}/unidades/{produtoUnidade}/precos/{preco}',
        [PrecoProdutoUnidadeController::class, 'update']
    )
    ->withoutScopedBindings()
    ->name('produtos.precos.update');

    // Activar ou desactivar preço
    Route::patch(
        '/produtos/{produto}/unidades/{produtoUnidade}/precos/{preco}/estado',
        [PrecoProdutoUnidadeController::class, 'alternarEstado']
    )
    ->withoutScopedBindings()
    ->name('produtos.precos.estado');

});
});
