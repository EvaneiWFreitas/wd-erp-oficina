<?php
$whats = preg_replace('/\D/', '', setting('shop_whatsapp', ''));
$address = trim(setting('shop_address', '') . ' ' . setting('shop_city', '') . ' ' . setting('shop_state', ''));
?>
<section class="site-section alt" id="contato">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5">
        <div class="section-kicker mb-2">Contato</div>
        <h2 class="section-title mb-4">Onde estamos</h2>
        <div class="mb-3"><i class="bi bi-geo-alt me-2 text-primary"></i><?= e($address ?: 'Endereço a definir') ?></div>
        <?php if (setting('shop_phone')): ?><div class="mb-3"><i class="bi bi-telephone me-2 text-primary"></i><?= e(setting('shop_phone')) ?></div><?php endif; ?>
        <?php if ($whats): ?><div class="mb-3"><i class="bi bi-whatsapp me-2 text-success"></i><a href="https://wa.me/55<?= e($whats) ?>" target="_blank" rel="noopener"><?= e(setting('shop_whatsapp')) ?></a></div><?php endif; ?>
        <?php if (setting('shop_email')): ?><div class="mb-3"><i class="bi bi-envelope me-2 text-primary"></i><a href="mailto:<?= e(setting('shop_email')) ?>"><?= e(setting('shop_email')) ?></a></div><?php endif; ?>
        <div class="hours-box mt-4">
          <div class="small text-secondary mb-1">Horário de funcionamento</div>
          <div class="small" style="white-space:pre-line"><?= e(setting('shop_hours', '')) ?></div>
        </div>
      </div>
      <div class="col-lg-7">
        <?php if ($address): ?>
          <iframe class="w-100 rounded-4 border" style="min-height:360px" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?= urlencode($address) ?>&output=embed" title="Localização"></iframe>
        <?php else: ?>
          <div class="map-embed text-secondary"><div class="text-center"><i class="bi bi-geo fs-1"></i><div class="small mt-2">Configure o endereço no painel administrativo.</div></div></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
