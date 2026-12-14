<?php
/** @var array $gallery */
/** @var array $testimonials */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Site Público</h1>
    <p class="text-secondary small mb-0">Gerencie a galeria de fotos e os depoimentos exibidos no site.</p>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?= e(url('admin/configuracoes')) ?>"><i class="bi bi-gear me-1"></i>Textos do site</a>
    <a class="btn btn-outline-primary" href="<?= e(url('')) ?>" target="_blank"><i class="bi bi-globe me-1"></i>Ver site</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">Adicionar foto à galeria</h2>
        <form method="post" action="<?= e(url('admin/site/galeria')) ?>" enctype="multipart/form-data" class="row g-2 align-items-end">
          <?= csrf_field() ?>
          <div class="col-md-5"><label class="form-label small">Título (opcional)</label><input class="form-control" name="title" maxlength="150"></div>
          <div class="col-md-4"><label class="form-label small">Imagem</label><input class="form-control" type="file" name="image" accept="image/*" required></div>
          <div class="col-md-2"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="active" value="1" checked><label class="form-check-label small">Ativa</label></div></div>
          <div class="col-md-1"><button class="btn btn-primary w-100" title="Enviar"><i class="bi bi-upload"></i></button></div>
        </form>
      </div>
    </div>
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h6 mb-3">Galeria (<?= count($gallery) ?>)</h2>
        <?php if (!$gallery): ?><p class="text-secondary small mb-0">Nenhuma foto cadastrada.</p><?php endif; ?>
        <div class="row g-2">
          <?php foreach ($gallery as $photo): ?>
            <div class="col-sm-4">
              <div class="border rounded overflow-hidden h-100 d-flex flex-column">
                <img src="<?= e(medias($photo['file_path'])) ?>" alt="<?= e($photo['title'] ?: 'Foto') ?>" style="width:100%;height:110px;object-fit:cover">
                <div class="p-2 small flex-grow-1 d-flex flex-column justify-content-between">
                  <div class="d-flex justify-content-between align-items-start gap-1">
                    <span class="text-truncate"><?= e($photo['title'] ?: 'Sem título') ?></span>
                    <span class="badge text-bg-<?= (int)$photo['active'] ? 'success' : 'secondary' ?>"><?= (int)$photo['active'] ? 'Ativa' : 'Oculta' ?></span>
                  </div>
                  <div class="d-flex gap-1 mt-2">
                    <form method="post" action="<?= e(url('admin/site/galeria/' . $photo['id'] . '/alternar')) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary" title="Alternar visibilidade"><i class="bi bi-eye<?= (int)$photo['active'] ? '-slash' : '' ?>"></i></button></form>
                    <form method="post" action="<?= e(url('admin/site/galeria/' . $photo['id'] . '/excluir')) ?>" onsubmit="return confirm('Remover esta foto?');"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" title="Excluir"><i class="bi bi-trash"></i></button></form>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card border-0 shadow-sm mb-3">
      <div class="card-body">
        <h2 class="h6 mb-3">Adicionar depoimento</h2>
        <form method="post" action="<?= e(url('admin/site/depoimentos')) ?>" enctype="multipart/form-data" class="row g-2">
          <?= csrf_field() ?>
          <div class="col-7"><label class="form-label small">Nome</label><input class="form-control" name="name" maxlength="120" required></div>
          <div class="col-5"><label class="form-label small">Veículo</label><input class="form-control" name="vehicle" maxlength="120" placeholder="Ex.: Fiat Uno"></div>
          <div class="col-12"><label class="form-label small">Foto do cliente (opcional)</label><input class="form-control" type="file" name="photo" accept="image/png,image/jpeg,image/webp"><div class="form-text">PNG, JPG ou WEBP, até 8MB.</div></div>
          <div class="col-4"><label class="form-label small">Nota</label><select class="form-select" name="rating"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= $i ?> estrela(s)</option><?php endfor; ?></select></div>
          <div class="col-4 d-flex align-items-end"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="active" value="1" checked><label class="form-check-label small">Ativo</label></div></div>
          <div class="col-12"><label class="form-label small">Depoimento</label><textarea class="form-control" name="message" rows="3" maxlength="1000" required></textarea></div>
          <div class="col-12"><button class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i>Adicionar depoimento</button></div>
        </form>
      </div>
    </div>
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h6 mb-3">Depoimentos (<?= count($testimonials) ?>)</h2>
        <?php if (!$testimonials): ?><p class="text-secondary small mb-0">Nenhum depoimento cadastrado.</p><?php endif; ?>
        <?php foreach ($testimonials as $t): ?>
          <div class="border rounded p-2 mb-2">
            <div class="d-flex justify-content-between align-items-start gap-2">
              <div class="d-flex align-items-center gap-2">
                <?php if (!empty($t['photo_path'])): ?>
                  <img class="avatar" style="width:32px;height:32px" src="<?= e(medias($t['photo_path'])) ?>" alt="<?= e($t['name']) ?>">
                <?php else: ?>
                  <span class="avatar" style="width:32px;height:32px;font-size:.7rem"><?= e(initials($t['name'])) ?></span>
                <?php endif; ?>
                <div>
                  <div class="fw-semibold small"><?= e($t['name']) ?> <?php if ($t['vehicle']): ?><span class="text-secondary">· <?= e($t['vehicle']) ?></span><?php endif; ?></div>
                  <div class="text-warning small"><?= str_repeat('★', (int)$t['rating']) . str_repeat('☆', 5 - (int)$t['rating']) ?></div>
                </div>
              </div>
              <span class="badge text-bg-<?= (int)$t['active'] ? 'success' : 'secondary' ?>"><?= (int)$t['active'] ? 'Ativo' : 'Oculto' ?></span>
            </div>
            <p class="small mb-2 mt-1"><?= nl2br(e($t['message'])) ?></p>
            <div class="d-flex gap-1">
              <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#editT<?= (int)$t['id'] ?>" title="Editar"><i class="bi bi-pencil"></i></button>
              <form method="post" action="<?= e(url('admin/site/depoimentos/' . $t['id'] . '/alternar')) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye<?= (int)$t['active'] ? '-slash' : '' ?>"></i></button></form>
              <form method="post" action="<?= e(url('admin/site/depoimentos/' . $t['id'] . '/excluir')) ?>" onsubmit="return confirm('Remover este depoimento?');"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
            </div>
            <div class="collapse mt-2" id="editT<?= (int)$t['id'] ?>">
              <form method="post" action="<?= e(url('admin/site/depoimentos/' . $t['id'])) ?>" enctype="multipart/form-data" class="row g-2 border rounded p-2 bg-body">
                <?= csrf_field() ?>
                <div class="col-7"><label class="form-label small">Nome</label><input class="form-control form-control-sm" name="name" maxlength="120" value="<?= e($t['name']) ?>" required></div>
                <div class="col-5"><label class="form-label small">Veículo</label><input class="form-control form-control-sm" name="vehicle" maxlength="120" value="<?= e($t['vehicle']) ?>"></div>
                <div class="col-12">
                  <label class="form-label small">Foto do cliente</label>
                  <div class="d-flex align-items-center gap-2">
                    <?php if (!empty($t['photo_path'])): ?>
                      <img class="avatar" style="width:40px;height:40px" src="<?= e(medias($t['photo_path'])) ?>" alt="<?= e($t['name']) ?>">
                    <?php endif; ?>
                    <div class="flex-grow-1">
                      <input class="form-control form-control-sm" type="file" name="photo" accept="image/png,image/jpeg,image/webp">
                      <?php if (!empty($t['photo_path'])): ?>
                        <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="photo_remove" value="1" id="rmT<?= (int)$t['id'] ?>"><label class="form-check-label small text-secondary" for="rmT<?= (int)$t['id'] ?>">Remover foto</label></div>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
                <div class="col-4"><label class="form-label small">Nota</label><select class="form-select form-select-sm" name="rating"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>" <?= (int)$t['rating'] === $i ? 'selected' : '' ?>><?= $i ?> estrela(s)</option><?php endfor; ?></select></div>
                <div class="col-4 d-flex align-items-end"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="active" value="1" <?= (int)$t['active'] ? 'checked' : '' ?>><label class="form-check-label small">Ativo</label></div></div>
                <div class="col-12"><label class="form-label small">Depoimento</label><textarea class="form-control form-control-sm" name="message" rows="2" maxlength="1000" required><?= e($t['message']) ?></textarea></div>
                <div class="col-12 d-flex justify-content-end gap-2"><button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#editT<?= (int)$t['id'] ?>">Cancelar</button><button class="btn btn-sm btn-primary"><i class="bi bi-check-lg me-1"></i>Salvar</button></div>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
