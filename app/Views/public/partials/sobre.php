<?php $about = setting('shop_about', ''); ?>
<section class="site-section" id="sobre">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div class="section-kicker mb-2">Sobre nós</div>
        <h2 class="section-title mb-3">Qualidade e confiança em cada serviço</h2>
        <p class="text-secondary"><?= nl2br(e($about)) ?></p>
        <div class="row g-3 mt-4">
          <div class="col-sm-6"><div class="feature"><div class="ico bg-soft-primary"><i class="bi bi-award"></i></div><div><strong>Missão</strong><p class="small text-secondary mb-0"><?= e(setting('shop_mission', '')) ?></p></div></div></div>
          <div class="col-sm-6"><div class="feature"><div class="ico bg-soft-success"><i class="bi bi-heart"></i></div><div><strong>Valores</strong><p class="small text-secondary mb-0"><?= e(setting('shop_values', '')) ?></p></div></div></div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-6"><div class="service-card"><div class="ico bg-soft-primary"><i class="bi bi-wrench-adjustable"></i></div><h3 class="h6">Mecânica geral</h3><p class="small text-secondary mb-0">Carros e motos com diagnóstico completo.</p></div></div>
          <div class="col-6"><div class="service-card"><div class="ico bg-soft-warning"><i class="bi bi-lightning-charge"></i></div><h3 class="h6">Injeção eletrônica</h3><p class="small text-secondary mb-0">Equipamentos de diagnóstico modernos.</p></div></div>
          <div class="col-6"><div class="service-card"><div class="ico bg-soft-success"><i class="bi bi-shield-check"></i></div><h3 class="h6">Garantia</h3><p class="small text-secondary mb-0">Serviços e peças com garantia.</p></div></div>
          <div class="col-6"><div class="service-card"><div class="ico bg-soft-info"><i class="bi bi-cash-coin"></i></div><h3 class="h6">Preço justo</h3><p class="small text-secondary mb-0">Orçamento transparente, sem surpresas.</p></div></div>
        </div>
      </div>
    </div>
  </div>
</section>
