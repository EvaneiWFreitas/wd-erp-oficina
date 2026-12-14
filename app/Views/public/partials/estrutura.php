<?php /** @var array $gallery */ ?>
<?php if ($gallery || setting('site_gallery_enabled', '1') === '1'): ?>
<section class="site-section" id="estrutura">
  <div class="container">
    <div class="text-center mb-5"><div class="section-kicker mb-2">Estrutura</div></div>
    <div class="row g-3">
      <?php if ($gallery): ?>
        <?php foreach ($gallery as $g): ?>
          <div class="col-6 col-md-3"><div class="gallery-item"><img src="<?= e(medias($g['file_path'])) ?>" alt="<?= e($g['title'] ?: 'Galeria') ?>" loading="lazy"></div></div>
        <?php endforeach; ?>
      <?php else: ?>
        <?php foreach (['Instalações modernas', 'Equipamentos de diagnóstico', 'Área de manutenção', 'Atendimento especializado'] as $i => $t): ?>
          <div class="col-6 col-md-3"><div class="gallery-item d-flex align-items-center justify-content-center text-secondary"><div class="text-center"><i class="bi bi-<?= ['building','cpu','wrench-adjustable','people'][$i] ?> fs-1"></i><div class="small mt-1"><?= e($t) ?></div></div></div></div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>
