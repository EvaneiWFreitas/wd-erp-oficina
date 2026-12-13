<?php use App\Core\Auth; ?>
<form method="post" action="<?= e(url('login')) ?>" autocomplete="off">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">E-mail</label>
    <div class="input-group">
      <span class="input-group-text bg-body"><i class="bi bi-envelope"></i></span>
      <input class="form-control" type="email" name="email" value="<?= e(old('email')) ?>" required autofocus placeholder="seu@email.com">
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Senha</label>
    <div class="input-group">
      <span class="input-group-text bg-body"><i class="bi bi-lock"></i></span>
      <input class="form-control" type="password" name="password" id="loginPassword" required placeholder="••••••••">
      <button class="btn btn-outline-secondary" type="button" onclick="var p=document.getElementById('loginPassword');p.type=p.type==='password'?'text':'password';"><i class="bi bi-eye"></i></button>
    </div>
  </div>
  <button class="btn btn-primary w-100 py-2"><i class="bi bi-box-arrow-in-right me-1"></i>Entrar no sistema</button>
  <div class="text-center small text-secondary mt-3">
    Acesso restrito à equipe autorizada.<br>Esqueceu a senha? Contate o administrador.
  </div>
</form>
