<?php
/** @var array $stats */
/** @var array $monthly */
/** @var array $osStatus */
/** @var array $topServices */
/** @var array $topMechanics */
/** @var array $recent */
/** @var array $license */

$cards = [
    ['label' => 'Clientes', 'value' => number_format($stats['clients'], 0, ',', '.'), 'icon' => 'people', 'color' => 'primary', 'route' => 'admin/clientes'],
    ['label' => 'Automóveis', 'value' => number_format($stats['vehicles'], 0, ',', '.'), 'icon' => 'car-front', 'color' => 'info', 'route' => 'admin/veiculos?category=automovel'],
    ['label' => 'Motocicletas', 'value' => number_format($stats['motorcycles'], 0, ',', '.'), 'icon' => 'bicycle', 'color' => 'purple', 'route' => 'admin/veiculos?category=motocicleta'],
    ['label' => 'OS em aberto', 'value' => number_format($stats['os_open'], 0, ',', '.'), 'icon' => 'clipboard-check', 'color' => 'warning', 'route' => 'admin/os'],
    ['label' => 'Agendamentos hoje', 'value' => number_format($stats['appointments_today'], 0, ',', '.'), 'icon' => 'calendar-check', 'color' => 'success', 'route' => 'admin/agendamentos'],
    ['label' => 'Estoque baixo', 'value' => number_format($stats['low_stock'], 0, ',', '.'), 'icon' => 'box-seam', 'color' => 'danger', 'route' => 'admin/estoque?low=1'],
];
$finance = [
    ['label' => 'Faturamento hoje', 'value' => money($stats['revenue_today']), 'icon' => 'cash-coin', 'color' => 'success'],
    ['label' => 'Faturamento do mês', 'value' => money($stats['revenue_month']), 'icon' => 'graph-up-arrow', 'color' => 'primary'],
    ['label' => 'Despesas do mês', 'value' => money($stats['expenses_month']), 'icon' => 'graph-down-arrow', 'color' => 'danger'],
    ['label' => 'Lucro estimado', 'value' => money($stats['profit_month']), 'icon' => 'piggy-bank', 'color' => $stats['profit_month'] >= 0 ? 'success' : 'danger'],
    ['label' => 'A receber (aberto)', 'value' => money($stats['receivable_open']), 'icon' => 'arrow-down-circle', 'color' => 'info'],
    ['label' => 'Contas vencidas', 'value' => money($stats['overdue']), 'icon' => 'exclamation-triangle', 'color' => 'warning'],
];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h1 class="h4 mb-1">Olá, <?= e(explode(' ', \App\Core\Auth::user()['name'])[0]) ?> 👋</h1>
    <p class="text-secondary small mb-0">Visão geral da oficina em <?= date('d/m/Y H:i') ?>.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= e(url('admin/os/nova')) ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nova OS</a>
    <a href="<?= e(url('admin/agendamentos')) ?>" class="btn btn-outline-primary"><i class="bi bi-calendar-check me-1"></i>Agenda</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <?php foreach ($cards as $c): ?>
    <div class="col-6 col-md-4 col-xxl-2">
      <a class="text-reset" href="<?= e(url($c['route'])) ?>">
        <div class="stat-card">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="stat-value"><?= e($c['value']) ?></div>
              <div class="stat-label mt-1"><?= e($c['label']) ?></div>
            </div>
            <div class="stat-icon bg-soft-<?= e($c['color']) ?>"><i class="bi bi-<?= e($c['icon']) ?>"></i></div>
          </div>
        </div>
      </a>
    </div>
  <?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
  <?php foreach ($finance as $c): ?>
    <div class="col-6 col-md-4 col-xxl-2">
      <div class="stat-card">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="stat-value" style="font-size:1.15rem"><?= e($c['value']) ?></div>
            <div class="stat-label mt-1"><?= e($c['label']) ?></div>
          </div>
          <div class="stat-icon bg-soft-<?= e($c['color']) ?>"><i class="bi bi-<?= e($c['icon']) ?>"></i></div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="row g-3">
  <div class="col-xl-8">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="h6 mb-0">Faturamento x Despesas (12 meses)</h2>
          <span class="small text-secondary">Valores recebidos/pagos</span>
        </div>
        <div style="height:320px"><canvas id="chartFinance"></canvas></div>
      </div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <h2 class="h6 mb-3">Ordens de serviço por status</h2>
        <?php if (array_sum($osStatus) > 0): ?>
          <div style="height:250px"><canvas id="chartStatus"></canvas></div>
        <?php else: ?>
          <div class="text-secondary small py-5 text-center">Nenhuma OS registrada até o momento.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-xl-8">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h2 class="h6 mb-0">Últimas ordens de serviço</h2>
          <a href="<?= e(url('admin/os')) ?>" class="small">Ver todas</a>
        </div>
        <div class="table-responsive">
          <table class="table table-sm table-hover align-middle mb-0">
            <thead><tr><th>Nº</th><th>Cliente</th><th>Veículo</th><th>Status</th><th class="text-end">Total</th></tr></thead>
            <tbody>
            <?php if (!$recent): ?><tr><td colspan="5" class="text-center text-secondary py-3">Nenhuma OS registrada.</td></tr><?php endif; ?>
            <?php foreach ($recent as $os): ?>
              <tr>
                <td><a href="<?= e(url('admin/os/' . $os['id'])) ?>" class="fw-semibold"><?= e($os['number']) ?></a></td>
                <td><?= e($os['client_name']) ?></td>
                <td><?= e($os['brand'] . ' ' . $os['model']) ?><span class="text-secondary small"> <?= e($os['plate']) ?></span></td>
                <td><?= status_badge($os['status']) ?></td>
                <td class="text-end fw-semibold"><?= money($os['total']) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">Serviços mais realizados</h2>
        <?php if (!$topServices): ?><div class="text-secondary small text-center py-3">Sem serviços registrados.</div><?php endif; ?>
        <?php foreach ($topServices as $s): ?>
          <div class="d-flex justify-content-between small py-1 border-bottom">
            <span class="text-truncate me-2"><?= e($s['description']) ?></span>
            <span class="text-secondary text-nowrap"><?= (int)$s['total'] ?>x</span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">Mecânicos mais produtivos</h2>
        <?php if (!$topMechanics): ?><div class="text-secondary small text-center py-3">Sem OS concluídas.</div><?php endif; ?>
        <?php foreach ($topMechanics as $m): ?>
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <div class="d-flex align-items-center gap-2">
              <span class="avatar" style="width:30px;height:30px;font-size:.65rem"><?= e(initials($m['name'])) ?></span>
              <span class="small"><?= e($m['name']) ?></span>
            </div>
            <span class="small text-secondary"><?= (int)$m['total'] ?> OS</span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="card border-0 shadow-sm">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <div class="small text-secondary">Licença atual</div>
          <div class="fw-semibold"><?= e(\App\Core\License::typeLabel($license['type'])) ?></div>
          <div class="small text-secondary"><?= $license['expires_at'] ? 'Vence em ' . e(datebr($license['expires_at'])) : 'Sem vencimento' ?></div>
        </div>
        <a href="<?= e(url('admin/licenca')) ?>" class="btn btn-sm btn-outline-primary">Gerenciar</a>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const monthly = <?= json_encode($monthly, JSON_UNESCAPED_UNICODE) ?>;
  const financeEl = document.getElementById('chartFinance');
  if (financeEl && window.Chart) {
    new Chart(financeEl, {
      type: 'line',
      data: {
        labels: monthly.labels,
        datasets: [
          { label: 'Receitas', data: monthly.revenue, borderColor: '#0d6efd', backgroundColor: 'rgba(13,110,253,.12)', fill: true, tension: .35, borderWidth: 2 },
          { label: 'Despesas', data: monthly.expenses, borderColor: '#dc3545', backgroundColor: 'rgba(220,53,69,.10)', fill: true, tension: .35, borderWidth: 2 }
        ]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true, ticks: { callback: v => 'R$ ' + Number(v).toLocaleString('pt-BR') } } }
      }
    });
  }
  const st = <?= json_encode($osStatus, JSON_UNESCAPED_UNICODE) ?>;
  const statusEl = document.getElementById('chartStatus');
  if (statusEl && window.Chart) {
    new Chart(statusEl, {
      type: 'doughnut',
      data: { labels: Object.keys(st), datasets: [{ data: Object.values(st), backgroundColor: ['#0d6efd','#0aa6a0','#f59e0b','#dc3545','#6f42c1','#198754','#0dcaf0','#fd7e14','#adb5bd','#20c997','#e83e8c'], borderWidth: 0 }] },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } }, cutout: '62%' }
    });
  }
});
</script>
