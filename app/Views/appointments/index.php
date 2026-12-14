<?php
/** @var array $result */
/** @var string $q */
/** @var string $status */
/** @var string $date */
/** @var array $statuses */
/** @var int $pending */
/** @var array $upcoming */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Agendamentos</h1>
    <p class="text-secondary small mb-0"><?= number_format($result['total'], 0, ',', '.') ?> registro(s) · <?= (int)$pending ?> solicitação(ões) pendente(s)</p>
  </div>
  <a class="btn btn-outline-primary" href="<?= e(url('')) ?>" target="_blank"><i class="bi bi-globe me-1"></i>Abrir site de agendamento</a>
</div>

<?php if ($upcoming): ?>
<div class="card border-0 shadow-sm mb-3">
  <div class="card-body">
    <h2 class="h6 mb-3"><i class="bi bi-calendar-week me-1"></i>Próximos 7 dias</h2>
    <div class="d-flex gap-3 overflow-auto pb-1">
      <?php foreach ($upcoming as $u): ?>
        <div class="border rounded p-2 flex-shrink-0" style="min-width:200px">
          <div class="small text-secondary"><?= e(datebr($u['desired_date'])) ?> às <?= e($u['desired_time']) ?></div>
          <div class="fw-semibold small"><?= e($u['name']) ?></div>
          <div class="small text-secondary"><?= e(trim(($u['brand'] ?: '') . ' ' . ($u['model'] ?: '')) ?: 'Veículo não informado') ?></div>
          <div class="small"><?= e($u['service'] ?: 'Serviço a definir') ?></div>
          <div class="mt-1"><?= status_badge($u['status']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <form class="row g-2 mb-3" method="get">
      <div class="col-md-4"><div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Nome, telefone, veículo ou serviço"></div></div>
      <div class="col-md-2"><input class="form-control" type="date" name="date" value="<?= e($date) ?>"></div>
      <div class="col-md-3"><select class="form-select" name="status"><option value="">Todos os status</option><?php foreach ($statuses as $k => $label): ?><option value="<?= e($k) ?>" <?= selected($status, $k) ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-2"><button class="btn btn-outline-primary w-100"><i class="bi bi-funnel me-1"></i>Filtrar</button></div>
    </form>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Solicitante</th><th>Veículo</th><th>Serviço</th><th>Data desejada</th><th>Status</th><th class="text-end">Ações</th></tr></thead>
        <tbody>
        <?php if (!$result['rows']): ?><tr><td colspan="6" class="text-center text-secondary py-4">Nenhum agendamento encontrado.</td></tr><?php endif; ?>
        <?php foreach ($result['rows'] as $a): ?>
          <tr>
            <td>
              <div class="fw-semibold"><?= e($a['name']) ?></div>
              <div class="small text-secondary"><?= e($a['phone'] ?: '—') ?><?= $a['whatsapp'] ? ' · WhatsApp ' . e($a['whatsapp']) : '' ?></div>
            </td>
            <td class="small"><?= e(trim(($a['brand'] ?: '') . ' ' . ($a['model'] ?: '')) ?: '—') ?><div class="text-secondary"><?= $a['vehicle_type'] === 'motocicleta' ? 'Motocicleta' : 'Automóvel' ?></div></td>
            <td class="small"><?= e($a['service'] ?: '—') ?><?php if ($a['description']): ?><div class="text-secondary"><?= e(mb_strimwidth($a['description'], 0, 70, '…')) ?></div><?php endif; ?></td>
            <td class="small"><?= e(datebr($a['desired_date'])) ?><div class="text-secondary"><?= e($a['desired_time']) ?></div></td>
            <td><?= status_badge($a['status']) ?></td>
            <td class="text-end">
              <div class="d-inline-flex flex-column gap-1 align-items-stretch" style="min-width:180px">
                <div class="d-flex gap-1">
                  <a class="btn btn-sm btn-outline-secondary flex-fill" href="<?= e(url('admin/agendamentos/' . $a['id'])) ?>" title="Visualizar"><i class="bi bi-eye"></i></a>
                  <form class="flex-fill d-inline" method="post" action="<?= e(url('admin/agendamentos/' . $a['id'] . '/excluir')) ?>" onsubmit="return confirm('Excluir este agendamento? Esta ação não pode ser desfeita.');">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger w-100" title="Excluir"><i class="bi bi-trash"></i></button>
                  </form>
                </div>
                <form method="post" action="<?= e(url('admin/agendamentos/' . $a['id'] . '/status')) ?>" class="d-flex gap-1">
                  <?= csrf_field() ?>
                  <select class="form-select form-select-sm" name="status">
                    <?php foreach ($statuses as $k => $label): ?><option value="<?= e($k) ?>" <?= selected($a['status'], $k) ?>><?= e($label) ?></option><?php endforeach; ?>
                  </select>
                  <button class="btn btn-sm btn-outline-primary" title="Salvar status"><i class="bi bi-check2"></i></button>
                </form>
                <?php if (!in_array($a['status'], ['concluido', 'cancelado', 'rejeitado'], true)): ?>
                  <form method="post" action="<?= e(url('admin/agendamentos/' . $a['id'] . '/converter')) ?>" onsubmit="return confirm('Gerar uma OS a partir deste agendamento?');"><?= csrf_field() ?><button class="btn btn-sm btn-primary w-100"><i class="bi bi-clipboard-plus me-1"></i>Gerar OS</button></form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php if ($a['admin_notes']): ?><tr><td colspan="6" class="small text-secondary bg-body-tertiary"><strong>Anotações:</strong> <?= nl2br(e($a['admin_notes'])) ?></td></tr><?php endif; ?>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3">
      <div class="small text-secondary">Página <?= (int)$result['page'] ?> de <?= max(1, (int)ceil($result['total'] / $result['per_page'])) ?></div>
      <?= pagination_links((int)$result['page'], (int)$result['total'], (int)$result['per_page'], ['q' => $q, 'status' => $status, 'date' => $date]) ?>
    </div>
  </div>
</div>
