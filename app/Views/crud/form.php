<?php
/** @var array $fields */
/** @var ?array $record */
/** @var string $route */
$action = $record ? url($route . '/' . $record['id']) : url($route);
$hasFile = (bool)array_filter($fields, fn($f) => ($f['type'] ?? '') === 'file');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1"><?= e($title) ?></h1>
    <nav aria-label="breadcrumb"><ol class="breadcrumb mb-0 small">
      <li class="breadcrumb-item"><a href="<?= e(url($route)) ?>"><?= e($title) ?></a></li>
      <li class="breadcrumb-item active"><?= $record ? 'Editar' : 'Novo' ?></li>
    </ol></nav>
  </div>
  <a href="<?= e(url($route)) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<form method="post" action="<?= e($action) ?>" class="card border-0 shadow-sm"<?= $hasFile ? ' enctype="multipart/form-data"' : '' ?>>
  <div class="card-body">
    <?= csrf_field() ?>
    <?php if ($record): ?>
      <div class="alert alert-light border small mb-4">Código interno #<?= (int)$record['id'] ?><?= isset($record['created_at']) ? ' — criado em ' . e(datetimebr($record['created_at'])) : '' ?></div>
    <?php endif; ?>
    <div class="row g-3">
      <?php foreach ($fields as $field):
        $name = $field['name'];
        $type = $field['type'] ?? 'text';
        $col = $field['col'] ?? 6;
        $required = !empty($field['required']);
        $value = old($name, $record[$name] ?? ($field['default'] ?? ''));
        if ($type === 'password') $value = '';
        if ($type === 'money' && $value !== '' && $value !== null) $value = number_format((float)$value, 2, ',', '.');
      ?>
        <div class="col-md-<?= (int)$col ?>">
          <label class="form-label"><?= e($field['label']) ?><?= $required ? ' <span class="text-danger">*</span>' : '' ?></label>
          <?php if ($type === 'select'): ?>
            <select class="form-select" name="<?= e($name) ?>" <?= $required ? 'required' : '' ?> <?= !empty($field['onchange']) ? 'onchange="' . $field['onchange'] . '"' : '' ?>>
              <option value="">— Selecione —</option>
              <?php foreach (($field['options'] ?? []) as $val => $lbl): ?>
                <option value="<?= e($val) ?>" <?= selected($value, $val) ?>><?= e($lbl) ?></option>
              <?php endforeach; ?>
            </select>
          <?php elseif ($type === 'textarea'): ?>
            <textarea class="form-control" name="<?= e($name) ?>" rows="<?= (int)($field['rows'] ?? 3) ?>" <?= $required ? 'required' : '' ?> placeholder="<?= e($field['placeholder'] ?? '') ?>"><?= e($value) ?></textarea>
          <?php elseif ($type === 'checkbox'): ?>
            <div class="form-check form-switch mt-2">
              <input class="form-check-input" type="checkbox" role="switch" name="<?= e($name) ?>" id="f_<?= e($name) ?>" value="1" <?= checked(old($name, $record[$name] ?? ($field['default'] ?? 0))) ?>>
              <label class="form-check-label" for="f_<?= e($name) ?>"><?= e($field['help'] ?? 'Sim') ?></label>
            </div>
          <?php elseif ($type === 'password'): ?>
            <input class="form-control" type="password" name="<?= e($name) ?>" autocomplete="new-password" <?= $required ? 'required' : '' ?> placeholder="<?= e($field['placeholder'] ?? '') ?>">
          <?php elseif ($type === 'file'): ?>
            <?php $currentPath = $record[$name] ?? ''; ?>
            <div class="d-flex align-items-center gap-3">
              <?php if ($currentPath): ?>
                <img class="rounded border" style="width:56px;height:56px;object-fit:cover" src="<?= e(medias($currentPath)) ?>" alt="Imagem atual">
              <?php else: ?>
                <span class="rounded border d-grid place-items-center text-secondary" style="width:56px;height:56px;display:grid;place-items:center"><i class="bi bi-image fs-4"></i></span>
              <?php endif; ?>
              <div class="flex-grow-1">
                <input class="form-control" type="file" name="<?= e($name) ?>" accept="<?= e($field['accept'] ?? 'image/png,image/jpeg,image/webp') ?>">
                <?php if ($currentPath): ?>
                  <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="<?= e($name) ?>_remove" value="1" id="rm_<?= e($name) ?>"><label class="form-check-label small text-secondary" for="rm_<?= e($name) ?>">Remover imagem</label></div>
                <?php endif; ?>
              </div>
            </div>
          <?php else: ?>
            <input class="form-control" type="<?= e($type === 'money' ? 'text' : $type) ?>" <?= $type === 'money' ? 'inputmode="decimal" data-money="1" placeholder="0,00"' : '' ?> name="<?= e($name) ?>" value="<?= e($value) ?>" <?= $required ? 'required' : '' ?> <?= isset($field['step']) ? 'step="' . e($field['step']) . '"' : '' ?> <?= isset($field['placeholder']) ? 'placeholder="' . e($field['placeholder']) . '"' : '' ?> <?= !empty($field['readonly']) ? 'readonly' : '' ?> <?= isset($field['maxlength']) ? 'maxlength="' . (int)$field['maxlength'] . '"' : '' ?>>
          <?php endif; ?>
          <?php if (!empty($field['help']) && $type !== 'checkbox'): ?><div class="form-text"><?= e($field['help']) ?></div><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="card-footer bg-body d-flex gap-2 justify-content-end py-3">
    <a href="<?= e(url($route)) ?>" class="btn btn-outline-secondary">Cancelar</a>
    <button class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Salvar</button>
  </div>
</form>
