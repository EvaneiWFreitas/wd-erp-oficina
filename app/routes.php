<?php
/** @var App\Core\Router $router */

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\LicenseController;
use App\Controllers\MediaController;
use App\Controllers\PublicController;

// Público
$router->get('/', 'App\\Controllers\\PublicController@home');
foreach (['sobre', 'servicos', 'motos', 'carros', 'contato', 'agendamento'] as $section) {
    $router->get('/' . $section, function () use ($section): void {
        (new PublicController())->pages($section);
    });
}
$router->post('/agendar', 'App\\Controllers\\PublicController@book');
$router->get('/media', 'App\\Controllers\\MediaController@serve');

// Autenticação
$router->get('/login', 'App\\Controllers\\AuthController@showLogin');
$router->post('/login', 'App\\Controllers\\AuthController@login');
$router->post('/logout', 'App\\Controllers\\AuthController@logout');

// Licenciamento / bloqueio
$router->get('/licenca', 'App\\Controllers\\LicenseController@blocked');
$router->post('/licenca/ativar', 'App\\Controllers\\LicenseController@activate');
$router->get('/admin/licenca', 'App\\Controllers\\LicenseController@panel');
$router->post('/admin/licenca', 'App\\Controllers\\LicenseController@panel');

// Painel
$router->get('/admin', 'App\\Controllers\\DashboardController@index');

// Cadastros genéricos (rotas fixas antes das dinâmicas)
$router->get('/admin/clientes', 'App\\Controllers\\ClientController@index');
$router->get('/admin/clientes/novo', 'App\\Controllers\\ClientController@create');
$router->post('/admin/clientes', 'App\\Controllers\\ClientController@store');
$router->get('/admin/clientes/{id}/editar', 'App\\Controllers\\ClientController@edit');
$router->post('/admin/clientes/{id}/excluir', 'App\\Controllers\\ClientController@destroy');
$router->get('/admin/clientes/{id}', 'App\\Controllers\\ClientController@show');
$router->post('/admin/clientes/{id}', 'App\\Controllers\\ClientController@update');

$router->get('/admin/veiculos', 'App\\Controllers\\VehicleController@index');
$router->get('/admin/veiculos/novo', 'App\\Controllers\\VehicleController@create');
$router->post('/admin/veiculos', 'App\\Controllers\\VehicleController@store');
$router->post('/admin/veiculos/{id}/fotos', 'App\\Controllers\\VehicleController@uploadPhoto');
$router->post('/admin/veiculos/{id}/fotos/{photo}/excluir', 'App\\Controllers\\VehicleController@deletePhoto');
$router->get('/admin/veiculos/{id}/editar', 'App\\Controllers\\VehicleController@edit');
$router->post('/admin/veiculos/{id}/excluir', 'App\\Controllers\\VehicleController@destroy');
$router->get('/admin/veiculos/{id}', 'App\\Controllers\\VehicleController@show');
$router->post('/admin/veiculos/{id}', 'App\\Controllers\\VehicleController@update');

$router->get('/admin/servicos', 'App\\Controllers\\ServiceController@index');
$router->get('/admin/servicos/novo', 'App\\Controllers\\ServiceController@create');
$router->post('/admin/servicos', 'App\\Controllers\\ServiceController@store');
$router->get('/admin/servicos/{id}/editar', 'App\\Controllers\\ServiceController@edit');
$router->post('/admin/servicos/{id}/excluir', 'App\\Controllers\\ServiceController@destroy');
$router->get('/admin/servicos/{id}', 'App\\Controllers\\ServiceController@show');
$router->post('/admin/servicos/{id}', 'App\\Controllers\\ServiceController@update');

$router->get('/admin/fornecedores', 'App\\Controllers\\SupplierController@index');
$router->get('/admin/fornecedores/novo', 'App\\Controllers\\SupplierController@create');
$router->post('/admin/fornecedores', 'App\\Controllers\\SupplierController@store');
$router->get('/admin/fornecedores/{id}/editar', 'App\\Controllers\\SupplierController@edit');
$router->post('/admin/fornecedores/{id}/excluir', 'App\\Controllers\\SupplierController@destroy');
$router->get('/admin/fornecedores/{id}', 'App\\Controllers\\SupplierController@show');
$router->post('/admin/fornecedores/{id}', 'App\\Controllers\\SupplierController@update');

