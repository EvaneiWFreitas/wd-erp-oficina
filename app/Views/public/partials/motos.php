<?php
/** @var array $vehicles */
$vehicles = $vehicles ?? [];
$motos = array_values(array_filter($vehicles, fn($v) => $v['category'] === 'motocicleta'));
?>
<section class="site-section" id="motos">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <div class="p-4 p-md-5 rounded-4" style="background:linear-gradient(135deg,#0b1f3a,#0d3a5c);color:#dbe9fb">
          <i class="bi bi-bicycle display-4 text-info"></i>
          <h2 class="section-title mt-3 text-white">Especialistas em motos</h2>
          <p class="text-secondary-emphasis" style="color:#b8cbe2">Revisão, troca de óleo, freios, suspensão, relação, pneus e diagnóstico eletrônico para sua moto.</p>
          <div class="d-flex flex-wrap gap-2 mt-4">
            <span class="hero-chip"><i class="bi bi-check2"></i>Revisão completa</span>
            <span class="hero-chip"><i class="bi bi-check2"></i>Freios e suspensão</span>
            <span class="hero-chip"><i class="bi bi-check2"></i>Diagnóstico eletrônico</span>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-6"><div class="service-card text-center"><div class="ico bg-soft-primary mx-auto"><i class="bi bi-gear"></i></div><h3 class="h6">Motor</h3><p class="small text-secondary mb-0">Manutenção e regulagem.</p></div></div>
          <div class="col-6"><div class="service-card text-center"><div class="ico bg-soft-warning mx-auto"><i class="bi bi-disc"></i></div><h3 class="h6">Freios</h3><p class="small text-secondary mb-0">Segurança para pilotar.</p></div></div>
          <div class="col-6"><div class="service-card text-center"><div class="ico bg-soft-success mx-auto"><i class="bi bi-circle"></i></div><h3 class="h6">Pneus</h3><p class="small text-secondary mb-0">Troca e balanceamento.</p></div></div>
          <div class="col-6"><div class="service-card text-center"><div class="ico bg-soft-info mx-auto"><i class="bi bi-cpu"></i></div><h3 class="h6">Eletrônica</h3><p class="small text-secondary mb-0">Injeção e sensores.</p></div></div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="site-section" id="galeria-motos">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-kicker mb-2">Motocicletas</div>
      <h2 class="section-title">Motos que já passaram pela oficina</h2>
      <p class="text-secondary mx-auto" style="max-width:640px">Conheça as motocicletas atendidas por nossa equipe, com as informações técnicas e fotos de cada veículo.</p>
    </div>
    <?php if (!$motos): ?>
      <div class="text-center text-secondary">Nenhuma moto cadastrada ainda. Fale conosco pelo WhatsApp para mais informações.</div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($motos as $v): ?>
          <?php require __DIR__ . '/_vehicle_card.php'; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
