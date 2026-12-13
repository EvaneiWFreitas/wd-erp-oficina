<?php
namespace App\Core;

class Labels
{
    public const OS_STATUS = [
        'aguardando_avaliacao' => 'Aguardando avaliação',
        'em_diagnostico' => 'Em diagnóstico',
        'aguardando_aprovacao' => 'Aguardando aprovação do orçamento',
        'aguardando_pecas' => 'Aguardando peças',
        'aguardando_execucao' => 'Aguardando execução',
        'em_manutencao' => 'Em manutenção',
        'em_testes' => 'Em testes',
        'concluida' => 'Concluída',
        'aguardando_retirada' => 'Aguardando retirada',
        'entregue' => 'Entregue',
        'cancelada' => 'Cancelada',
    ];

    public const BUDGET_STATUS = [
        'aberto' => 'Em aberto',
        'enviado' => 'Enviado ao cliente',
        'aprovado' => 'Aprovado',
        'rejeitado' => 'Rejeitado',
        'expirado' => 'Expirado',
        'convertido' => 'Convertido em OS',
    ];

    public const APPOINTMENT_STATUS = [
        'pendente' => 'Pendente',
        'aprovado' => 'Aprovado',
        'confirmado' => 'Confirmado',
        'rejeitado' => 'Rejeitado',
        'cancelado' => 'Cancelado',
        'concluido' => 'Concluído',
    ];

    public const ACCOUNT_STATUS = [
        'aberto' => 'Em aberto',
        'parcial' => 'Pagamento parcial',
        'pago' => 'Pago',
        'cancelado' => 'Cancelado',
    ];

    public const PAYMENT_METHODS = [
        'dinheiro' => 'Dinheiro',
        'pix' => 'PIX',
        'cartao_credito' => 'Cartão de crédito',
        'cartao_debito' => 'Cartão de débito',
        'transferencia' => 'Transferência bancária',
        'boleto' => 'Boleto',
        'cheque' => 'Cheque',
        'outro' => 'Outro',
    ];

    public const ROLES = [
        'admin' => 'Administrador principal',
        'gerente' => 'Gerente',
        'atendente' => 'Atendente',
        'mecanico' => 'Mecânico',
        'estoquista' => 'Estoquista',
        'financeiro' => 'Financeiro',
    ];

    public const ROLE_MODULES = [
        'admin' => ['*'],
        'gerente' => ['dashboard', 'clients', 'vehicles', 'services', 'work_orders', 'budgets', 'appointments', 'inventory', 'suppliers', 'purchases', 'financial', 'commissions', 'employees', 'employees_mechanics', 'reports'],
        'atendente' => ['dashboard', 'clients', 'vehicles', 'services', 'work_orders', 'budgets', 'appointments'],
        'mecanico' => ['dashboard', 'work_orders', 'appointments'],
        'estoquista' => ['dashboard', 'inventory', 'suppliers', 'purchases'],
        'financeiro' => ['dashboard', 'financial', 'commissions', 'reports'],
    ];

    public static function status(string $status): string
    {
        $all = self::OS_STATUS + self::BUDGET_STATUS + self::APPOINTMENT_STATUS + self::ACCOUNT_STATUS;
        return $all[$status] ?? ucfirst(str_replace('_', ' ', $status));
    }

    public static function statusClass(string $status): string
    {
        return match ($status) {
            'concluida', 'entregue', 'aprovado', 'confirmado', 'pago', 'aprovada', 'recebido' => 'success',
            'cancelada', 'rejeitado', 'cancelado', 'expirado', 'vencida' => 'danger',
            'em_manutencao', 'em_testes', 'aguardando_retirada', 'aguardando_pecas' => 'warning',
            'em_diagnostico', 'aguardando_aprovacao', 'aguardando_execucao', 'parcial', 'pendente', 'aberto', 'solicitado' => 'info',
            default => 'secondary',
        };
    }

    public static function role(string $role): string
    {
        return self::ROLES[$role] ?? ucfirst($role);
    }

    public static function modules(): array
    {
        return [
            'dashboard' => 'Dashboard',
            'clients' => 'Clientes',
            'vehicles' => 'Veículos',
            'services' => 'Serviços',
            'work_orders' => 'Ordens de Serviço',
            'budgets' => 'Orçamentos',
            'appointments' => 'Agendamentos',
            'inventory' => 'Estoque',
            'suppliers' => 'Fornecedores',
            'purchases' => 'Compras',
            'financial' => 'Financeiro',
            'commissions' => 'Comissões',
            'employees' => 'Funcionários',
            'employees_mechanics' => 'Mecânicos',
            'reports' => 'Relatórios',
            'users' => 'Usuários',
            'settings' => 'Configurações',
            'license' => 'Licenciamento',
            'backup' => 'Backup',
            'audit' => 'Auditoria',
            'site' => 'Site público',
        ];
    }
}