$router->get('/admin/funcionarios', 'App\\Controllers\\EmployeeController@index');
$router->get('/admin/funcionarios/novo', 'App\\Controllers\\EmployeeController@create');
$router->post('/admin/funcionarios', 'App\\Controllers\\EmployeeController@store');
$router->get('/admin/funcionarios/{id}/editar', 'App\\Controllers\\EmployeeController@edit');
$router->post('/admin/funcionarios/{id}/excluir', 'App\\Controllers\\EmployeeController@destroy');
$router->get('/admin/funcionarios/{id}', 'App\\Controllers\\EmployeeController@show');
$router->post('/admin/funcionarios/{id}', 'App\\Controllers\\EmployeeController@update');

$router->get('/admin/mecanicos', 'App\\Controllers\\MechanicsController@index');
$router->get('/admin/mecanicos/novo', 'App\\Controllers\\MechanicsController@create');
$router->post('/admin/mecanicos', 'App\\Controllers\\MechanicsController@store');
$router->get('/admin/mecanicos/{id}/editar', 'App\\Controllers\\MechanicsController@edit');
$router->post('/admin/mecanicos/{id}/excluir', 'App\\Controllers\\MechanicsController@destroy');
$router->get('/admin/mecanicos/{id}', 'App\\Controllers\\MechanicsController@show');
$router->post('/admin/mecanicos/{id}', 'App\\Controllers\\MechanicsController@update');

// Estoque
$router->get('/admin/estoque', 'App\\Controllers\\PartController@index');
$router->get('/admin/estoque/novo', 'App\\Controllers\\PartController@create');
$router->post('/admin/estoque', 'App\\Controllers\\PartController@store');
$router->post('/admin/estoque/{id}/movimentar', 'App\\Controllers\\PartController@move');
$router->get('/admin/estoque/{id}/editar', 'App\\Controllers\\PartController@edit');
$router->post('/admin/estoque/{id}/excluir', 'App\\Controllers\\PartController@destroy');
$router->get('/admin/estoque/{id}', 'App\\Controllers\\PartController@show');
$router->post('/admin/estoque/{id}', 'App\\Controllers\\PartController@update');

// Usuários
$router->get('/admin/usuarios', 'App\\Controllers\\UserController@index');
$router->get('/admin/usuarios/novo', 'App\\Controllers\\UserController@create');
$router->post('/admin/usuarios', 'App\\Controllers\\UserController@store');
$router->post('/admin/usuarios/{id}/excluir', 'App\\Controllers\\UserController@destroy');
$router->get('/admin/usuarios/{id}/editar', 'App\\Controllers\\UserController@edit');
$router->post('/admin/usuarios/{id}', 'App\\Controllers\\UserController@update');

// Ordens de serviço
$router->get('/admin/os', 'App\\Controllers\\WorkOrderController@index');
$router->get('/admin/os/nova', 'App\\Controllers\\WorkOrderController@create');
$router->post('/admin/os', 'App\\Controllers\\WorkOrderController@store');
$router->post('/admin/os/{id}/status', 'App\\Controllers\\WorkOrderController@updateStatus');
$router->post('/admin/os/{id}/excluir', 'App\\Controllers\\WorkOrderController@destroy');
$router->post('/admin/os/{id}/itens', 'App\\Controllers\\WorkOrderController@addItem');
$router->post('/admin/os/{id}/itens/{item}/excluir', 'App\\Controllers\\WorkOrderController@deleteItem');
$router->post('/admin/os/{id}/ajustes', 'App\\Controllers\\WorkOrderController@adjustments');
$router->post('/admin/os/{id}/fotos', 'App\\Controllers\\WorkOrderController@uploadPhoto');
$router->post('/admin/os/{id}/fotos/{photo}/excluir', 'App\\Controllers\\WorkOrderController@deletePhoto');
$router->post('/admin/os/{id}/assinaturas', 'App\\Controllers\\WorkOrderController@saveSignatures');
$router->post('/admin/os/{id}/checklist', 'App\\Controllers\\WorkOrderController@saveChecklist');
$router->get('/admin/os/{id}/imprimir', 'App\\Controllers\\WorkOrderController@printView');
$router->get('/admin/os/{id}/editar', 'App\\Controllers\\WorkOrderController@edit');
$router->get('/admin/os/{id}', 'App\\Controllers\\WorkOrderController@show');
$router->post('/admin/os/{id}', 'App\\Controllers\\WorkOrderController@update');

