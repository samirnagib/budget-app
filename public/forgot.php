<?php
// public/forgot.php
require_once __DIR__ . '/../src/bootstrap.php';
$error = $success = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  try {
    \Auth::sendResetLink($_POST['email']);
    $success = 'Se e-mail cadastrado, um link de redefinição foi enviado.';
  } catch (\Exception $e) {
    $error = $e->getMessage();
  }
}
$title = 'Esqueci Minha Senha';
include 'layouts/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h1 class="mb-4">Recuperar Senha</h1>
    <?php if($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif ?>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">E-mail</label>
        <input type="email" name="email" required class="form-control" />
      </div>
      <button class="btn btn-primary">Enviar Link</button>
    </form>
  </div>
</div>
<?php include 'layouts/footer.php'; ?>
```

---

## 6. public/reset.php  
```php
<?php
// public/reset.php
require_once __DIR__ . '/../src/bootstrap.php';
$error = $success = '';
$token = $_GET['token'] ?? '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  try {
    \Auth::resetPassword($_POST['token'], $_POST['password']);
    $success = 'Senha redefinida com sucesso. Faça login.';
  } catch (\Exception $e) {
    $error = $e->getMessage();
  }
}
$title = 'Redefinir Senha';
include 'layouts/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h1 class="mb-4">Redefinir Senha</h1>
    <?php if($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php elseif($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php else: ?>
      <form method="post">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>" />
        <div class="mb-3">
          <label class="form-label">Nova Senha</label>
          <input type="password" name="password" required class="form-control" />
        </div>
        <button class="btn btn-success">Redefinir</button>
      </form>
    <?php endif ?>
  </div>
</div>
<?php include 'layouts/footer.php'; ?>