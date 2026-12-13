<?php
/** @var array $columns */
/** @var array $result */
/** @var string $route */
/** @var string $q */
/** @var array $filters */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1"><?= e($title) ?></h1>
    <p class="text-secondary small mb-0"><?= number_format($result['total'], 0, ',', '.') ?> registro(s) encontrado(s)</p>
  </div>
  <a href="<?= e(url($route . '/novo')) ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Novo <?= e(strtolower($singular)) ?></a>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <form class="row g-2 mb-3" method="get" action="<?= e(url($route)) ?>">
      <div class="col-md-5">
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Pesquisar...">
        </div>
      </div>
      <?php foreach ($filters as $filter): ?>
        <div class="col-md-3">
          <select class="form-select" name="<?= e($filter['name']) ?>" onchange="this.form.submit()">
            <option value=""><?= e($filter['label']) ?></option>
            <?php foreach ($filter['options'] as $val => $lbl): ?>
              <option value="<?= e($val) ?>" <?= selected($_GET[$filter['name']] ?? '', $val) ?>><?= e($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endforeach; ?>
      <div class="col-md-2 d-flex gap-2">
        <button class="btn btn-outline-primary w-100"><i class="bi bi-funnel"></i><span class="d-none d-lg-inline ms-1">Filtrar</span></button>
        <?php if ($q !== '' || array_filter(array_intersect_key($_GET, array_flip(array_column($filters, 'name'))))): ?>
          <a href="<?= e(url($route)) ?>" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
        <?php endif; ?>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <?php foreach ($columns as $col): ?><th><?= e($col['label']) ?></th><?php endforeach; ?>
            <th class="text-end">Ações</th>
          </tr>
        </thead>
        <tbody>
        <?php if (!$result['rows']): ?>
          <tr><td colspan="<?= count($columns) + 1 ?>" class="text-center text-secondary py-4">Nenhum registro encontrado.</td></tr>
        <?php endif; ?>
        <?php foreach ($result['rows'] as $row): ?>
          <tr>
            <?php foreach ($columns as $col): ?>
              <td><?= isset($col['render']) ? $col['render']($row) : e($row[$col['field']] ?? '—') ?></td>
            <?php endforeach; ?>
            <td class="text-end text-nowrap">
              <a class="btn btn-sm btn-outline-secondary" href="<?= e(url($route . '/' . $row['id'])) ?>" title="Ver"><i class="bi bi-eye"></i></a>
              <a class="btn btn-sm btn-outline-primary" href="<?= e(url($route . '/' . $row['id'] . '/editar')) ?>" title="Editar"><i class="bi bi-pencil"></i></a>
              <form class="d-inline" method="post" action="<?= e(url($route . '/' . $row['id'] . '/excluir')) ?>" onsubmit="return confirm('Confirma a exclusão deste registro? Esta ação não pode ser desfeita.');">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-danger" title="Excluir"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3">
      <div class="small text-secondary">Página <?= (int)$result['page'] ?> de <?= max(1, (int)ceil($result['total'] / $result['per_page'])) ?></div>
      <?= pagination_links((int)$result['page'], (int)$result['total'], (int)$result['per_page'], array_merge($_GET, [])) ?>
    </div>
  </div>
</div>
