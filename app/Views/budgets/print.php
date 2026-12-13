<?php
/** @var array $budget */
/** @var array $items */
$shopName = setting('shop_name', 'W&D Oficina Mecânica');
$phone = setting('shop_phone', '');
$email = setting('shop_email', '');
$address = trim(setting('shop_address', '') . ' ' . setting('shop_number', ''));
$city = trim(setting('shop_city', '') . '/' . setting('shop_state', ''));
$logo = setting('logo_path');
$whats = preg_replace('/\D/', '', (string)$budget['client_whatsapp']);
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Orçamento <?= e($budget['number']) ?></title>
<style>
  * { box-sizing: border-box; }
  body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #222; margin: 0; padding: 24px; }
  .head { display: flex; justify-content: space-between; border-bottom: 2px solid #222; padding-bottom: 12px; margin-bottom: 16px; }
  .head h1 { font-size: 20px; margin: 0 0 4px; }
  .head img { max-height: 70px; }
  .muted { color: #666; }
  .grid { display: flex; gap: 18px; margin-bottom: 16px; }
  .box { flex: 1; border: 1px solid #bbb; border-radius: 4px; padding: 10px 12px; }
  .box h2 { font-size: 11px; text-transform: uppercase; letter-spacing: .05em; margin: 0 0 8px; padding-bottom: 6px; border-bottom: 1px solid #ddd; }
  .kv { display: flex; justify-content: space-between; gap: 10px; padding: 2px 0; }
  .kv span:first-child { color: #666; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
  th, td { border: 1px solid #bbb; padding: 7px 8px; text-align: left; }
  th { background: #f0f0f0; font-size: 11px; text-transform: uppercase; }
  .right { text-align: right; }
  .totals { width: 260px; margin-left: auto; }
  .totals td { border: none; padding: 4px 0; }
  .grand { font-size: 16px; font-weight: bold; border-top: 2px solid #222 !important; }
  .terms { border: 1px solid #bbb; border-radius: 4px; padding: 10px 12px; margin-bottom: 24px; }
  .signatures { display: flex; gap: 24px; margin-top: 40px; }
  .signatures div { flex: 1; border-top: 1px solid #222; padding-top: 6px; text-align: center; color: #555; }
  .footer { margin-top: 28px; border-top: 1px solid #bbb; padding-top: 8px; text-align: center; color: #777; font-size: 10px; }
  @media print { body { padding: 0; } .no-print { display: none !important; } @page { margin: 14mm; } }
</style>
</head>
<body>
<div class="no-print" style="margin-bottom:14px">
  <button onclick="window.print()" style="padding:8px 16px;cursor:pointer">Imprimir / salvar PDF</button>
  <a href="<?= e(url('admin/orcamentos/' . $budget['id'])) ?>" style="margin-left:8px">Voltar</a>
  <?php if ($whats): ?><a href="https://wa.me/55<?= e($whats) ?>?text=<?= e(urlencode('Segue o orçamento ' . $budget['number'] . ' no valor de ' . money($budget['total']))) ?>" target="_blank" style="margin-left:8px">Enviar por WhatsApp</a><?php endif; ?>
</div>
<div class="head">
  <div>
    <h1><?= e($shopName) ?></h1>
    <div class="muted"><?= e($address) ?><?= $city ? ' — ' . e($city) : '' ?></div>
    <div class="muted">Tel: <?= e($phone) ?> · <?= e($email) ?></div>
  </div>
  <div style="text-align:right">
    <?php if ($logo): ?><img src="<?= e(medias($logo)) ?>" alt="Logo"><br><?php endif; ?>
    <strong style="font-size:16px">ORÇAMENTO</strong>
    <div class="muted"><?= e($budget['number']) ?></div>
    <div class="muted">Emitido: <?= e(datebr($budget['created_at'])) ?></div>
    <div class="muted">Validade: <?= e(datebr($budget['valid_until'])) ?></div>
  </div>
</div>
<div class="grid">
  <div class="box">
    <h2>Cliente</h2>
    <div><strong><?= e($budget['client_name']) ?></strong></div>
    <div class="kv"><span>Código</span><span><?= e($budget['client_code']) ?></span></div>
    <div class="kv"><span>Telefone</span><span><?= e($budget['client_phone'] ?: '—') ?></span></div>
  </div>
  <div class="box">
    <h2>Veículo</h2>
    <div><strong><?= e($budget['brand'] . ' ' . $budget['model']) ?></strong></div>
    <div class="kv"><span>Placa</span><span><?= e($budget['plate'] ?: '—') ?></span></div>
    <div class="kv"><span>Ano</span><span><?= e($budget['year_model'] ?: '—') ?></span></div>
  </div>
</div>
<table>
  <thead><tr><th>Tipo</th><th>Descrição</th><th class="right">Qtd.</th><th class="right">Unitário</th><th class="right">Total</th></tr></thead>
  <tbody>
  <?php if (!$items): ?><tr><td colspan="5" class="muted" style="text-align:center">Nenhum item.</td></tr><?php endif; ?>
  <?php foreach ($items as $it): ?>
    <tr><td><?= $it['type'] === 'peca' ? 'Peça' : ($it['type'] === 'servico' ? 'Serviço' : 'Avulso') ?></td><td><?= e($it['description']) ?></td><td class="right"><?= number_format((float)$it['qty'], 2, ',', '.') ?></td><td class="right"><?= e(money($it['unit_price'])) ?></td><td class="right"><?= e(money($it['total'])) ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
<table class="totals">
  <tr><td>Subtotal</td><td class="right"><?= e(money($budget['subtotal'])) ?></td></tr>
  <tr><td>Desconto</td><td class="right"><?= e(money($budget['discount'])) ?></td></tr>
  <tr><td>Acréscimo</td><td class="right"><?= e(money($budget['surcharge'])) ?></td></tr>
  <tr><td class="grand">Total</td><td class="right grand"><?= e(money($budget['total'])) ?></td></tr>
</table>
<?php if ($budget['notes']): ?><div class="terms"><strong>Observações:</strong><br><?= nl2br(e($budget['notes'])) ?></div><?php endif; ?>
<div class="signatures"><div><?= e($budget['client_name']) ?><br>De acordo — cliente</div><div><?= e($shopName) ?><br>Responsável técnico</div></div>
<div class="footer">Orçamento sujeito à aprovação. Valores válidos até <?= e(datebr($budget['valid_until'])) ?>.</div>
</body>
</html>
