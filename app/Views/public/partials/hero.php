<?php
/** @var array $mechanics */
/** @var array $stats */
$whats = preg_replace('/\D/', '', setting('shop_whatsapp', ''));
?>
<?php
$heroImages = \App\Core\Database::all("SELECT * FROM gallery WHERE active = 1 ORDER BY id DESC LIMIT 3");
$hasCarousel = count($heroImages) > 0;
?>
<?php if ($hasCarousel): ?>
<section class="site-hero">
  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <?php $i = 0; foreach ($heroImages as $img): ?>
      <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>" style="background-image: url(<?= e(medias($img['file_path'])) ?>);">
      </div>
      <?php $i++; endforeach; ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Próximo</span>
    </button>
  </div>
<?php else: ?>
<section class="site-hero" style="<?php $heroImg = setting('site_hero_image'); echo $heroImg ? '--hero-image: url(' . e(medias($heroImg)) . ')' : '--hero-image: radial-gradient(circle at 80% 20%, #1f2a36, #060a10 60%)'; ?>">
<?php endif; ?>
<div class="container">
  <div class="row align-items-center g-5">
    <div class="col-lg-7">
      <span class="hero-chip mb-3"><i class="bi bi-patch-check-fill"></i> Oficina especializada em carros e motos</span>
      <h1><?= e(setting('site_banner_title', 'Seu carro ou moto em boas mãos')) ?></h1>
      <p class="lead mt-3"><?= e(setting('site_banner_subtitle', 'Manutenção com diagnóstico preciso, peças de qualidade e atendimento transparente.')) ?></p>
      <div class="d-flex flex-wrap gap-2 mt-4">
        <a href="<?= e(url('agendamento')) ?>" class="btn btn-brand btn-lg"><i class="bi bi-calendar-plus me-2"></i>Agendar atendimento</a>
        <?php if ($whats): ?><a href="https://wa.me/55<?= e($whats) ?>" target="_blank" rel="noopener" class="btn btn-outline-light btn-lg"><i class="bi bi-whatsapp me-2"></i>Falar no WhatsApp</a><?php endif; ?>
      </div>
      <div class="d-flex flex-wrap gap-4 mt-4 pt-2 small text-secondary">
        <span><i class="bi bi-check2-circle text-info me-1"></i>Orçamento sem compromisso</span>
        <span><i class="bi bi-check2-circle text-info me-1"></i>Peças com garantia</span>
        <span><i class="bi bi-check2-circle text-info me-1"></i>Equipe qualificada</span>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="hero-card">
        <h2 class="h5 mb-3"><i class="bi bi-speedometer2 me-2 text-info"></i>Atendimento rápido</h2>
        <div class="row g-3 text-center">
          <div class="col-4"><div class="fs-4 fw-bold"><?= max(1, $stats['services']) ?>+</div><div class="small text-secondary">Serviços</div></div>
          <div class="col-4"><div class="fs-4 fw-bold"><?= max(0, $stats['orders']) ?></div><div class="small text-secondary">OS realizadas</div></div>
          <div class="col-4"><div class="fs-4 fw-bold"><?= max(1, count($mechanics)) ?></div><div class="small text-secondary">Técnicos</div></div>
        </div>
        <hr class="opacity-25">
        <div class="small text-secondary mb-2"><i class="bi bi-clock-history me-2"></i>Horário de funcionamento</div>
        <div class="small" style="white-space:pre-line"><?= e(setting('shop_hours', '')) ?></div>
      </div>
    </div>
  </div>
</div>
</section>