// Orçamentos
$router->get('/admin/orcamentos', 'App\\Controllers\\BudgetController@index');
$router->get('/admin/orcamentos/novo', 'App\\Controllers\\BudgetController@create');
$router->post('/admin/orcamentos', 'App\\Controllers\\BudgetController@store');
$router->post('/admin/orcamentos/{id}/itens/{item}/excluir', 'App\\Controllers\\BudgetController@deleteItem');
$router->post('/admin/orcamentos/{id}/itens', 'App\\Controllers\\BudgetController@addItem');
$router->post('/admin/orcamentos/{id}/ajustes', 'App\\Controllers\\BudgetController@adjustments');
$router->post('/admin/orcamentos/{id}/status', 'App\\Controllers\\BudgetController@updateStatus');
$router->post('/admin/orcamentos/{id}/converter', 'App\\Controllers\\BudgetController@convert');
$router->post('/admin/orcamentos/{id}/excluir', 'App\\Controllers\\BudgetController@destroy');
$router->get('/admin/orcamentos/{id}/imprimir', 'App\\Controllers\\BudgetController@printView');
$router->get('/admin/orcamentos/{id}/editar', 'App\\Controllers\\BudgetController@edit');
$router->get('/admin/orcamentos/{id}', 'App\\Controllers\\BudgetController@show');
$router->post('/admin/orcamentos/{id}', 'App\\Controllers\\BudgetController@update');

// Agendamentos
$router->get('/admin/agendamentos', 'App\\Controllers\\AppointmentController@index');
$router->get('/admin/agendamentos/{id}', 'App\\Controllers\\AppointmentController@show');
$router->post('/admin/agendamentos/{id}/status', 'App\\Controllers\\AppointmentController@updateStatus');
$router->post('/admin/agendamentos/{id}/excluir', 'App\\Controllers\\AppointmentController@destroy');
$router->post('/admin/agendamentos/{id}/converter', 'App\\Controllers\\AppointmentController@convert');

// Financeiro
$router->get('/admin/financeiro/contas-receber', 'App\\Controllers\\FinancialController@receivables');
$router->get('/admin/financeiro/contas-pagar', 'App\\Controllers\\FinancialController@payables');
$router->get('/admin/financeiro/conta/nova', 'App\\Controllers\\FinancialController@create');
$router->post('/admin/financeiro/contas', 'App\\Controllers\\FinancialController@store');
$router->get('/admin/financeiro/fluxo', 'App\\Controllers\\FinancialController@flow');
$router->get('/admin/financeiro/caixa', 'App\\Controllers\\FinancialController@cash');
$router->post('/admin/financeiro/caixa/abrir', 'App\\Controllers\\FinancialController@openCash');
$router->post('/admin/financeiro/caixa/movimentar', 'App\\Controllers\\FinancialController@moveCash');
$router->post('/admin/financeiro/caixa/fechar', 'App\\Controllers\\FinancialController@closeCash');
$router->get('/admin/financeiro/caixa/{id}', 'App\\Controllers\\FinancialController@showRegister');
$router->post('/admin/financeiro/caixa/{id}/excluir', 'App\\Controllers\\FinancialController@destroyRegister');
$router->post('/admin/financeiro/contas/{id}/baixar', 'App\\Controllers\\FinancialController@pay');
$router->post('/admin/financeiro/contas/{id}/cancelar', 'App\\Controllers\\FinancialController@cancel');
$router->post('/admin/financeiro/contas/{id}/excluir', 'App\\Controllers\\FinancialController@destroy');
$router->get('/admin/financeiro/contas/{id}/editar', 'App\\Controllers\\FinancialController@edit');
$router->post('/admin/financeiro/contas/{id}', 'App\\Controllers\\FinancialController@update');

