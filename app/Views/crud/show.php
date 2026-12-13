<?php
/** @var array $fields */
/** @var array $record */
/** @var string $route */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1"><?= e($title) ?></h1>
    <p class="text-secondary small mb-0">Registro #<?= (int)$record['id'] ?></p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= e(url($route)) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
    <a href="<?= e(url($route . '/' . $record['id'] . '/editar')) ?>" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Editar</a>
  </div>
</div>
<div class="card border-0 shadow-sm">
  <div class="card-body">
    <div class="row g-3">
      <?php foreach ($fields as $field):
        $value = $record[$field['name']] ?? '';
        if (($field['type'] ?? '') === 'money') $value = money($value);
        elseif (in_array($field['type'] ?? '', ['date'], true)) $value = datebr($value);
        elseif (($field['type'] ?? '') === 'checkbox') $value = $value ? 'Sim' : 'Não';
        elseif (($field['type'] ?? '') === 'select') $value = ($field['options'][$value] ?? $value);
      ?>
        <div class="col-md-<?= (int)($field['col'] ?? 6) ?>">
          <div class="text-secondary small"><?= e($field['label']) ?></div>
          <div class="fw-semibold"><?= $value === '' ? '—' : e($value) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
