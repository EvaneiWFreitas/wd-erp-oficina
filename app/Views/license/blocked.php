<?php
use App\Core\Auth;
$whats = preg_replace('/\D/', '', setting('shop_whatsapp', ''));
$contactEmail = setting('shop_email', '');
$contactPhone = setting('shop_phone', '');
?>
<div class="alert alert-danger d-flex gap-2">
  <i class="bi bi-exclamation-octagon-fill fs-4"></i>
  <div>
    <strong>Licença vencida ou inválida.</strong><br>
    <span class="small"><?= e($status['reason'] ?: 'É necessário ativar uma licença válida para acessar o sistema.') ?></span>
    <?php if (!empty($status['expires_at'])): ?><br><span class="small">Vencimento: <strong><?= e(datetimebr($status['expires_at'])) ?></strong></span><?php endif; ?>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-6">
    <div class="p-3 rounded border h-100">
      <div class="text-secondary small mb-1">Código da instalação</div>
      <div class="input-group">
        <input class="form-control font-monospace" id="installCode" value="<?= e($installId) ?>" readonly>
        <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard&&navigator.clipboard.writeText(document.getElementById('installCode').value);this.querySelector('i').className='bi bi-check2'"><i class="bi bi-clipboard"></i></button>
      </div>
      <div class="form-text">Informe este código ao administrador do sistema para receber a chave de ativação.</div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="p-3 rounded border h-100">
      <div class="text-secondary small mb-1">Suporte e contato</div>
      <?php if ($whats): ?><div class="mb-1"><i class="bi bi-whatsapp me-1 text-success"></i><a href="https://wa.me/55<?= e($whats) ?>" target="_blank" rel="noopener"><?= e(setting('shop_whatsapp')) ?></a></div><?php endif; ?>
      <?php if ($contactPhone): ?><div class="mb-1"><i class="bi bi-telephone me-1"></i><?= e($contactPhone) ?></div><?php endif; ?>
      <?php if ($contactEmail): ?><div class="mb-1"><i class="bi bi-envelope me-1"></i><a href="mailto:<?= e($contactEmail) ?>"><?= e($contactEmail) ?></a></div><?php endif; ?>
      <?php if (!$whats && !$contactPhone && !$contactEmail): ?><div class="small text-secondary">Contate o administrador do sistema.</div><?php endif; ?>
    </div>
  </div>
</div>

<?php if ($isAdmin): ?>
  <hr class="my-4">
  <h2 class="h6 mb-3"><i class="bi bi-key me-1"></i>Ativar licença</h2>
  <form method="post" action="<?= e(url('licenca/ativar')) ?>">
    <?= csrf_field() ?>
    <textarea class="form-control font-monospace mb-2" name="license_key" rows="3" placeholder="Cole aqui a chave de ativação (WDK1....)" required></textarea>
    <div class="d-flex gap-2">
      <button class="btn btn-primary"><i class="bi bi-shield-check me-1"></i>Validar licença</button>
      <a href="<?= e(url('admin/licenca')) ?>" class="btn btn-outline-secondary">Painel de licenças</a>
    </div>
  </form>
  <p class="small text-secondary mt-2 mb-0">A validação é feita no servidor com assinatura HMAC-SHA256. Os dados cadastrados estão preservados.</p>
<?php else: ?>
  <hr class="my-4">
  <p class="small text-secondary mb-2">Para ativar a licença, entre com o usuário <strong>administrador principal</strong>.</p>
  <div class="d-flex gap-2">
    <?php if (Auth::check()): ?>
      <form method="post" action="<?= e(url('logout')) ?>"><?= csrf_field() ?><button class="btn btn-outline-secondary"><i class="bi bi-box-arrow-right me-1"></i>Sair</button></form>
    <?php else: ?>
      <a href="<?= e(url('login')) ?>" class="btn btn-primary"><i class="bi bi-box-arrow-in-right me-1"></i>Entrar</a>
    <?php endif; ?>
    <a href="<?= e(url('')) ?>" class="btn btn-outline-secondary">Ir ao site</a>
  </div>
<?php endif; ?>