// Comissões
$router->get('/admin/comissoes', 'App\\Controllers\\CommissionController@index');
$router->get('/admin/comissoes/{id}/editar', 'App\\Controllers\\CommissionController@edit');
$router->get('/admin/comissoes/{id}', 'App\\Controllers\\CommissionController@show');
$router->post('/admin/comissoes/pagar-lote', 'App\\Controllers\\CommissionController@payAll');
$router->post('/admin/comissoes/{id}/pagar', 'App\\Controllers\\CommissionController@pay');
$router->post('/admin/comissoes/{id}/excluir', 'App\\Controllers\\CommissionController@destroy');
$router->post('/admin/comissoes/{id}', 'App\\Controllers\\CommissionController@update');

// Compras
$router->get('/admin/compras', 'App\\Controllers\\PurchaseController@index');
$router->get('/admin/compras/nova', 'App\\Controllers\\PurchaseController@create');
$router->post('/admin/compras', 'App\\Controllers\\PurchaseController@store');
$router->get('/admin/compras/{id}/editar', 'App\\Controllers\\PurchaseController@edit');
$router->post('/admin/compras/{id}', 'App\\Controllers\\PurchaseController@update');
$router->post('/admin/compras/{id}/itens/{item}/excluir', 'App\\Controllers\\PurchaseController@deleteItem');
$router->post('/admin/compras/{id}/itens', 'App\\Controllers\\PurchaseController@addItem');
$router->post('/admin/compras/{id}/receber', 'App\\Controllers\\PurchaseController@receive');
$router->post('/admin/compras/{id}/cancelar', 'App\\Controllers\\PurchaseController@cancel');
$router->post('/admin/compras/{id}/excluir', 'App\\Controllers\\PurchaseController@destroy');
$router->get('/admin/compras/{id}', 'App\\Controllers\\PurchaseController@show');

// Relatórios
$router->get('/admin/relatorios', 'App\\Controllers\\ReportController@index');

// Configurações e site
$router->get('/admin/configuracoes', 'App\\Controllers\\SettingsController@index');
$router->post('/admin/configuracoes', 'App\\Controllers\\SettingsController@update');
$router->post('/admin/configuracoes/banner/{id}/alternar', 'App\\Controllers\\SettingsController@toggleBanner');
$router->post('/admin/configuracoes/banner/{id}/excluir', 'App\\Controllers\\SettingsController@deleteBanner');
$router->get('/admin/site', 'App\\Controllers\\SiteAdminController@index');
$router->post('/admin/site/galeria', 'App\\Controllers\\SiteAdminController@storeGallery');
$router->post('/admin/site/galeria/{id}/alternar', 'App\\Controllers\\SiteAdminController@toggleGallery');
$router->post('/admin/site/galeria/{id}/excluir', 'App\\Controllers\\SiteAdminController@deleteGallery');
$router->post('/admin/site/depoimentos', 'App\\Controllers\\SiteAdminController@storeTestimonial');
$router->post('/admin/site/depoimentos/{id}', 'App\\Controllers\\SiteAdminController@updateTestimonial');
$router->post('/admin/site/depoimentos/{id}/alternar', 'App\\Controllers\\SiteAdminController@toggleTestimonial');
$router->post('/admin/site/depoimentos/{id}/excluir', 'App\\Controllers\\SiteAdminController@deleteTestimonial');

// Backup e auditoria
$router->get('/admin/backup', 'App\\Controllers\\BackupController@index');
$router->post('/admin/backup', 'App\\Controllers\\BackupController@create');
$router->get('/admin/backup/{id}/baixar', 'App\\Controllers\\BackupController@download');
$router->post('/admin/backup/{id}/restaurar', 'App\\Controllers\\BackupController@restore');
$router->post('/admin/backup/{id}/excluir', 'App\\Controllers\\BackupController@destroy');
$router->get('/admin/auditoria', 'App\\Controllers\\AuditController@index');
