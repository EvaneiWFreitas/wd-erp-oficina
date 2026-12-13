<?php
/** @var string $slots */
/** @var array $bannerImages */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Configurações</h1>
    <p class="text-secondary small mb-0">Dados da oficina, conteúdo do site e parâmetros operacionais.</p>
  </div>
</div>

<form method="post" action="<?= e(url('admin/configuracoes')) ?>" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" type="button" data-bs-target="#tabEmpresa">Empresa</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" type="button" data-bs-target="#tabSite">Site público</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" type="button" data-bs-target="#tabOperacao">Operação</button></li>
  </ul>
  <div class="tab-content">
    <div class="tab-pane fade show active" id="tabEmpresa">
      <div class="card border-0 shadow-sm">
        <div class="card-body row g-3">
          <div class="col-md-6"><label class="form-label">Nome da oficina</label><input class="form-control" name="shop_name" value="<?= e(old('shop_name', setting('shop_name', ''))) ?>"></div>
          <div class="col-md-3"><label class="form-label">CNPJ</label><input class="form-control" name="shop_cnpj" value="<?= e(old('shop_cnpj', setting('shop_cnpj', ''))) ?>"></div>
          <div class="col-md-3"><label class="form-label">Telefone</label><input class="form-control" name="shop_phone" value="<?= e(old('shop_phone', setting('shop_phone', ''))) ?>"></div>
          <div class="col-md-3"><label class="form-label">WhatsApp</label><input class="form-control" name="shop_whatsapp" value="<?= e(old('shop_whatsapp', setting('shop_whatsapp', ''))) ?>"></div>
          <div class="col-md-5"><label class="form-label">E-mail</label><input class="form-control" type="email" name="shop_email" value="<?= e(old('shop_email', setting('shop_email', ''))) ?>"></div>
          <div class="col-md-4"><label class="form-label">Horário de funcionamento</label><input class="form-control" name="shop_hours" value="<?= e(old('shop_hours', setting('shop_hours', ''))) ?>"></div>
          <div class="col-md-6"><label class="form-label">Endereço</label><input class="form-control" name="shop_address" value="<?= e(old('shop_address', setting('shop_address', ''))) ?>"></div>
          <div class="col-md-3"><label class="form-label">Cidade</label><input class="form-control" name="shop_city" value="<?= e(old('shop_city', setting('shop_city', ''))) ?>"></div>
          <div class="col-md-1"><label class="form-label">UF</label><input class="form-control" name="shop_state" maxlength="2" value="<?= e(old('shop_state', setting('shop_state', ''))) ?>"></div>
          <div class="col-md-2"><label class="form-label">CEP</label><input class="form-control" name="shop_zip" value="<?= e(old('shop_zip', setting('shop_zip', ''))) ?>"></div>
          <div class="col-md-4">
            <label class="form-label">Logotipo</label>
            <input class="form-control" type="file" name="logo" accept="image/*">
            <?php if (setting('logo_path')): ?><div class="form-check mt-2"><input class="form-check-input" type="checkbox" disabled checked><label class="form-check-label small text-secondary">Logotipo atual configurado</label></div><?php endif; ?>
          </div>
          <div class="col-md-4">
            <label class="form-label">Ícone do navegador (favicon)</label>
            <input class="form-control" type="file" name="favicon" accept=".ico,image/x-icon,image/png,image/jpeg,image/webp">
            <?php if (setting('favicon_path')): ?>
              <div class="d-flex align-items-center gap-3 mt-2">
                <img src="<?= e(medias(setting('favicon_path'))) ?>" alt="Ícone atual" style="width:28px;height:28px;object-fit:contain">
                <div class="form-check mb-0"><input class="form-check-input" type="checkbox" name="favicon_remove" value="1" id="faviconRemove"><label class="form-check-label small text-secondary" for="faviconRemove">Restaurar ícone padrão</label></div>
              </div>
            <?php else: ?>
              <div class="form-text">Ícone exibido na aba do navegador. Prefira PNG 32x32 ou arquivo .ico.</div>
            <?php endif; ?>
          </div>
          <div class="col-12"><label class="form-label">Rodapé de impressão (OS/orçamentos)</label><input class="form-control" name="print_footer" value="<?= e(old('print_footer', setting('print_footer', ''))) ?>"></div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade" id="tabSite">
      <div class="card border-0 shadow-sm">
        <div class="card-body row g-3">
          <div class="col-md-6"><label class="form-label">Título do banner</label><input class="form-control" name="site_banner_title" value="<?= e(old('site_banner_title', setting('site_banner_title', ''))) ?>"></div>
          <div class="col-md-6"><label class="form-label">Subtítulo do banner</label><input class="form-control" name="site_banner_subtitle" value="<?= e(old('site_banner_subtitle', setting('site_banner_subtitle', ''))) ?>"></div>
          <div class="col-md-6"><label class="form-label">Sobre a oficina</label><textarea class="form-control" name="shop_about" rows="4"><?= e(old('shop_about', setting('shop_about', ''))) ?></textarea></div>
          <div class="col-md-3"><label class="form-label">Missão</label><textarea class="form-control" name="shop_mission" rows="4"><?= e(old('shop_mission', setting('shop_mission', ''))) ?></textarea></div>
          <div class="col-md-3"><label class="form-label">Valores</label><textarea class="form-control" name="shop_values" rows="4"><?= e(old('shop_values', setting('shop_values', ''))) ?></textarea></div>
          <div class="col-md-4"><label class="form-label">Facebook (URL)</label><input class="form-control" name="facebook" value="<?= e(old('facebook', setting('facebook', ''))) ?>"></div>
          <div class="col-md-4"><label class="form-label">Instagram (URL)</label><input class="form-control" name="instagram" value="<?= e(old('instagram', setting('instagram', ''))) ?>"></div>
          <div class="col-md-4">
            <label class="form-label">Imagem do banner (fallback)</label>
            <input class="form-control" type="file" name="hero" accept="image/*">
            <?php if (setting('site_hero_image')): ?><div class="form-check mt-2"><input class="form-check-input" type="checkbox" disabled checked><label class="form-check-label small text-secondary">Imagem atual configurada</label></div><?php endif; ?>
          </div>
          <div class="col-md-8">
            <label class="form-label">Carrossel do banner (múltiplas imagens)</label>
            <input class="form-control" type="file" name="banner_slides[]" accept="image/*" multiple>
            <div class="form-text">As imagens enviadas aqui aparecem em rotação no topo do site. Se nenhuma for enviada, é usada a imagem do banner (fallback) acima.</div>
          </div>
          <?php $bannerList = is_array($bannerImages ?? null) ? $bannerImages : []; ?>
          <?php if ($bannerList): ?>
          <div class="col-12">
            <div class="table-responsive">
              <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Imagem</th><th>Título</th><th>Status</th><th class="text-end">Ações</th></tr></thead>
                <tbody>
                  <?php foreach ($bannerList as $b): ?>
                  <tr>
                    <td style="width:90px"><img src="<?= e(medias($b['file_path'])) ?>" alt="" class="rounded" style="width:72px;height:48px;object-fit:cover"></td>
                    <td class="small"><?= e($b['title'] ?: 'Sem título') ?></td>
                    <td><?= (int)$b['active'] ? '<span class="badge text-bg-success">Ativo</span>' : '<span class="badge text-bg-secondary">Oculto</span>' ?></td>
                    <td class="text-end">
                      <button class="btn btn-sm btn-outline-secondary" type="submit" formaction="<?= e(url('admin/configuracoes/banner/' . (int)$b['id'] . '/alternar')) ?>" formmethod="post" formnovalidate><?= (int)$b['active'] ? 'Ocultar' : 'Ativar' ?></button>
                      <button class="btn btn-sm btn-outline-danger" type="submit" formaction="<?= e(url('admin/configuracoes/banner/' . (int)$b['id'] . '/excluir')) ?>" formmethod="post" formnovalidate onclick="return confirm('Remover esta imagem do banner?')">Excluir</button>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
          <?php endif; ?>
          <div class="col-md-3"><div class="form-check form-switch mt-4"><input class="form-check-input" type="checkbox" name="site_gallery_enabled" value="1" <?= checked(setting('site_gallery_enabled', '1') === '1') ?>><label class="form-check-label">Exibir galeria no site</label></div></div>
          <div class="col-md-3"><div class="form-check form-switch mt-4"><input class="form-check-input" type="checkbox" name="testimonials_enabled" value="1" <?= checked(setting('testimonials_enabled', '1') === '1') ?>><label class="form-check-label">Exibir depoimentos</label></div></div>
        </div>
      </div>
    </div>

    <div class="tab-pane fade" id="tabOperacao">
      <div class="card border-0 shadow-sm">
        <div class="card-body row g-3">
          <div class="col-md-3"><label class="form-label">Prazo padrão de vencimento (dias)</label><input class="form-control" type="number" min="0" name="financial_default_due_days" value="<?= e(old('financial_default_due_days', setting('financial_default_due_days', 30))) ?>"></div>
          <div class="col-md-3"><label class="form-label">Aviso de licença (dias)</label><input class="form-control" type="number" min="0" name="license_warning_days" value="<?= e(old('license_warning_days', setting('license_warning_days', 15))) ?>"></div>
          <div class="col-md-3"><label class="form-label">Capacidade de agendamentos/dia</label><input class="form-control" type="number" min="1" name="appointment_capacity" value="<?= e(old('appointment_capacity', setting('appointment_capacity', 4))) ?>"></div>
          <div class="col-md-3"><label class="form-label">Retenção de backups</label><input class="form-control" type="number" min="1" name="backup_retention" value="<?= e(old('backup_retention', setting('backup_retention', 30))) ?>"></div>
          <div class="col-12"><label class="form-label">Horários de agendamento (separados por vírgula)</label><input class="form-control" name="appointment_slots" value="<?= e(old('appointment_slots', $slots)) ?>" placeholder="08:00, 09:00, 10:00"></div>
          <div class="col-md-4"><div class="form-check form-switch mt-4"><input class="form-check-input" type="checkbox" name="backup_auto" value="1" <?= checked(setting('backup_auto', '0') === '1') ?>><label class="form-check-label">Backup automático diário</label></div></div>
          <div class="col-md-4"><div class="form-check form-switch mt-4"><input class="form-check-input" type="checkbox" name="small_stock_alert" value="1" <?= checked(setting('small_stock_alert', '1') === '1') ?>><label class="form-check-label">Alertas de estoque baixo</label></div></div>
        </div>
      </div>
    </div>
  </div>
  <div class="d-flex gap-2 mt-3">
    <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Salvar configurações</button>
    <a class="btn btn-outline-secondary" href="<?= e(url('admin')) ?>">Voltar</a>
  </div>
</form>
