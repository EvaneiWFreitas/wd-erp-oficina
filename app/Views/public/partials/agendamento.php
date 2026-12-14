<?php
/** @var array $services */
/** @var array $slots */
$whats = preg_replace('/\D/', '', setting('shop_whatsapp', ''));
?>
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
