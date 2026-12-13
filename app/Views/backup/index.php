<?php
/** @var array $backups */
/** @var string $directory */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Backup</h1>
    <p class="text-secondary small mb-0">Cópias de segurança completas do banco de dados.</p>
  </div>
  <form method="post" action="<?= e(url('admin/backup')) ?>" onsubmit="return confirm('Gerar um novo backup agora?');">
    <?= csrf_field() ?>
    <button class="btn btn-primary"><i class="bi bi-database-add me-1"></i>Gerar backup agora</button>
  </form>
</div>

<div class="alert alert-secondary small">
  <i class="bi bi-folder me-1"></i>Pasta: <code><?= e($directory) ?></code>
  · Backup automático: <strong><?= setting('backup_auto', '0') === '1' ? 'ativo' : 'inativo' ?></strong>
  · Retenção: <?= (int)setting('backup_retention', 30) ?> arquivo(s)
  · <a href="<?= e(url('admin/configuracoes')) ?>">alterar</a>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Arquivo</th><th>Tamanho</th><th>Gerado por</th><th>Data</th><th class="text-end">Ações</th></tr></thead>
        <tbody>
        <?php if (!$backups): ?><tr><td colspan="5" class="text-center text-secondary py-4">Nenhum backup gerado ainda.</td></tr><?php endif; ?>
        <?php foreach ($backups as $b): ?>
          <tr>
            <td class="fw-semibold small"><?= e($b['filename']) ?></td>
            <td class="small"><?= number_format($b['size_bytes'] / 1024, 1, ',', '.') ?> KB</td>
            <td class="small"><?= e($b['user_name'] ?: '—') ?></td>
            <td class="small"><?= e(datetimebr($b['created_at'])) ?></td>
            <td class="text-end">
              <div class="d-flex justify-content-end gap-1">
                <a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/backup/' . $b['id'] . '/baixar')) ?>"><i class="bi bi-download"></i></a>
                <form method="post" action="<?= e(url('admin/backup/' . $b['id'] . '/restaurar')) ?>" onsubmit="return confirm('Restaurar este backup? Os dados atuais serão substituídos. Esta ação é irreversível.');"><?= csrf_field() ?><button class="btn btn-sm btn-outline-warning" title="Restaurar"><i class="bi bi-arrow-counterclockwise"></i></button></form>
                <form method="post" action="<?= e(url('admin/backup/' . $b['id'] . '/excluir')) ?>" onsubmit="return confirm('Excluir este arquivo de backup?');"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
