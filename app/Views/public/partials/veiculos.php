<?php
/** @var array $vehicles */
$vehicles = $vehicles ?? [];
$only = $only ?? '';
$carros = array_values(array_filter($vehicles, fn($v) => $v['category'] !== 'motocicleta'));
$motos = array_values(array_filter($vehicles, fn($v) => $v['category'] === 'motocicleta'));
if ($only === 'carros') $motos = [];
if ($only === 'motos') $carros = [];
$groups = [
    ['Automóveis', 'car-front', 'primary', $carros, $only !== 'motos'],
    ['Motocicletas', 'bicycle', 'info', $motos, $only !== 'carros'],
];
function vehicle_specs(array $v): array
{
    return array_filter([
        'Ano' => trim(($v['year_manuf'] ?: '') . ' / ' . ($v['year_model'] ?: ''), ' /'),
        'Cor' => $v['color'] ?: '',
        'Combustível' => $v['fuel'] ?: '',
        'Motorização' => $v['engine_size'] ?: '',
        'Câmbio' => $v['transmission'] ?: '',
        'Portas' => $v['doors'] ?: '',
        'Placa' => $v['plate'] ?: '',
        'RENAVAM' => $v['renavam'] ?: '',
        'Chassi' => $v['chassis'] ?: '',
        'Motor' => $v['engine_number'] ?: '',
        'Quilometragem' => !empty($v['mileage']) ? number_format((int)$v['mileage'], 0, ',', '.') . ' km' : '',
    ], fn($val) => $val !== '' && $val !== null);
}
?>
<section class="site-section" id="veiculos">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-kicker mb-2">Veículos e Motocicletas</div>
      <h2 class="section-title">Veículos que já passaram pela oficina</h2>
      <p class="text-secondary mx-auto" style="max-width:640px">Conheça os carros e motos cadastrados em nosso atendimento, com as informações técnicas e fotos de cada veículo.</p>
    </div>

    <?php if (!$vehicles): ?>
      <div class="text-center text-secondary">Nenhum veículo cadastrado ainda. Fale conosco pelo WhatsApp para mais informações.</div>
    <?php endif; ?>

    <?php foreach ($groups as [$label, $icon, $tone, $list, $visible]): ?>
      <?php if ($visible): ?>
        <div class="mb-5">
          <h3 class="h5 mb-3"><i class="bi bi-<?= $icon ?> me-2 text-<?= $tone ?>"></i><?= $label ?> <span class="badge text-bg-light border align-middle"><?= count($list) ?></span></h3>
          <?php if (!$list): ?>
            <div class="small text-secondary">Nenhum registro nesta categoria.</div>
          <?php endif; ?>
          <div class="row g-4">
            <?php foreach ($list as $v):
              $photos = $v['photos'] ?? [];
              $specs = vehicle_specs($v);
              $carouselId = 'vehicle' . (int)$v['id'];
            ?>
              <div class="col-md-6 col-xl-4">
                <div class="service-card h-100 p-0 overflow-hidden">
                  <?php if ($photos): ?>
                    <div id="<?= $carouselId ?>" class="carousel slide" data-bs-ride="carousel">
                      <div class="carousel-inner">
                        <?php foreach ($photos as $i => $p): ?>
                          <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                            <a href="<?= e(medias($p['file_path'])) ?>" target="_blank" rel="noopener">
                              <img src="<?= e(medias($p['file_path'])) ?>" alt="<?= e($v['brand'] . ' ' . $v['model']) ?>" loading="lazy" class="w-100" style="aspect-ratio:4/3;object-fit:cover">
                            </a>
                          </div>
                        <?php endforeach; ?>
                      </div>
                      <?php if (count($photos) > 1): ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span class="visually-hidden">Anterior</span></button>
                        <button class="carousel-control-next" type="button" data-bs-target="#<?= $carouselId ?>" data-bs-slide="next"><span class="carousel-control-next-icon"></span><span class="visually-hidden">Próxima</span></button>
                        <div class="position-absolute bottom-0 start-50 translate-middle-x mb-2 badge text-bg-dark opacity-75"><i class="bi bi-images me-1"></i><?= count($photos) ?> fotos</div>
                      <?php endif; ?>
                    </div>
                  <?php else: ?>
                    <div class="gallery-item rounded-0 border-0 d-flex align-items-center justify-content-center text-secondary">
                      <i class="bi bi-<?= $v['category'] === 'motocicleta' ? 'bicycle' : 'car-front' ?> fs-1"></i>
                    </div>
                  <?php endif; ?>
                  <div class="p-3">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                      <h4 class="h6 mb-1"><?= e($v['brand'] . ' ' . $v['model']) ?></h4>
                      <span class="badge <?= $v['category'] === 'motocicleta' ? 'text-bg-info' : 'text-bg-primary' ?>"><?= $v['category'] === 'motocicleta' ? 'Moto' : 'Carro' ?></span>
                    </div>
                    <?php if ($specs): ?>
                      <div class="small text-secondary mt-2">
                        <?php foreach ($specs as $k => $val): ?>
                          <div class="d-flex justify-content-between border-bottom py-1"><span><?= e($k) ?></span><span class="text-body fw-semibold text-end"><?= e($val) ?></span></div>
                        <?php endforeach; ?>
                      </div>
                    <?php endif; ?>
                    <?php if (!empty($v['client_city'])): ?>
                      <div class="small text-secondary mt-2"><i class="bi bi-geo-alt me-1"></i><?= e($v['client_city']) ?><?= !empty($v['client_state']) ? '/' . e($v['client_state']) : '' ?></div>
                    <?php endif; ?>
                    <?php if (!empty($v['notes'])): ?>
                      <div class="small text-secondary mt-1"><i class="bi bi-info-circle me-1"></i><?= e(mb_strimwidth($v['notes'], 0, 120, '…')) ?></div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</section>
