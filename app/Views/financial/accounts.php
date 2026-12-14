<?php
/** @var array $result */
/** @var string $type */
/** @var string $q */
/** @var string $status */
/** @var string $from */
/** @var string $to */
/** @var array $totals */
/** @var array $statuses */
/** @var array|null $cashRegister */
$isReceivable = $type === 'receber';
$listUrl = $isReceivable ? 'admin/financeiro/contas-receber' : 'admin/financeiro/contas-pagar';
$methods = \App\Core\Labels::PAYMENT_METHODS;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1"><?= $isReceivable ? 'Contas a Receber' : 'Contas a Pagar' ?></h1>
    <p class="text-secondary small mb-0"><?= number_format($result['total'], 0, ',', '.') ?> registro(s) no filtro atual</p>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?= e(url('admin/financeiro/fluxo')) ?>"><i class="bi bi-graph-up me-1"></i>Fluxo de caixa</a>
    <a class="btn btn-outline-secondary" href="<?= e(url('admin/financeiro/caixa')) ?>"><i class="bi bi-cash-stack me-1"></i>Caixa</a>
    <a class="btn btn-primary" href="<?= e(url('admin/financeiro/conta/nova?type=' . $type)) ?>"><i class="bi bi-plus-lg me-1"></i><?= $isReceivable ? 'Nova conta a receber' : 'Nova conta a pagar' ?></a>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Total</div><div class="h4 mb-0"><?= money($totals['total']) ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small"><?= $isReceivable ? 'Recebido' : 'Pago' ?></div><div class="h4 mb-0 text-success"><?= money($totals['paid']) ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Em aberto</div><div class="h4 mb-0 text-primary"><?= money($totals['open']) ?></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-secondary small">Vencido</div><div class="h4 mb-0 text-danger"><?= money($totals['overdue']) ?></div></div></div></div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <form class="row g-2 mb-3" method="get">
      <div class="col-md-4"><div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Descrição, cliente ou fornecedor"></div></div>
      <div class="col-md-3"><select class="form-select" name="status"><option value="">Todos os status</option><?php foreach ($statuses as $k => $label): ?><option value="<?= e($k) ?>" <?= selected($status, $k) ?>><?= e($label) ?></option><?php endforeach; ?><option value="vencida" <?= selected($status, 'vencida') ?>>Vencidas</option></select></div>
      <div class="col-md-2"><input class="form-control" type="date" name="from" value="<?= e($from) ?>" title="Vencimento de"></div>
      <div class="col-md-2"><input class="form-control" type="date" name="to" value="<?= e($to) ?>" title="Vencimento até"></div>
      <div class="col-md-1"><button class="btn btn-outline-primary w-100" title="Filtrar"><i class="bi bi-funnel"></i></button></div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Descrição</th><th><?= $isReceivable ? 'Cliente' : 'Fornecedor' ?></th><th>Categoria</th><th>Vencimento</th><th class="text-end">Valor</th><th class="text-end"><?= $isReceivable ? 'Recebido' : 'Pago' ?></th><th>Status</th><th class="text-end">Ações</th></tr></thead>
        <tbody>
        <?php if (!$result['rows']): ?><tr><td colspan="8" class="text-center text-secondary py-4">Nenhuma conta encontrada.</td></tr><?php endif; ?>
        <?php foreach ($result['rows'] as $a): $remaining = (float)$a['amount'] - (float)$a['paid_amount']; $overdue = in_array($a['status'], ['aberto', 'parcial'], true) && $a['due_date'] < date('Y-m-d'); ?>
          <tr>
            <td>
              <div class="fw-semibold"><?= e($a['description']) ?></div>
              <div class="small text-secondary">
                <?= $a['os_number'] ? 'OS ' . e($a['os_number']) . ' · ' : '' ?>
                <?= e($a['cost_center_name'] ?: 'Sem centro de custo') ?>
              </div>
            </td>
            <td class="small"><?= e($a['client_name'] ?: $a['supplier_name'] ?: '—') ?></td>
            <td class="small"><?= e($a['category_name'] ?: '—') ?></td>
            <td class="small <?= $overdue ? 'text-danger fw-semibold' : '' ?>"><?= e(datebr($a['due_date'])) ?><?= $overdue ? '<div class="small">vencida</div>' : '' ?></td>
            <td class="text-end fw-semibold"><?= money($a['amount']) ?></td>
            <td class="text-end <?= (float)$a['paid_amount'] > 0 ? 'text-success' : 'text-secondary' ?>"><?= money($a['paid_amount']) ?></td>
            <td><?= status_badge($a['status']) ?></td>
            <td class="text-end">
              <div class="d-flex justify-content-end gap-1">
                <?php if (in_array($a['status'], ['aberto', 'parcial'], true)): ?>
                  <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#pay<?= (int)$a['id'] ?>"><i class="bi bi-cash-coin"></i></button>
                <?php endif; ?>
                <?php if ($a['status'] !== 'pago'): ?>
                  <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('admin/financeiro/contas/' . $a['id'] . '/editar')) ?>"><i class="bi bi-pencil"></i></a>
                  <form method="post" action="<?= e(url('admin/financeiro/contas/' . $a['id'] . '/cancelar')) ?>" onsubmit="return confirm('Cancelar esta conta?');"><?= csrf_field() ?><button class="btn btn-sm btn-outline-warning"><i class="bi bi-x-circle"></i></button></form>
                <?php endif; ?>
                <form method="post" action="<?= e(url('admin/financeiro/contas/' . $a['id'] . '/excluir')) ?>" onsubmit="return confirm('Excluir definitivamente esta conta? Os movimentos de caixa vinculados também serão removidos.');"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
              </div>
            </td>
          </tr>
          <?php if (in_array($a['status'], ['aberto', 'parcial'], true)): ?>
          <tr class="collapse" id="pay<?= (int)$a['id'] ?>">
            <td colspan="8" class="bg-body-tertiary">
              <form class="row g-2 align-items-end" method="post" action="<?= e(url('admin/financeiro/contas/' . $a['id'] . '/baixar')) ?>">
                <?= csrf_field() ?>
                <div class="col-md-3"><label class="form-label small mb-1">Valor da baixa</label><input class="form-control form-control-sm" name="amount" value="<?= e(number_format($remaining, 2, ',', '')) ?>"></div>
                <div class="col-md-3"><label class="form-label small mb-1">Forma de pagamento</label><select class="form-select form-select-sm" name="payment_method"><?php foreach ($methods as $k => $label): ?><option value="<?= e($k) ?>" <?= selected($a['payment_method'] ?: 'dinheiro', $k) ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-4"><div class="small text-secondary">Saldo devedor: <strong><?= money($remaining) ?></strong> · <?= $cashRegister ? 'A baixa será lançada no caixa aberto.' : 'Caixa fechado — a baixa não será lançada no caixa.' ?></div></div>
                <div class="col-md-2"><button class="btn btn-success btn-sm w-100"><i class="bi bi-check2 me-1"></i>Confirmar baixa</button></div>
              </form>
            </td>
          </tr>
          <?php endif; ?>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3">
      <div class="small text-secondary">Página <?= (int)$result['page'] ?> de <?= max(1, (int)ceil($result['total'] / $result['per_page'])) ?></div>
      <?= pagination_links((int)$result['page'], (int)$result['total'], (int)$result['per_page'], ['q' => $q, 'status' => $status, 'from' => $from, 'to' => $to]) ?>
    </div>
  </div>
</div>
