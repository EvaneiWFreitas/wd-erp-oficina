<?php
/** @var array $status */
/** @var array $licenses */
/** @var array $history */
/** @var ?string $generatedKey */
/** @var array $types */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Licenciamento do sistema</h1>
    <p class="text-secondary small mb-0">Controle de validade, ativação e histórico de licenças.</p>
  </div>
  <a href="<?= e(url('admin')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
</div>

<?php if (!$status['valid']): ?>
  <div class="alert alert-danger"><i class="bi bi-shield-x me-1"></i> <strong>Sistema bloqueado.</strong> <?= e($status['reason']) ?>
    <a href="<?= e(url('licenca')) ?>" class="alert-link ms-1">Ir para a tela de ativação</a>
  </div>
<?php endif; ?>

<div class="row g-3 mb-4">
  <div class="col-lg-5">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="small text-secondary">Situação atual</div>
            <div class="h5 mb-1"><?= $status['valid'] ? '<span class="text-success"><i class="bi bi-check-circle-fill"></i> Ativa</span>' : '<span class="text-danger"><i class="bi bi-x-circle-fill"></i> Bloqueada</span>' ?></div>
            <div class="text-secondary small"><?= e(\App\Core\License::typeLabel($status['type'])) ?></div>
          </div>
          <div class="stat-icon bg-soft-<?= $status['valid'] ? 'success' : 'danger' ?>" style="width:52px;height:52px"><i class="bi bi-shield-check fs-4"></i></div>
        </div>
        <hr>
        <div class="row g-2 small">
          <div class="col-6"><span class="text-secondary d-block">Ativação</span><?= e(datetimebr($status['starts_at'])) ?></div>
          <div class="col-6"><span class="text-secondary d-block">Vencimento</span><?= $status['expires_at'] ? e(datetimebr($status['expires_at'])) : 'Vitalícia' ?></div>
          <div class="col-6 mt-2"><span class="text-secondary d-block">Dias restantes</span><strong><?= $status['expires_at'] ? (int)$status['remaining_days'] . ' dia(s)' : '∞' ?></strong></div>
          <div class="col-6 mt-2"><span class="text-secondary d-block">Código da instalação</span><span class="font-monospace"><?= e($installId) ?></span></div>
        </div>
        <?php if ($status['valid'] && $status['expires_at'] && $status['remaining_days'] <= (int)setting('license_warning_days', 15)): ?>
          <div class="alert alert-warning small mt-3 mb-0"><i class="bi bi-exclamation-triangle me-1"></i>Licença próxima do vencimento. Gere uma nova chave ou prorrogue abaixo.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <h2 class="h6 mb-3"><i class="bi bi-gear-wide-connected me-1"></i>Gerenciar licença</h2>
        <form method="post" class="row g-2 align-items-end mb-3">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="gerar">
          <div class="col-md-7">
            <label class="form-label">Gerar chave de ativação</label>
            <select class="form-select" name="type">
              <?php foreach ($types as $k => $label): ?><option value="<?= e($k) ?>"><?= e($label) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-5"><button class="btn btn-primary w-100"><i class="bi bi-key me-1"></i>Gerar chave</button></div>
        </form>
        <?php if ($generatedKey): ?>
          <div class="alert alert-success">
            <div class="small mb-1 fw-semibold">Chave gerada para esta instalação — copie e guarde:</div>
            <textarea class="form-control font-monospace small" rows="3" readonly onclick="this.select()"><?= e($generatedKey) ?></textarea>
            <form method="post" action="<?= e(url('licenca/ativar')) ?>" class="mt-2"><?= csrf_field() ?>
              <input type="hidden" name="license_key" value="<?= e($generatedKey) ?>">
              <button class="btn btn-sm btn-success"><i class="bi bi-shield-check me-1"></i>Ativar esta chave agora</button>
            </form>
          </div>
        <?php endif; ?>
        <hr>
        <form method="post" class="row g-2 align-items-end mb-3" onsubmit="return confirm('Confirma a prorrogação manual da licença?');">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="prorrogar">
          <div class="col-md-7">
            <label class="form-label">Prorrogação manual (dias)</label>
            <input class="form-control" type="number" name="days" min="1" max="3650" value="30" required>
          </div>
          <div class="col-md-5"><button class="btn btn-outline-primary w-100"><i class="bi bi-calendar-plus me-1"></i>Prorrogar</button></div>
        </form>
        <hr>
        <form method="post" action="<?= e(url('licenca/ativar')) ?>" class="row g-2 align-items-end">
          <?= csrf_field() ?>
          <div class="col-md-9">
            <label class="form-label">Ativar uma chave recebida</label>
            <input class="form-control font-monospace" name="license_key" placeholder="WDK1...." required>
          </div>
          <div class="col-md-3"><button class="btn btn-outline-success w-100">Ativar</button></div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <h2 class="h6 mb-3">Histórico de licenças</h2>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Tipo</th><th>Período</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($licenses as $l): ?>
              <tr>
                <td class="small"><?= e(\App\Core\License::typeLabel($l['license_type'])) ?><div class="text-secondary" style="font-size:.7rem"><?= e($l['install_id']) ?></div></td>
                <td class="small"><?= e(datebr($l['starts_at'])) ?><br>até <?= $l['expires_at'] ? e(datebr($l['expires_at'])) : 'vitalícia' ?></td>
                <td><?= status_badge($l['status']) ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$licenses): ?><tr><td colspan="3" class="text-center text-secondary py-3">Nenhuma licença registrada.</td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <h2 class="h6 mb-3">Eventos e auditoria de licença</h2>
        <div class="timeline">
          <?php foreach ($history as $h): ?>
            <div class="timeline-item">
              <div class="small fw-semibold"><?= e(ucfirst(str_replace('_', ' ', $h['action']))) ?></div>
              <div class="small text-secondary"><?= e($h['details']) ?></div>
              <div class="text-secondary" style="font-size:.7rem"><?= e(datetimebr($h['created_at'])) ?> · <?= e($h['user_name'] ?: 'sistema') ?></div>
            </div>
          <?php endforeach; ?>
          <?php if (!$history): ?><div class="text-secondary small">Nenhum evento registrado.</div><?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
