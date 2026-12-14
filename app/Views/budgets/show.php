<?php
/** @var array $budget */
/** @var array $items */
/** @var array $parts */
/** @var array $services */
/** @var array $mechanics */
/** @var array $statuses */
$convertido = $budget['status'] === 'convertido';
$bloqueado = in_array($budget['status'], ['convertido', 'rejeitado'], true);
$whats = preg_replace('/\D/', '', (string)$budget['client_whatsapp']);
?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
  <div>
    <nav aria-label="breadcrumb"><ol class="breadcrumb small mb-1"><li class="breadcrumb-item"><a href="<?= e(url('admin/orcamentos')) ?>">Orçamentos</a></li><li class="breadcrumb-item active"><?= e($budget['number']) ?></li></ol></nav>
    <h1 class="h4 mb-1"><?= e($budget['number']) ?> <?= status_badge($budget['status']) ?></h1>
    <p class="text-secondary small mb-0">Criado em <?= e(datetimebr($budget['created_at'])) ?> · válido até <?= e(datebr($budget['valid_until'])) ?></p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <?php if ($whats): ?><a class="btn btn-outline-success" target="_blank" rel="noopener" href="https://wa.me/55<?= e($whats) ?>?text=<?= e('Segue o orçamento ' . $budget['number'] . ': ' . money($budget['total'])) ?>"><i class="bi bi-whatsapp me-1"></i>Enviar</a><?php endif; ?>
    <a class="btn btn-outline-secondary" href="<?= e(url('admin/orcamentos/' . $budget['id'] . '/imprimir')) ?>" target="_blank"><i class="bi bi-printer me-1"></i>Imprimir</a>
    <?php if (!$convertido): ?><a class="btn btn-outline-primary" href="<?= e(url('admin/orcamentos/' . $budget['id'] . '/editar')) ?>"><i class="bi bi-pencil me-1"></i>Editar</a><?php endif; ?>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body row g-3">
        <div class="col-sm-6"><div class="small text-secondary mb-1">Cliente</div><a class="fw-semibold" href="<?= e(url('admin/clientes/' . $budget['client_id'])) ?>"><?= e($budget['client_name']) ?></a><div class="small text-secondary"><?= e($budget['client_code']) ?> · <?= e($budget['client_phone'] ?: 'sem telefone') ?></div></div>
        <div class="col-sm-6"><div class="small text-secondary mb-1">Veículo</div><a class="fw-semibold" href="<?= e(url('admin/veiculos/' . $budget['vehicle_id'])) ?>"><?= e($budget['brand'] . ' ' . $budget['model']) ?></a><div class="small text-secondary"><?= e($budget['plate'] ?: 'sem placa') ?></div></div>
        <?php if ($budget['notes']): ?><div class="col-12"><div class="small text-secondary">Observações</div><div><?= nl2br(e($budget['notes'])) ?></div></div><?php endif; ?>
      </div>
    </div>
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-header bg-body d-flex justify-content-between align-items-center py-3"><h2 class="h6 mb-0">Itens do orçamento</h2><span class="badge text-bg-primary"><?= count($items) ?></span></div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Tipo</th><th>Descrição</th><th>Qtd.</th><th>Unitário</th><th class="text-end">Total</th><th></th></tr></thead>
            <tbody>
            <?php if (!$items): ?><tr><td colspan="6" class="text-center text-secondary py-3">Nenhum item adicionado.</td></tr><?php endif; ?>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><span class="badge text-bg-<?= $it['type'] === 'peca' ? 'info' : ($it['type'] === 'servico' ? 'primary' : 'secondary') ?>"><?= $it['type'] === 'peca' ? 'Peça' : ($it['type'] === 'servico' ? 'Serviço' : 'Avulso') ?></span></td>
                <td><?= e($it['description']) ?></td>
                <td><?= number_format((float)$it['qty'], 2, ',', '.') ?></td>
                <td><?= money($it['unit_price']) ?></td>
                <td class="text-end fw-semibold"><?= money($it['total']) ?></td>
                <td class="text-end"><?php if (!$bloqueado): ?><form method="post" action="<?= e(url('admin/orcamentos/' . $budget['id'] . '/itens/' . $it['id'] . '/excluir')) ?>" onsubmit="return confirm('Remover item?');"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form><?php endif; ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php if (!$bloqueado): ?>
          <hr>
          <ul class="nav nav-pills small mb-3">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#bService" type="button">Serviço</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#bPart" type="button">Peça</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#bOther" type="button">Avulso</button></li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane fade show active" id="bService">
              <form class="row g-2 align-items-end" method="post" action="<?= e(url('admin/orcamentos/' . $budget['id'] . '/itens')) ?>">
                <?= csrf_field() ?><input type="hidden" name="type" value="servico">
                <div class="col-md-7"><label class="form-label">Serviço</label><select class="form-select" name="ref_id" required><option value="">— Selecione —</option><?php foreach ($services as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?> — <?= e(money($s['price'])) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-2"><label class="form-label">Qtd.</label><input class="form-control" type="number" step="0.01" name="qty" value="1" required></div>
                <div class="col-md-3"><button class="btn btn-outline-primary w-100"><i class="bi bi-plus-lg me-1"></i>Adicionar</button></div>
              </form>
            </div>
            <div class="tab-pane fade" id="bPart">
              <form class="row g-2 align-items-end" method="post" action="<?= e(url('admin/orcamentos/' . $budget['id'] . '/itens')) ?>">
                <?= csrf_field() ?><input type="hidden" name="type" value="peca">
                <div class="col-md-7"><label class="form-label">Peça</label><select class="form-select" name="ref_id" required><option value="">— Selecione —</option><?php foreach ($parts as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['name']) ?> — <?= e(money($p['price'])) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-2"><label class="form-label">Qtd.</label><input class="form-control" type="number" step="0.01" name="qty" value="1" required></div>
                <div class="col-md-3"><button class="btn btn-outline-primary w-100"><i class="bi bi-plus-lg me-1"></i>Adicionar</button></div>
              </form>
            </div>
            <div class="tab-pane fade" id="bOther">
              <form class="row g-2 align-items-end" method="post" action="<?= e(url('admin/orcamentos/' . $budget['id'] . '/itens')) ?>">
                <?= csrf_field() ?><input type="hidden" name="type" value="avulso">
                <div class="col-md-5"><label class="form-label">Descrição</label><input class="form-control" name="description" required></div>
                <div class="col-md-2"><label class="form-label">Qtd.</label><input class="form-control" type="number" step="0.01" name="qty" value="1" required></div>
                <div class="col-md-2"><label class="form-label">Valor (R$)</label><input class="form-control" type="text" inputmode="decimal" data-money name="unit_price" value="0,00"></div>
                <div class="col-md-3"><button class="btn btn-outline-primary w-100"><i class="bi bi-plus-lg me-1"></i>Adicionar</button></div>
              </form>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">Resumo</h2>
        <div class="d-flex justify-content-between py-1"><span class="text-secondary">Subtotal</span><span><?= money($budget['subtotal']) ?></span></div>
        <div class="d-flex justify-content-between py-1"><span class="text-secondary">Desconto</span><span class="text-danger">- <?= money($budget['discount']) ?></span></div>
        <div class="d-flex justify-content-between py-1"><span class="text-secondary">Acréscimo</span><span class="text-success">+ <?= money($budget['surcharge']) ?></span></div>
        <hr>
        <div class="d-flex justify-content-between align-items-center mb-2"><span class="fw-semibold">Total</span><span class="fs-5 fw-bold text-primary"><?= money($budget['total']) ?></span></div>
        <?php if (!$bloqueado): ?>
          <form method="post" action="<?= e(url('admin/orcamentos/' . $budget['id'] . '/ajustes')) ?>" class="row g-2">
            <?= csrf_field() ?>
            <div class="col-6"><input class="form-control form-control-sm" type="text" inputmode="decimal" data-money name="discount" value="<?= e(number_format((float)$budget['discount'], 2, ',', '.')) ?>" placeholder="Desconto"></div>
            <div class="col-6"><input class="form-control form-control-sm" type="text" inputmode="decimal" data-money name="surcharge" value="<?= e(number_format((float)$budget['surcharge'], 2, ',', '.')) ?>" placeholder="Acréscimo"></div>
            <div class="col-12"><button class="btn btn-sm btn-outline-primary w-100">Atualizar valores</button></div>
          </form>
        <?php endif; ?>
      </div>
    </div>
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">Status</h2>
        <?php if (!$convertido): ?>
          <form method="post" action="<?= e(url('admin/orcamentos/' . $budget['id'] . '/status')) ?>" class="d-flex gap-2 mb-3">
            <?= csrf_field() ?>
            <select class="form-select form-select-sm" name="status">
              <?php foreach ($statuses as $k => $label): if ($k === 'convertido') continue; ?><option value="<?= e($k) ?>" <?= selected($budget['status'], $k) ?>><?= e($label) ?></option><?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-outline-primary">Salvar</button>
          </form>
        <?php endif; ?>
        <?php if ($budget['status'] === 'aprovado'): ?>
          <form method="post" action="<?= e(url('admin/orcamentos/' . $budget['id'] . '/converter')) ?>" class="border-top pt-3" onsubmit="return confirm('Converter este orçamento em OS?');">
            <?= csrf_field() ?>
            <label class="form-label small">Mecânico (opcional)</label>
            <select class="form-select form-select-sm mb-2" name="mechanic_id"><option value="">— Não atribuído —</option><?php foreach ($mechanics as $mid => $label): ?><option value="<?= (int)$mid ?>"><?= e($label) ?></option><?php endforeach; ?></select>
            <button class="btn btn-primary w-100"><i class="bi bi-arrow-right-circle me-1"></i>Converter em OS</button>
          </form>
        <?php elseif ($convertido): ?>
          <div class="alert alert-success small mb-0">Este orçamento foi convertido em ordem de serviço.</div>
        <?php else: ?>
          <div class="small text-secondary">Aprove o orçamento para liberar a conversão em OS.</div>
        <?php endif; ?>
      </div>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
      <?php if ($convertido): ?><div class="small text-secondary mb-2">A OS gerada a partir deste orçamento será mantida.</div><?php endif; ?>
      <form method="post" action="<?= e(url('admin/orcamentos/' . $budget['id'] . '/excluir')) ?>" onsubmit="return confirm('Excluir este orçamento? Esta ação não pode ser desfeita.');"><?= csrf_field() ?><button class="btn btn-outline-danger w-100"><i class="bi bi-trash me-1"></i>Excluir orçamento</button></form>
    </div></div>
  </div>
</div>
