<?php
/** @var array $client */
/** @var array $vehicles */
/** @var array $orders */
/** @var array $accounts */
$whats = preg_replace('/\D/', '', $client['whatsapp'] ?: $client['phone']);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1"><?= e($client['name']) ?></h1>
    <p class="text-secondary small mb-0">Cliente <?= e($client['code']) ?> · cadastrado em <?= e(datebr($client['created_at'])) ?></p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= e(url('admin/clientes')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <?php if ($whats): ?><a href="https://wa.me/55<?= e($whats) ?>" target="_blank" rel="noopener" class="btn btn-outline-success"><i class="bi bi-whatsapp me-1"></i>WhatsApp</a><?php endif; ?>
    <a href="<?= e(url('admin/veiculos/novo?client_id=' . $client['id'])) ?>" class="btn btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Veículo</a>
    <a href="<?= e(url('admin/os/nova?client_id=' . $client['id'])) ?>" class="btn btn-primary"><i class="bi bi-clipboard-plus me-1"></i>Nova OS</a>
    <a href="<?= e(url('admin/clientes/' . $client['id'] . '/editar')) ?>" class="btn btn-outline-primary"><i class="bi bi-pencil"></i></a>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">Dados do cliente</h2>
        <div class="small">
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Tipo</span><span><?= e($client['person_type'] === 'PJ' ? 'Pessoa jurídica' : 'Pessoa física') ?></span></div>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">CPF/CNPJ</span><span><?= e($client['document'] ?: '—') ?></span></div>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">RG/IE</span><span><?= e($client['rg_ie'] ?: '—') ?></span></div>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Nascimento</span><span><?= e(datebr($client['birth_date'])) ?></span></div>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Telefone</span><span><?= e($client['phone'] ?: '—') ?></span></div>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">WhatsApp</span><span><?= e($client['whatsapp'] ?: '—') ?></span></div>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">E-mail</span><span><?= e($client['email'] ?: '—') ?></span></div>
        </div>
        <hr>
        <div class="small text-secondary mb-1">Endereço</div>
        <div class="small"><?= e(trim(($client['address'] ?: '—') . ($client['number'] ? ', ' . $client['number'] : '') . ($client['complement'] ? ' — ' . $client['complement'] : ''))) ?><br>
          <?= e(trim(($client['neighborhood'] ?: '') . ' ' . ($client['city'] ?: '') . ($client['state'] ? '/' . $client['state'] : ''))) ?><br>
          CEP: <?= e($client['zip'] ?: '—') ?>
        </div>
        <?php if ($client['notes']): ?><hr><div class="small text-secondary mb-1">Observações</div><div class="small"><?= nl2br(e($client['notes'])) ?></div><?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h2 class="h6 mb-0">Veículos (<?= count($vehicles) ?>)</h2>
        </div>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Veículo</th><th>Placa</th><th>Categoria</th><th>KM</th><th></th></tr></thead>
            <tbody>
            <?php if (!$vehicles): ?><tr><td colspan="5" class="text-center text-secondary py-3">Nenhum veículo cadastrado.</td></tr><?php endif; ?>
            <?php foreach ($vehicles as $v): ?>
              <tr>
                <td><a class="fw-semibold" href="<?= e(url('admin/veiculos/' . $v['id'])) ?>"><?= e($v['brand'] . ' ' . $v['model']) ?></a><div class="small text-secondary"><?= e($v['color']) ?> <?= $v['year_model'] ? '· ' . (int)$v['year_model'] : '' ?></div></td>
                <td class="font-monospace"><?= e($v['plate'] ?: '—') ?></td>
                <td><?= $v['category'] === 'motocicleta' ? 'Motocicleta' : 'Automóvel' ?></td>
                <td><?= $v['mileage'] !== null ? number_format((int)$v['mileage'], 0, ',', '.') : '—' ?></td>
                <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/os/nova?client_id=' . $client['id'] . '&vehicle_id=' . $v['id'])) ?>">Nova OS</a></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h6 mb-2">Histórico de atendimentos (<?= count($orders) ?>)</h2>
        <div class="table-responsive">
          <table class="table table-sm table-hover align-middle mb-0">
            <thead><tr><th>OS</th><th>Veículo</th><th>Entrada</th><th>Status</th><th class="text-end">Total</th></tr></thead>
            <tbody>
            <?php if (!$orders): ?><tr><td colspan="5" class="text-center text-secondary py-3">Nenhum atendimento registrado.</td></tr><?php endif; ?>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td><a href="<?= e(url('admin/os/' . $o['id'])) ?>" class="fw-semibold"><?= e($o['number']) ?></a></td>
                <td class="small"><?= e($o['brand'] . ' ' . $o['model']) ?> <span class="text-secondary"><?= e($o['plate']) ?></span></td>
                <td class="small"><?= e(datebr($o['created_at'])) ?></td>
                <td><?= status_badge($o['status']) ?></td>
                <td class="text-end"><?= money($o['total']) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
