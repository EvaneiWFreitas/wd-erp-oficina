<?php
/** @var array $os */
/** @var array $items */
/** @var ?array $account */
$shopName = setting('shop_name', 'W&D Oficina Mecânica');
$address = trim(setting('shop_address', '') . ' ' . setting('shop_number', ''));
$city = trim(setting('shop_city', '') . '/' . setting('shop_state', ''));
$phone = setting('shop_phone', '');
$email = setting('shop_email', '');
$logo = setting('logo_path');
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>OS <?= e($os['number']) ?></title>
<style>
  * { box-sizing: border-box; }
  body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #222; margin: 0; padding: 24px; }
  .head { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #222; padding-bottom: 12px; margin-bottom: 16px; }
  .head h1 { font-size: 20px; margin: 0 0 4px; }
  .head img { max-height: 70px; }
  .muted { color: #666; }
  .grid { display: flex; gap: 18px; margin-bottom: 16px; }
  .box { flex: 1; border: 1px solid #bbb; border-radius: 4px; padding: 10px 12px; }
  .box h2 { font-size: 12px; text-transform: uppercase; letter-spacing: .05em; margin: 0 0 8px; padding-bottom: 6px; border-bottom: 1px solid #ddd; }
  .kv { display: flex; justify-content: space-between; gap: 10px; padding: 2px 0; }
  .kv span:first-child { color: #666; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
  th, td { border: 1px solid #bbb; padding: 7px 8px; text-align: left; }
  th { background: #f0f0f0; font-size: 11px; text-transform: uppercase; }
  .right { text-align: right; }
  .totals { width: 260px; margin-left: auto; }
  .totals td { border: none; padding: 4px 0; }
  .grand { font-size: 16px; font-weight: bold; border-top: 2px solid #222 !important; }
  .signatures { display: flex; gap: 24px; margin-top: 40px; }
  .signatures div { flex: 1; border-top: 1px solid #222; padding-top: 6px; text-align: center; }
  .signatures img { max-height: 60px; display: block; margin: 0 auto 4px; }
  .footer { margin-top: 32px; border-top: 1px solid #bbb; padding-top: 8px; text-align: center; color: #777; font-size: 10px; }
  @media print { body { padding: 0; } .no-print { display: none !important; } @page { margin: 14mm; } }
</style>
</head>
<body>
<div class="no-print" style="margin-bottom:14px">
  <button onclick="window.print()" style="padding:8px 16px;cursor:pointer"><i class="bi bi-printer"></i> Imprimir / salvar PDF</button>
  <a href="<?= e(url('admin/os/' . $os['id'])) ?>" style="margin-left:8px">Voltar à OS</a>
</div>
<div class="head">
  <div>
    <h1><?= e($shopName) ?></h1>
    <div class="muted"><?= e($address) ?><?= $city ? ' — ' . e($city) : '' ?></div>
    <div class="muted">Tel: <?= e($phone) ?> · <?= e($email) ?></div>
  </div>
  <div style="text-align:right">
    <?php if ($logo): ?><img src="<?= e(medias($logo)) ?>" alt="Logo"><br><?php endif; ?>
    <strong style="font-size:16px">ORDEM DE SERVIÇO</strong>
    <div class="muted"><?= e($os['number']) ?></div>
    <div class="muted">Abertura: <?= e(datetimebr($os['entry_at'])) ?></div>
    <div class="muted">Status: <?= e(status_label($os['status'])) ?></div>
  </div>
</div>

<div class="grid">
  <div class="box">
    <h2>Cliente</h2>
    <div><strong><?= e($os['client_name']) ?></strong></div>
    <div class="kv"><span>Código</span><span><?= e($os['client_code']) ?></span></div>
    <div class="kv"><span>Documento</span><span><?= e($os['client_document'] ?: '—') ?></span></div>
    <div class="kv"><span>Telefone</span><span><?= e($os['client_phone'] ?: '—') ?></span></div>
    <div class="kv"><span>Endereço</span><span><?= e(trim(($os['client_address'] ?: '') . ' ' . ($os['client_city'] ?: '') . '/' . ($os['client_state'] ?: ''))) ?></span></div>
  </div>
  <div class="box">
    <h2>Veículo</h2>
    <div><strong><?= e($os['brand'] . ' ' . $os['model']) ?></strong></div>
    <div class="kv"><span>Placa</span><span><?= e($os['plate'] ?: '—') ?></span></div>
    <div class="kv"><span>Categoria</span><span><?= $os['category'] === 'motocicleta' ? 'Motocicleta' : 'Automóvel' ?></span></div>
    <div class="kv"><span>Ano / cor</span><span><?= e(($os['year_model'] ?: '—') . ' / ' . ($os['color'] ?: '—')) ?></span></div>
    <div class="kv"><span>KM entrada</span><span><?= $os['mileage_in'] !== null ? number_format((int)$os['mileage_in'], 0, ',', '.') : '—' ?></span></div>
  </div>
  <div class="box">
    <h2>Execução</h2>
    <div class="kv"><span>Mecânico</span><span><?= e($os['mechanic_name'] ?: '—') ?></span></div>
    <div class="kv"><span>Previsão</span><span><?= e(datebr($os['expected_delivery'])) ?></span></div>
    <div class="kv"><span>Combustível</span><span><?= e($os['fuel_level'] ?: '—') ?></span></div>
    <div class="kv"><span>Conclusão</span><span><?= e(datetimebr($os['finished_at'])) ?></span></div>
    <div class="kv"><span>Entrega</span><span><?= e(datetimebr($os['delivered_at'])) ?></span></div>
  </div>
</div>

<?php if ($os['complaint'] || $os['diagnosis']): ?>
<div class="box" style="margin-bottom:14px">
  <?php if ($os['complaint']): ?><div style="margin-bottom:8px"><strong>Reclamação:</strong> <?= nl2br(e($os['complaint'])) ?></div><?php endif; ?>
  <?php if ($os['diagnosis']): ?><div><strong>Diagnóstico:</strong> <?= nl2br(e($os['diagnosis'])) ?></div><?php endif; ?>
</div>
<?php endif; ?>

<table>
  <thead><tr><th>Tipo</th><th>Descrição</th><th class="right">Qtd.</th><th class="right">Unitário</th><th class="right">Total</th></tr></thead>
  <tbody>
  <?php if (!$items): ?><tr><td colspan="5" class="muted" style="text-align:center">Nenhum item lançado.</td></tr><?php endif; ?>
  <?php foreach ($items as $it): ?>
    <tr>
      <td><?= $it['type'] === 'peca' ? 'Peça' : ($it['type'] === 'servico' ? 'Serviço' : 'Avulso') ?></td>
      <td><?= e($it['description']) ?></td>
      <td class="right"><?= number_format((float)$it['qty'], 2, ',', '.') ?></td>
      <td class="right"><?= e(money($it['unit_price'])) ?></td>
      <td class="right"><?= e(money($it['total'])) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<table class="totals">
  <tr><td>Subtotal</td><td class="right"><?= e(money($os['subtotal'])) ?></td></tr>
  <tr><td>Desconto</td><td class="right"><?= e(money($os['discount'])) ?></td></tr>
  <tr><td>Acréscimo</td><td class="right"><?= e(money($os['surcharge'])) ?></td></tr>
  <tr><td class="grand">Total</td><td class="right grand"><?= e(money($os['total'])) ?></td></tr>
  <?php if ($account): ?><tr><td>Situação financeira</td><td class="right"><?= e(status_label($account['status'])) ?> (<?= e(money($account['paid_amount'])) ?> recebido)</td></tr><?php endif; ?>
</table>

<div class="signatures">
  <div>
    <?php if ($os['signature_customer']): ?><img src="<?= e($os['signature_customer']) ?>" alt="Assinatura do cliente"><?php endif; ?>
    <strong><?= e($os['client_name']) ?></strong><br><span class="muted">Assinatura do cliente</span>
  </div>
  <div>
    <?php if ($os['signature_tech']): ?><img src="<?= e($os['signature_tech']) ?>" alt="Assinatura técnica"><?php endif; ?>
    <strong><?= e($os['mechanic_name'] ?: 'Responsável técnico') ?></strong><br><span class="muted">Assinatura do responsável</span>
  </div>
</div>

<div class="footer">
  Documento interno de ordem de serviço — não é nota fiscal. Declaro que o veículo foi entregue nas condições descritas no checklist.
</div>
</body>
</html>
