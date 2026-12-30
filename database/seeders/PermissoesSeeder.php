<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissoesSeeder extends Seeder
{
    public function run(): void
    {
        // Lista de permissões do SIGEF
        $permissoes = [
            // Produtos
            'visualizar produtos',
            'criar produtos',
            'editar produtos',
            'eliminar produtos',
            

            // Categorias
            'visualizar categorias',
            'gerir categorias',

            // Stock
            'visualizar stock',
            'gerir stock',
            'registar entradas de stock',
            'registar saidas de stock',

            // Clientes
            'visualizar clientes',
            'gerir clientes',

            // Fornecedores
            'visualizar fornecedores',
            'gerir fornecedores',

            // Vendas
            'visualizar vendas',
            'registar vendas',
            'anular vendas',

            // Compras
            'visualizar compras',
            'registar compras',

            // Serviços
            'visualizar servicos',
            'gerir servicos',

            // Facturação
            'visualizar facturas',
            'emitir facturas',
            'anular facturas',

            // Relatórios
            'visualizar relatorios',

            // Auditoria
            'visualizar auditoria',

            // Utilizadores
            'visualizar utilizadores',
            'gerir utilizadores',


            // Configurações
            'gerir configuracoes',

        ];

        foreach ($permissoes as $permissao) {
            Permission::firstOrCreate([
                'name' => $permissao,
                'guard_name' => 'web',
            ]);
        }

        // Criar os perfis
        $administrador = Role::firstOrCreate([
            'name' => 'Administrador',
            'guard_name' => 'web',
        ]);

        $gerente = Role::firstOrCreate([
            'name' => 'Gerente',
            'guard_name' => 'web',
        ]);

        $funcionario = Role::firstOrCreate([
            'name' => 'Funcionário',
            'guard_name' => 'web',
        ]);

        // Administrador: todas as permissões
        $administrador->syncPermissions(
            Permission::where('guard_name', 'web')->get()
        );

        // Gerente: gestão operacional
        $gerente->syncPermissions([
            'visualizar produtos',
            'criar produtos',
            'editar produtos',
            'visualizar categorias',
            'gerir categorias',
            'visualizar stock',
            'gerir stock',
            'registar entradas de stock',
            'registar saidas de stock',
            'visualizar clientes',
            'gerir clientes',
            'visualizar fornecedores',
            'gerir fornecedores',
            'visualizar vendas',
            'registar vendas',
            'anular vendas',
            'visualizar compras',
            'registar compras',
            'visualizar servicos',
            'gerir servicos',
            'visualizar facturas',
            'emitir facturas',
            'visualizar relatorios',
        ]);

        // Funcionário: operações diárias
        $funcionario->syncPermissions([
            'visualizar produtos',
            'visualizar categorias',
            'visualizar stock',
            'visualizar clientes',
            'visualizar fornecedores',
            'visualizar vendas',
            'registar vendas',
            'visualizar servicos',
            'visualizar facturas',
            'emitir facturas',
        ]);
    }
}
