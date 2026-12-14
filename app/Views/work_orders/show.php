<?php
/** @var array $os */
/** @var array $items */
/** @var array $photos */
/** @var array $parts */
/** @var array $services */
/** @var array $statuses */
/** @var ?array $account */
/** @var array $checklistItems */
/** @var array $checklistEntry */
/** @var array $checklistExit */
$locked = in_array($os['status'], ['concluida', 'aguardando_retirada', 'entregue', 'cancelada'], true);
$whats = preg_replace('/\D/', '', (string)$os['client_whatsapp']);
?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
  <div>
    <nav aria-label="breadcrumb"><ol class="breadcrumb small mb-1"><li class="breadcrumb-item"><a href="<?= e(url('admin/os')) ?>">Ordens de Serviço</a></li><li class="breadcrumb-item active"><?= e($os['number']) ?></li></ol></nav>
    <h1 class="h4 mb-1">OS <?= e($os['number']) ?> <?= status_badge($os['status']) ?></h1>
    <p class="text-secondary small mb-0">Aberta em <?= e(datetimebr($os['entry_at'])) ?> por <?= e($os['creator_name'] ?: 'sistema') ?></p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <?php if ($whats): ?><a class="btn btn-outline-success" target="_blank" rel="noopener" href="https://wa.me/55<?= e($whats) ?>?text=<?= e('Olá! Sobre a OS ' . $os['number'] . '...') ?>"><i class="bi bi-whatsapp me-1"></i>WhatsApp</a><?php endif; ?>
    <a class="btn btn-outline-secondary" href="<?= e(url('admin/os/' . $os['id'] . '/imprimir')) ?>" target="_blank"><i class="bi bi-printer me-1"></i>Imprimir</a>
    <?php if ($os['status'] !== 'cancelada'): ?><a class="btn btn-outline-primary" href="<?= e(url('admin/os/' . $os['id'] . '/editar')) ?>"><i class="bi bi-pencil me-1"></i>Editar</a><?php endif; ?>
    <form class="d-inline" method="post" action="<?= e(url('admin/os/' . $os['id'] . '/excluir')) ?>" onsubmit="return confirm('Excluir a OS <?= e($os['number']) ?>? O estoque será estornado e os lançamentos vinculados serão removidos. Esta ação não pode ser desfeita.');">
      <?= csrf_field() ?>
      <button class="btn btn-outline-danger" title="Excluir OS"><i class="bi bi-trash me-1"></i>Excluir</button>
    </form>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-sm-6">
            <div class="small text-secondary mb-1">Cliente</div>
            <a class="fw-semibold" href="<?= e(url('admin/clientes/' . $os['client_id'])) ?>"><?= e($os['client_name']) ?></a>
            <div class="small text-secondary"><?= e($os['client_code']) ?> · <?= e($os['client_phone'] ?: 'sem telefone') ?></div>
          </div>
          <div class="col-sm-6">
            <div class="small text-secondary mb-1">Veículo</div>
            <a class="fw-semibold" href="<?= e(url('admin/veiculos/' . $os['vehicle_id'])) ?>"><?= e($os['brand'] . ' ' . $os['model']) ?></a>
            <div class="small text-secondary"><?= e($os['plate'] ?: 'sem placa') ?> · <?= $os['category'] === 'motocicleta' ? 'Motocicleta' : 'Automóvel' ?> · <?= e($os['color'] ?: '') ?></div>
          </div>
          <div class="col-sm-4"><div class="small text-secondary">Mecânico</div><div><?= e($os['mechanic_name'] ?: 'Não atribuído') ?></div></div>
          <div class="col-sm-4"><div class="small text-secondary">KM de entrada</div><div><?= $os['mileage_in'] !== null ? number_format((int)$os['mileage_in'], 0, ',', '.') . ' km' : '—' ?></div></div>
          <div class="col-sm-4"><div class="small text-secondary">Previsão de entrega</div><div><?= e(datebr($os['expected_delivery'])) ?></div></div>
          <?php if ($os['complaint']): ?><div class="col-12"><div class="small text-secondary">Reclamação</div><div><?= nl2br(e($os['complaint'])) ?></div></div><?php endif; ?>
          <?php if ($os['diagnosis']): ?><div class="col-12"><div class="small text-secondary">Diagnóstico</div><div><?= nl2br(e($os['diagnosis'])) ?></div></div><?php endif; ?>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
      <div class="card-header bg-body d-flex justify-content-between align-items-center py-3">
        <h2 class="h6 mb-0"><i class="bi bi-list-check me-1"></i>Serviços e peças</h2>
        <span class="badge text-bg-primary"><?= count($items) ?> item(ns)</span>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Tipo</th><th>Descrição</th><th>Qtd.</th><th>Unitário</th><th class="text-end">Total</th><th></th></tr></thead>
            <tbody>
            <?php if (!$items): ?><tr><td colspan="6" class="text-center text-secondary py-3">Nenhum item adicionado. Use os formulários abaixo.</td></tr><?php endif; ?>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><span class="badge text-bg-<?= $it['type'] === 'peca' ? 'info' : ($it['type'] === 'servico' ? 'primary' : 'secondary') ?>"><?= $it['type'] === 'peca' ? 'Peça' : ($it['type'] === 'servico' ? 'Serviço' : 'Avulso') ?></span></td>
                <td>
                  <div class="fw-semibold"><?= e($it['description']) ?></div>
                  <?php if ($it['type'] === 'peca' && $it['ref_id']): ?><div class="small text-secondary">Peça #<?= (int)$it['ref_id'] ?></div><?php endif; ?>
                </td>
                <td><?= number_format((float)$it['qty'], 2, ',', '.') ?></td>
                <td><?= money($it['unit_price']) ?></td>
                <td class="text-end fw-semibold"><?= money($it['total']) ?></td>
                <td class="text-end">
                  <?php if (!$locked): ?>
                    <form method="post" action="<?= e(url('admin/os/' . $os['id'] . '/itens/' . $it['id'] . '/excluir')) ?>" onsubmit="return confirm('Remover este item?');"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <?php if (!$locked): ?>
          <hr>
          <ul class="nav nav-pills small mb-3" role="tablist">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#addService" type="button">Serviço</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#addPart" type="button">Peça do estoque</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#addOther" type="button">Item avulso</button></li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane fade show active" id="addService">
              <form class="row g-2 align-items-end" method="post" action="<?= e(url('admin/os/' . $os['id'] . '/itens')) ?>">
                <?= csrf_field() ?><input type="hidden" name="type" value="servico">
                <div class="col-md-7"><label class="form-label">Serviço</label>
                  <select class="form-select" name="ref_id" required><option value="">— Selecione —</option>
                    <?php foreach ($services as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?> — <?= e(money($s['price'])) ?></option><?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-2"><label class="form-label">Qtd.</label><input class="form-control" type="number" step="0.01" name="qty" value="1" required></div>
                <div class="col-md-3"><button class="btn btn-outline-primary w-100"><i class="bi bi-plus-lg me-1"></i>Adicionar serviço</button></div>
              </form>
            </div>
            <div class="tab-pane fade" id="addPart">
              <form class="row g-2 align-items-end" method="post" action="<?= e(url('admin/os/' . $os['id'] . '/itens')) ?>">
                <?= csrf_field() ?><input type="hidden" name="type" value="peca">
                <div class="col-md-7"><label class="form-label">Peça</label>
                  <select class="form-select" name="ref_id" required><option value="">— Selecione —</option>
                    <?php foreach ($parts as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?> — <?= e(money($p['price'])) ?> (estoque: <?= number_format((float)$p['stock_qty'], 0, ',', '.') ?>)</option><?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-2"><label class="form-label">Qtd.</label><input class="form-control" type="number" step="0.01" name="qty" value="1" required></div>
                <div class="col-md-3"><button class="btn btn-outline-primary w-100"><i class="bi bi-plus-lg me-1"></i>Adicionar peça</button></div>
                <div class="col-12 form-text">A baixa de estoque ocorre automaticamente quando a OS for concluída.</div>
              </form>
            </div>
            <div class="tab-pane fade" id="addOther">
              <form class="row g-2 align-items-end" method="post" action="<?= e(url('admin/os/' . $os['id'] . '/itens')) ?>">
                <?= csrf_field() ?><input type="hidden" name="type" value="avulso">
                <div class="col-md-6"><label class="form-label">Descrição</label><input class="form-control" name="description" required placeholder="Ex.: lubrificação, lava-jato"></div>
                <div class="col-md-2"><label class="form-label">Qtd.</label><input class="form-control" type="number" step="0.01" name="qty" value="1" required></div>
                <div class="col-md-2"><label class="form-label">Valor unit. (R$)</label><input class="form-control" type="text" inputmode="decimal" data-money name="unit_price" value="0,00"></div>
                <div class="col-md-2"><button class="btn btn-outline-primary w-100"><i class="bi bi-plus-lg me-1"></i>Adicionar</button></div>
              </form>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3"><i class="bi bi-camera me-1"></i>Fotos da OS</h2>
        <?php if (!$locked): ?>
          <form class="row g-2 align-items-end mb-3" method="post" enctype="multipart/form-data" action="<?= e(url('admin/os/' . $os['id'] . '/fotos')) ?>">
            <?= csrf_field() ?>
            <div class="col-md-4"><label class="form-label">Imagem</label><input class="form-control" type="file" name="photo" accept="image/*" required></div>
            <div class="col-md-3"><label class="form-label">Fase</label><select class="form-select" name="phase"><option value="entrada">Entrada</option><option value="saida">Saída</option></select></div>
            <div class="col-md-3"><button class="btn btn-outline-primary w-100"><i class="bi bi-upload me-1"></i>Enviar</button></div>
          </form>
        <?php endif; ?>
        <?php if (!$photos): ?><div class="small text-secondary">Nenhuma foto enviada.</div><?php endif; ?>
        <div class="d-flex flex-wrap gap-3">
          <?php foreach ($photos as $p): ?>
            <div class="text-center">
              <a href="<?= e(medias($p['file_path'])) ?>" target="_blank"><img src="<?= e(medias($p['file_path'])) ?>" alt="Foto" style="width:120px;height:90px;object-fit:cover" class="rounded border"></a>
              <div class="small text-secondary mt-1"><?= e($p['phase'] === 'entrada' ? 'Entrada' : 'Saída') ?></div>
              <?php if (!$locked): ?>
                <form method="post" action="<?= e(url('admin/os/' . $os['id'] . '/fotos/' . $p['id'] . '/excluir')) ?>" onsubmit="return confirm('Remover foto?');"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger mt-1"><i class="bi bi-trash"></i></button></form>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3"><i class="bi bi-clipboard-data me-1"></i>Checklist de entrada e saída</h2>
        <form method="post" action="<?= e(url('admin/os/' . $os['id'] . '/checklist')) ?>">
          <?= csrf_field() ?>
          <div class="table-responsive">
            <table class="table table-sm align-middle mb-3">
              <thead><tr><th>Item</th><th>Entrada</th><th>Saída</th></tr></thead>
              <tbody>
              <?php foreach ($checklistItems as $key => $label): ?>
                <tr>
                  <td class="small"><?= e($label) ?></td>
                  <td><select class="form-select form-select-sm" name="entry_<?= e($key) ?>">
                    <?php foreach (['ok' => 'OK', 'avariado' => 'Avaria', 'na' => 'N/A'] as $v => $lbl): ?><option value="<?= e($v) ?>" <?= selected($checklistEntry[$key] ?? 'na', $v) ?>><?= e($lbl) ?></option><?php endforeach; ?>
                  </select></td>
                  <td><select class="form-select form-select-sm" name="exit_<?= e($key) ?>">
                    <?php foreach (['ok' => 'OK', 'avariado' => 'Avaria', 'na' => 'N/A'] as $v => $lbl): ?><option value="<?= e($v) ?>" <?= selected($checklistExit[$key] ?? 'na', $v) ?>><?= e($lbl) ?></option><?php endforeach; ?>
                  </select></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="row g-2 align-items-end">
            <div class="col-md-4"><label class="form-label">Combustível na entrada</label>
              <select class="form-select" name="fuel_level">
                <?php foreach (['' => '—', 'reserva' => 'Reserva', '1/4' => '1/4', '1/2' => '1/2', '3/4' => '3/4', 'cheio' => 'Cheio'] as $v => $lbl): ?><option value="<?= e($v) ?>" <?= selected($os['fuel_level'] ?? '', $v) ?>><?= e($lbl) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3"><button class="btn btn-outline-primary w-100"><i class="bi bi-check2 me-1"></i>Salvar checklist</button></div>
          </div>
        </form>
      </div>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h6 mb-3"><i class="bi bi-pen me-1"></i>Assinaturas</h2>
        <form method="post" action="<?= e(url('admin/os/' . $os['id'] . '/assinaturas')) ?>" id="signatureForm">
          <?= csrf_field() ?>
          <input type="hidden" name="signature_customer" id="sigCustomerData">
          <input type="hidden" name="signature_tech" id="sigTechData">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="d-flex justify-content-between align-items-center mb-1"><label class="form-label mb-0">Cliente: <?= e($os['client_name']) ?></label><button type="button" class="btn btn-sm btn-link" data-clear="customer">Limpar</button></div>
              <?php if ($os['signature_customer']): ?><img src="<?= e($os['signature_customer']) ?>" class="img-fluid border rounded mb-2" style="max-height:70px" alt="Assinatura do cliente"><?php endif; ?>
              <canvas class="sig-pad" data-pad="customer" style="width:100%;height:100px;border:1px solid var(--bs-border-color);border-radius:.4rem;touch-action:none"></canvas>
            </div>
            <div class="col-md-6">
              <div class="d-flex justify-content-between align-items-center mb-1"><label class="form-label mb-0">Mecânico/técnico</label><button type="button" class="btn btn-sm btn-link" data-clear="tech">Limpar</button></div>
              <?php if ($os['signature_tech']): ?><img src="<?= e($os['signature_tech']) ?>" class="img-fluid border rounded mb-2" style="max-height:70px" alt="Assinatura técnica"><?php endif; ?>
              <canvas class="sig-pad" data-pad="tech" style="width:100%;height:100px;border:1px solid var(--bs-border-color);border-radius:.4rem;touch-action:none"></canvas>
            </div>
            <div class="col-12"><button class="btn btn-outline-primary"><i class="bi bi-save me-1"></i>Salvar assinaturas desenhadas</button></div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">Resumo financeiro</h2>
        <div class="d-flex justify-content-between py-1"><span class="text-secondary">Subtotal</span><span><?= money($os['subtotal']) ?></span></div>
        <div class="d-flex justify-content-between py-1"><span class="text-secondary">Desconto</span><span class="text-danger">- <?= money($os['discount']) ?></span></div>
        <div class="d-flex justify-content-between py-1"><span class="text-secondary">Acréscimo</span><span class="text-success">+ <?= money($os['surcharge']) ?></span></div>
        <hr>
        <div class="d-flex justify-content-between align-items-center"><span class="fw-semibold">Total</span><span class="fs-5 fw-bold text-primary"><?= money($os['total']) ?></span></div>
        <?php if ($account): ?>
          <div class="alert alert-<?= $account['status'] === 'pago' ? 'success' : 'light' ?> border small mt-3 mb-0 py-2">
            Conta <?= e(status_label($account['status'])) ?> · recebido <?= money($account['paid_amount']) ?> de <?= money($account['amount']) ?>
            <a href="<?= e(url('admin/financeiro/contas-receber')) ?>" class="d-block">Ver financeiro</a>
          </div>
        <?php endif; ?>
        <?php if (!$locked): ?>
          <hr>
          <form method="post" action="<?= e(url('admin/os/' . $os['id'] . '/ajustes')) ?>" class="row g-2">
            <?= csrf_field() ?>
            <div class="col-6"><label class="form-label small">Desconto (R$)</label><input class="form-control form-control-sm" type="text" inputmode="decimal" data-money name="discount" value="<?= e(number_format((float)$os['discount'], 2, ',', '.')) ?>"></div>
            <div class="col-6"><label class="form-label small">Acréscimo (R$)</label><input class="form-control form-control-sm" type="text" inputmode="decimal" data-money name="surcharge" value="<?= e(number_format((float)$os['surcharge'], 2, ',', '.')) ?>"></div>
            <div class="col-12"><button class="btn btn-sm btn-outline-primary w-100">Atualizar valores</button></div>
          </form>
        <?php endif; ?>
      </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">Status da OS</h2>
        <?php if ($os['status'] !== 'cancelada' && $os['status'] !== 'entregue'): ?>
          <form method="post" action="<?= e(url('admin/os/' . $os['id'] . '/status')) ?>" onsubmit="return confirm('Alterar o status da OS? A conclusão gera estoque, conta e comissões.');">
            <?= csrf_field() ?>
            <select class="form-select mb-2" name="status">
              <?php foreach ($statuses as $k => $label): ?><option value="<?= e($k) ?>" <?= selected($os['status'], $k) ?>><?= e($label) ?></option><?php endforeach; ?>
            </select>
            <button class="btn btn-primary w-100"><i class="bi bi-arrow-repeat me-1"></i>Atualizar status</button>
          </form>
        <?php else: ?>
          <div class="alert alert-secondary small mb-0">Esta OS está <?= e(status_label($os['status'])) ?> e não permite novas alterações de status.</div>
        <?php endif; ?>
        <?php if ((int)$os['stock_applied']): ?><div class="small text-success mt-2"><i class="bi bi-check-circle"></i> Estoque baixado</div><?php endif; ?>
        <?php if ((int)$os['finance_applied']): ?><div class="small text-success mt-2"><i class="bi bi-check-circle"></i> Conta a receber gerada</div><?php endif; ?>
      </div>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-body small">
        <h2 class="h6 mb-3">Contato do cliente</h2>
        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Telefone</span><span><?= e($os['client_phone'] ?: '—') ?></span></div>
        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">WhatsApp</span><span><?= e($os['client_whatsapp'] ?: '—') ?></span></div>
        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-secondary">Documento</span><span><?= e($os['client_document'] ?: '—') ?></span></div>
        <div class="d-flex justify-content-between py-1"><span class="text-secondary">Cidade</span><span><?= e(trim(($os['client_city'] ?: '') . '/' . ($os['client_state'] ?: ''), '/')) ?></span></div>
      </div>
    </div>
  </div>
</div>
<script>
(function () {
  function pad(canvas) {
    const ctx = canvas.getContext('2d');
    let drawing = false;
    function resize() {
      const ratio = window.devicePixelRatio || 1;
      const rect = canvas.getBoundingClientRect();
      canvas.width = rect.width * ratio;
      canvas.height = rect.height * ratio;
      ctx.scale(ratio, ratio);
      ctx.lineWidth = 2;
      ctx.lineCap = 'round';
      ctx.strokeStyle = '#212529';
    }
    resize();
    function pos(e) {
      const r = canvas.getBoundingClientRect();
      return { x: (e.clientX - r.left), y: (e.clientY - r.top) };
    }
    canvas.addEventListener('pointerdown', function (e) { drawing = true; const p = pos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); canvas.setPointerCapture(e.pointerId); });
    canvas.addEventListener('pointermove', function (e) { if (!drawing) return; const p = pos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); });
    canvas.addEventListener('pointerup', function () { drawing = false; });
    canvas.addEventListener('pointerleave', function () { drawing = false; });
    return { clear: function () { ctx.clearRect(0, 0, canvas.width, canvas.height); }, empty: function () {
      const d = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
      for (let i = 3; i < d.length; i += 4) if (d[i] !== 0) return false;
      return true;
    }, data: function () { return canvas.toDataURL('image/png'); } };
  }
  const pads = {};
  document.querySelectorAll('.sig-pad').forEach(function (c) { pads[c.dataset.pad] = pad(c); });
  document.querySelectorAll('[data-clear]').forEach(function (btn) {
    btn.addEventListener('click', function () { if (pads[btn.dataset.clear]) pads[btn.dataset.clear].clear(); });
  });
  const form = document.getElementById('signatureForm');
  if (form) form.addEventListener('submit', function (ev) {
    const c = document.getElementById('sigCustomerData');
    const t = document.getElementById('sigTechData');
    c.value = pads.customer && !pads.customer.empty() ? pads.customer.data() : '';
    t.value = pads.tech && !pads.tech.empty() ? pads.tech.data() : '';
    if (!c.value && !t.value && !confirm('Desenhe ao menos uma assinatura ou cancele.')) ev.preventDefault();
  });
})();
</script>
