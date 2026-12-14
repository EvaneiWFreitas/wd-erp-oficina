<?php
/** @var array $appointment */
/** @var array $statuses */
$a = $appointment;
$whats = preg_replace('/\D/', '', (string)($a['whatsapp'] ?: $a['phone']));
$locked = in_array($a['status'], ['concluido', 'cancelado', 'rejeitado'], true);
?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
  <div>
    <nav aria-label="breadcrumb"><ol class="breadcrumb small mb-1"><li class="breadcrumb-item"><a href="<?= e(url('admin/agendamentos')) ?>">Agendamentos</a></li><li class="breadcrumb-item active">#<?= (int)$a['id'] ?></li></ol></nav>
    <h1 class="h4 mb-1"><?= e($a['name']) ?> <?= status_badge($a['status']) ?></h1>
    <p class="text-secondary small mb-0">Solicitado em <?= e(datetimebr($a['created_at'])) ?></p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= e(url('admin/agendamentos')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
    <?php if ($whats): ?><a class="btn btn-outline-success" target="_blank" rel="noopener" href="https://wa.me/55<?= e($whats) ?>"><i class="bi bi-whatsapp me-1"></i>WhatsApp</a><?php endif; ?>
    <form class="d-inline" method="post" action="<?= e(url('admin/agendamentos/' . $a['id'] . '/excluir')) ?>" onsubmit="return confirm('Excluir este agendamento? Esta ação não pode ser desfeita.');">
      <?= csrf_field() ?>
      <button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Excluir</button>
    </form>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">Dados do agendamento</h2>
        <div class="row g-3 small">
          <div class="col-sm-6"><div class="text-secondary">Solicitante</div><div class="fw-semibold"><?= e($a['name']) ?></div></div>
          <div class="col-sm-6"><div class="text-secondary">Status</div><div><?= status_badge($a['status']) ?></div></div>
          <div class="col-sm-6"><div class="text-secondary">Telefone</div><div class="fw-semibold"><?= e($a['phone'] ?: '—') ?></div></div>
          <div class="col-sm-6"><div class="text-secondary">WhatsApp</div><div class="fw-semibold"><?= e($a['whatsapp'] ?: '—') ?></div></div>
          <div class="col-sm-6"><div class="text-secondary">E-mail</div><div class="fw-semibold"><?= e($a['email'] ?: '—') ?></div></div>
          <div class="col-sm-6"><div class="text-secondary">Tipo de veículo</div><div class="fw-semibold"><?= $a['vehicle_type'] === 'motocicleta' ? 'Motocicleta' : 'Automóvel' ?></div></div>
          <div class="col-sm-6"><div class="text-secondary">Veículo</div><div class="fw-semibold"><?= e(trim(($a['brand'] ?: '') . ' ' . ($a['model'] ?: '')) ?: 'Não informado') ?></div></div>
          <div class="col-sm-6"><div class="text-secondary">Serviço desejado</div><div class="fw-semibold"><?= e($a['service'] ?: '—') ?></div></div>
          <div class="col-sm-6"><div class="text-secondary">Data pretendida</div><div class="fw-semibold"><?= e(datebr($a['desired_date'])) ?></div></div>
          <div class="col-sm-6"><div class="text-secondary">Horário</div><div class="fw-semibold"><?= e($a['desired_time']) ?></div></div>
        </div>
        <?php if ($a['description']): ?>
          <hr>
          <div class="small text-secondary mb-1">Descrição do problema</div>
          <div class="small"><?= nl2br(e($a['description'])) ?></div>
        <?php endif; ?>
        <?php if ($a['admin_notes']): ?>
          <hr>
          <div class="small text-secondary mb-1">Anotações internas</div>
          <div class="small"><?= nl2br(e($a['admin_notes'])) ?></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">Atualizar status</h2>
        <form method="post" action="<?= e(url('admin/agendamentos/' . $a['id'] . '/status')) ?>">
          <?= csrf_field() ?>
          <div class="d-flex gap-2 mb-2">
            <select class="form-select" name="status">
              <?php foreach ($statuses as $k => $label): ?><option value="<?= e($k) ?>" <?= selected($a['status'], $k) ?>><?= e($label) ?></option><?php endforeach; ?>
            </select>
            <button class="btn btn-outline-primary text-nowrap"><i class="bi bi-check2 me-1"></i>Salvar</button>
          </div>
          <label class="form-label small">Anotações internas</label>
          <textarea class="form-control" name="admin_notes" rows="2"><?= e($a['admin_notes']) ?></textarea>
        </form>
      </div>
    </div>
    <?php if (!$locked): ?>
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <h2 class="h6 mb-2">Gerar ordem de serviço</h2>
          <p class="small text-secondary">Cria (ou vincula) o cliente e o veículo e abre uma OS com este serviço.</p>
          <form method="post" action="<?= e(url('admin/agendamentos/' . $a['id'] . '/converter')) ?>" onsubmit="return confirm('Gerar uma OS a partir deste agendamento?');">
            <?= csrf_field() ?>
            <button class="btn btn-primary w-100"><i class="bi bi-clipboard-plus me-1"></i>Gerar OS</button>
          </form>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>
