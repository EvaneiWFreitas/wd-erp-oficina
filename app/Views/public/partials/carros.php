<?php
/** @var array $vehicles */
$vehicles = $vehicles ?? [];
$carros = array_values(array_filter($vehicles, fn($v) => $v['category'] !== 'motocicleta'));
?>
<section class="site-section" id="carros">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <div class="p-4 p-md-5 rounded-4" style="background:linear-gradient(135deg,#1a1205,#3a2a08);color:#f5ead2">
          <i class="bi bi-car-front display-4 text-warning"></i>
          <h2 class="section-title mt-3 text-white">Especialistas em carros</h2>
          <p style="color:#e8d9b5">Manutenção preventiva e corretiva, revisão, suspensão, freios, injeção eletrônica, ar-condicionado e diagnóstico completo para seu carro.</p>
          <div class="d-flex flex-wrap gap-2 mt-4">
            <span class="hero-chip"><i class="bi bi-check2"></i>Revisão completa</span>
            <span class="hero-chip"><i class="bi bi-check2"></i>Freios e suspensão</span>
            <span class="hero-chip"><i class="bi bi-check2"></i>Diagnóstico eletrônico</span>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-6"><div class="service-card text-center"><div class="ico bg-soft-primary mx-auto"><i class="bi bi-gear-wide-connected"></i></div><h3 class="h6">Motor</h3><p class="small text-secondary mb-0">Reparos e revisão.</p></div></div>
          <div class="col-6"><div class="service-card text-center"><div class="ico bg-soft-warning mx-auto"><i class="bi bi-disc"></i></div><h3 class="h6">Freios</h3><p class="small text-secondary mb-0">Pastilhas, discos e fluido.</p></div></div>
          <div class="col-6"><div class="service-card text-center"><div class="ico bg-soft-success mx-auto"><i class="bi bi-snow"></i></div><h3 class="h6">Ar-condicionado</h3><p class="small text-secondary mb-0">Higienização e recarga.</p></div></div>
          <div class="col-6"><div class="service-card text-center"><div class="ico bg-soft-info mx-auto"><i class="bi bi-cpu"></i></div><h3 class="h6">Eletrônica</h3><p class="small text-secondary mb-0">Diagnóstico de injeção.</p></div></div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="site-section" id="galeria-carros">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-kicker mb-2">Automóveis</div>
      <h2 class="section-title">Carros que já passaram pela oficina</h2>
      <p class="text-secondary mx-auto" style="max-width:640px">Conheça os carros atendidos por nossa equipe, com as informações técnicas e fotos de cada veículo.</p>
    </div>
    <?php if (!$carros): ?>
      <div class="text-center text-secondary">Nenhum carro cadastrado ainda. Fale conosco pelo WhatsApp para mais informações.</div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($carros as $v): ?>
          <?php require __DIR__ . '/_vehicle_card.php'; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
