<?php
/** @var array $services */
/** @var array $mechanics */
/** @var array $testimonials */
/** @var array $gallery */
/** @var array $slots */
/** @var array $stats */
$shopName = setting('shop_name', 'Oficina Mecânica');
$whats = preg_replace('/\D/', '', setting('shop_whatsapp', ''));
$heroImg = setting('site_hero_image');
$heroStyle = $heroImg ? '--hero-image: url(' . e(medias($heroImg)) . ');' : '--hero-image: radial-gradient(circle at 80% 20%, #1f2a36, #060a10 60%);';
$about = setting('shop_about', '');
$address = trim(setting('shop_address', '') . ' ' . setting('shop_city', '') . ' ' . setting('shop_state', ''));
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
        <a href="#agendamento" class="btn btn-brand btn-lg"><i class="bi bi-calendar-plus me-2"></i>Agendar atendimento</a>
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

<section class="site-section" id="motos">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <div class="p-4 p-md-5 rounded-4" style="background:linear-gradient(135deg,#0b1f3a,#0d3a5c);color:#dbe9fb">
          <i class="bi bi-bicycle display-4 text-info"></i>
          <h2 class="section-title mt-3 text-white">Especialistas em motocicletas</h2>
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

<?php if ($mechanics): ?>
<section class="site-section alt" id="equipe">
  <div class="container">
    <div class="text-center mb-5"><div class="section-kicker mb-2">Equipe técnica</div><h2 class="section-title">Profissionais qualificados</h2></div>
    <div class="row g-3 justify-content-center">
      <?php foreach ($mechanics as $m): ?>
        <div class="col-6 col-md-4 col-lg-3">
          <div class="team-card">
            <div class="team-avatar"><?= e(initials($m['name'])) ?></div>
            <h3 class="h6 mb-1"><?= e($m['name']) ?></h3>
            <div class="small text-secondary"><?= e($m['specialty'] ?: 'Mecânica geral') ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($gallery || setting('site_gallery_enabled', '1') === '1'): ?>
<section class="site-section" id="estrutura">
  <div class="container">
    <div class="text-center mb-5"><div class="section-kicker mb-2">Estrutura</div><h2 class="section-title">Nossa oficina</h2></div>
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

<?php if ($testimonials): ?>
<section class="site-section alt" id="depoimentos">
  <div class="container">
    <div class="text-center mb-5"><div class="section-kicker mb-2">Depoimentos</div><h2 class="section-title">O que dizem nossos clientes</h2></div>
    <div class="row g-3">
      <?php foreach ($testimonials as $t): ?>
        <div class="col-md-6 col-lg-4">
          <div class="testimonial-card">
            <div class="stars mb-2"><?= str_repeat('★', max(1, min(5, (int)$t['rating']))) ?></div>
            <p class="small mb-3">“<?= e($t['message']) ?>”</p>
            <div class="d-flex align-items-center gap-2">
              <span class="avatar" style="width:32px;height:32px;font-size:.7rem"><?= e(initials($t['name'])) ?></span>
              <div class="small"><strong><?= e($t['name']) ?></strong><div class="text-secondary"><?= e($t['vehicle'] ?: 'Cliente') ?></div></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="site-section" id="agendamento">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5">
        <div class="section-kicker mb-2">Agendamento online</div>
        <h2 class="section-title mb-3">Solicite seu atendimento</h2>
        <p class="text-secondary">Preencha o formulário ao lado e nossa equipe confirmará o melhor horário para você. O agendamento está sujeito à disponibilidade da oficina.</p>
        <ul class="list-unstyled small text-secondary">
          <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i>Atendimento para carros e motos</li>
          <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i>Confirmação por WhatsApp</li>
          <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i>Sem compromisso</li>
        </ul>
        <?php if ($whats): ?>
          <a href="https://wa.me/55<?= e($whats) ?>" target="_blank" rel="noopener" class="btn btn-outline-success"><i class="bi bi-whatsapp me-1"></i>Prefiro falar no WhatsApp</a>
        <?php endif; ?>
      </div>
      <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <form method="post" action="<?= e(url('agendar')) ?>" class="row g-3" autocomplete="off">
              <?= csrf_field() ?>
              <div class="col-md-6"><label class="form-label">Nome completo *</label><input class="form-control" name="name" value="<?= e(old('name')) ?>" required></div>
              <div class="col-md-3"><label class="form-label">Telefone</label><input class="form-control" name="phone" value="<?= e(old('phone')) ?>" placeholder="(00) 0000-0000"></div>
              <div class="col-md-3"><label class="form-label">WhatsApp</label><input class="form-control" name="whatsapp" value="<?= e(old('whatsapp')) ?>" placeholder="(00) 90000-0000"></div>
              <div class="col-md-6"><label class="form-label">E-mail</label><input class="form-control" type="email" name="email" value="<?= e(old('email')) ?>"></div>
              <div class="col-md-6"><label class="form-label">Tipo de veículo *</label>
                <select class="form-select" name="vehicle_type" required>
                  <option value="automovel" <?= selected(old('vehicle_type', 'automovel'), 'automovel') ?>>Automóvel</option>
                  <option value="motocicleta" <?= selected(old('vehicle_type'), 'motocicleta') ?>>Motocicleta</option>
                </select>
              </div>
              <div class="col-md-6"><label class="form-label">Marca</label><input class="form-control" name="brand" value="<?= e(old('brand')) ?>"></div>
              <div class="col-md-6"><label class="form-label">Modelo</label><input class="form-control" name="model" value="<?= e(old('model')) ?>"></div>
              <div class="col-md-12"><label class="form-label">Serviço desejado *</label>
                <select class="form-select" name="service" required>
                  <option value="">— Selecione —</option>
                  <?php foreach ($services as $s): ?>
                    <option value="<?= e($s['name']) ?>" <?= selected(old('service'), $s['name']) ?>><?= e($s['name']) ?></option>
                  <?php endforeach; ?>
                  <option value="Outro serviço" <?= selected(old('service'), 'Outro serviço') ?>>Outro serviço</option>
                </select>
              </div>
              <div class="col-md-6"><label class="form-label">Data pretendida *</label><input class="form-control" type="date" name="desired_date" min="<?= date('Y-m-d') ?>" value="<?= e(old('desired_date')) ?>" required></div>
              <div class="col-md-6"><label class="form-label">Horário *</label>
                <select class="form-select" name="desired_time" required>
                  <option value="">— Selecione —</option>
                  <?php foreach ($slots as $slot): ?><option value="<?= e($slot) ?>" <?= selected(old('desired_time'), $slot) ?>><?= e($slot) ?></option><?php endforeach; ?>
                </select>
              </div>
              <div class="col-12"><label class="form-label">Descrição do problema</label><textarea class="form-control" name="description" rows="3" placeholder="Conte o que está acontecendo com o veículo..."><?= e(old('description')) ?></textarea></div>
              <div class="col-12 d-flex justify-content-end"><button class="btn btn-brand px-4"><i class="bi bi-send me-1"></i>Solicitar agendamento</button></div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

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
