<?php
/** @var array $fields */
/** @var ?array $record */
/** @var string $route */
/** @var array $photos */
/** @var string $photoRoute */
require ROOT_PATH . '/app/Views/crud/form.php';
?>
<?php if ($record): ?>
  <div class="card border-0 shadow-sm mt-3">
    <div class="card-body">
      <?php require ROOT_PATH . '/app/Views/vehicles/_photos.php'; ?>
    </div>
  </div>
<?php endif; ?>
