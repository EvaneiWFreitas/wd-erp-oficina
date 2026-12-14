<?php
/** @var array $services */
$iconFor = function (string $category): string {
    $c = mb_strtolower($category);
    if (str_contains($c, 'motor')) return 'gear-wide-connected';
    if (str_contains($c, 'freio')) return 'disc';
    if (str_contains($c, 'suspens')) return 'wrench-adjustable';
    if (str_contains($c, 'eletr') || str_contains($c, 'inje')) return 'lightning-charge';
    if (str_contains($c, 'pneu') || str_contains($c, 'alinhamento') || str_contains($c, 'balance')) return 'circle';
    if (str_contains($c, 'clima') || str_contains($c, 'ar-cond')) return 'snow';
    if (str_contains($c, 'diagn')) return 'cpu';
    if (str_contains($c, 'revis')) return 'clipboard-check';
    if (str_contains($c, 'moto')) return 'bicycle';
    return 'tools';
};
?>
<section class="site-section alt" id="servicos">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-kicker mb-2">Nossos serviços</div>
      <h2 class="section-title">Manutenção completa para seu veículo</h2>
      <p class="text-secondary mx-auto" style="max-width:640px">Do serviço preventivo à correção de falhas complexas, cuidamos de automóveis e motocicletas com equipamentos adequados.</p>
    </div>
    <div class="row g-3">
      <?php foreach ($services as $s): ?>
        <div class="col-md-6 col-lg-4">
          <div class="service-card">
            <div class="d-flex justify-content-between align-items-start">
              <div class="ico bg-soft-primary"><i class="bi bi-<?= e($iconFor($s['category'])) ?>"></i></div>
              <?php if ((float)$s['price'] > 0): ?><span class="badge text-bg-light border">a partir de <?= money($s['price']) ?></span><?php endif; ?>
            </div>
            <h3 class="h6 mb-1"><?= e($s['name']) ?></h3>
            <div class="small text-secondary mb-2"><?= e($s['category']) ?> · <?= (int)$s['duration_min'] ?> min</div>
            <p class="small text-secondary mb-0"><?= e($s['description'] ?: 'Serviço realizado por profissionais qualificados.') ?></p>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (!$services): ?><div class="col-12 text-center text-secondary">Serviços em atualização. Fale conosco para mais informações.</div><?php endif; ?>
    </div>
  </div>
</section>
