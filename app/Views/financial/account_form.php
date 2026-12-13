<?php
/** @var array|null $account */
/** @var string $type */
/** @var array $categories */
/** @var array $costCenters */
/** @var array $clients */
/** @var array $suppliers */
$isReceivable = $type === 'receber';
$action = $account ? url('admin/financeiro/contas/' . $account['id']) : url('admin/financeiro/contas');
$defaultDue = date('Y-m-d', strtotime('+' . (int)setting('financial_default_due_days', 30) . ' days'));
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1"><?= $account ? 'Editar conta' : 'Nova conta' ?> <?= $isReceivable ? 'a receber' : 'a pagar' ?></h1>
    <p class="text-secondary small mb-0"><?= $isReceivable ? 'Valores que a oficina tem a receber.' : 'Valores que a oficina deve pagar.' ?></p>
  </div>
  <a class="btn btn-outline-secondary" href="<?= e(url($isReceivable ? 'admin/financeiro/contas-receber' : 'admin/financeiro/contas-pagar')) ?>"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<form method="post" action="<?= e($action) ?>" class="row g-3">
  <?= csrf_field() ?>
  <input type="hidden" name="type" value="<?= e($type) ?>">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body row g-3">
        <div class="col-12">
          <label class="form-label">Descrição <span class="text-danger">*</span></label>
          <input class="form-control" name="description" maxlength="200" required value="<?= e(old('description', $account['description'] ?? '')) ?>" placeholder="Ex.: <?= $isReceivable ? 'Serviço de revisão — OS 2026-0001' : 'Compra de peças — fornecedor X' ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Valor <span class="text-danger">*</span></label>
          <input class="form-control" name="amount" required value="<?= e(old('amount', $account ? number_format((float)$account['amount'], 2, ',', '') : '')) ?>" placeholder="0,00">
        </div>
        <div class="col-md-4">
          <label class="form-label">Vencimento <span class="text-danger">*</span></label>
          <input class="form-control" type="date" name="due_date" required value="<?= e(old('due_date', $account ? input_date($account['due_date']) : $defaultDue)) ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Categoria</label>
          <select class="form-select" name="category_id">
            <option value="">Sem categoria</option>
            <?php foreach ($categories as $id => $name): ?><option value="<?= (int)$id ?>" <?= selected(old('category_id', $account['category_id'] ?? ''), $id) ?>><?= e($name) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Centro de custo</label>
          <select class="form-select" name="cost_center_id">
            <option value="">Não informado</option>
            <?php foreach ($costCenters as $id => $name): ?><option value="<?= (int)$id ?>" <?= selected(old('cost_center_id', $account['cost_center_id'] ?? ''), $id) ?>><?= e($name) ?></option><?php endforeach; ?>
          </select>
        </div>
        <?php if ($isReceivable): ?>
          <div class="col-md-4">
            <label class="form-label">Cliente</label>
            <select class="form-select" name="client_id">
              <option value="">Não vinculado</option>
              <?php foreach ($clients as $id => $name): ?><option value="<?= (int)$id ?>" <?= selected(old('client_id', $account['client_id'] ?? ''), $id) ?>><?= e($name) ?></option><?php endforeach; ?>
            </select>
          </div>
        <?php else: ?>
          <div class="col-md-4">
            <label class="form-label">Fornecedor</label>
            <select class="form-select" name="supplier_id">
              <option value="">Não vinculado</option>
              <?php foreach ($suppliers as $id => $name): ?><option value="<?= (int)$id ?>" <?= selected(old('supplier_id', $account['supplier_id'] ?? ''), $id) ?>><?= e($name) ?></option><?php endforeach; ?>
            </select>
          </div>
        <?php endif; ?>
        <div class="col-md-4">
          <label class="form-label">Forma de pagamento prevista</label>
          <select class="form-select" name="payment_method">
            <option value="">Não informada</option>
            <?php foreach (\App\Core\Labels::PAYMENT_METHODS as $k => $label): ?><option value="<?= e($k) ?>" <?= selected(old('payment_method', $account['payment_method'] ?? ''), $k) ?>><?= e($label) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Status</label>
          <select class="form-select" name="status">
            <?php foreach (['aberto' => 'Em aberto', 'parcial' => 'Pagamento parcial'] as $k => $label): ?><option value="<?= e($k) ?>" <?= selected(old('status', $account['status'] ?? 'aberto'), $k) ?>><?= e($label) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Observações</label>
          <textarea class="form-control" name="notes" rows="3" maxlength="2000"><?= e(old('notes', $account['notes'] ?? '')) ?></textarea>
        </div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Salvar conta</button>
      <a class="btn btn-outline-secondary" href="<?= e(url($isReceivable ? 'admin/financeiro/contas-receber' : 'admin/financeiro/contas-pagar')) ?>">Cancelar</a>
    </div>
  </div>
  <?php if ($account && (float)$account['paid_amount'] > 0): ?>
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <h2 class="h6">Pagamentos registrados</h2>
          <p class="mb-1 small text-secondary">Valor da conta: <strong><?= money($account['amount']) ?></strong></p>
          <p class="mb-1 small text-secondary"><?= $isReceivable ? 'Recebido' : 'Pago' ?>: <strong class="text-success"><?= money($account['paid_amount']) ?></strong></p>
          <p class="mb-0 small text-secondary">Saldo: <strong><?= money((float)$account['amount'] - (float)$account['paid_amount']) ?></strong></p>
        </div>
      </div>
    </div>
  <?php endif; ?>
</form>
