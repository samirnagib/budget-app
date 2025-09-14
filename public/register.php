<?php
// public/register.php
require_once __DIR__ . '/../src/bootstrap.php';
if(\Auth::check()) {
  header('Location: dashboard.php'); exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  try {
    \Auth::register($_POST['first_name'], $_POST['last_name'], $_POST['email'], $_POST['password'], $_POST['password_hint']);
    header('Location: login.php?registered=1'); exit;
  } catch (\Exception $e) {
    $error = $e->getMessage();
  }
}
$title = 'Registrar Usuário';
include 'layouts/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h1 class="mb-4">Registrar Conta</h1>
    <?php if($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif ?>
    <form method="post" novalidate>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Nome</label>
          <input type="text" name="first_name" required class="form-control" />
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Sobrenome</label>
          <input type="text" name="last_name" required class="form-control" />
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">E-mail</label>
        <input type="email" name="email" required class="form-control" />
      </div>
      <div class="mb-3">
        <label class="form-label">Senha</label>
        <input type="password" name="password" required class="form-control" />
      </div>
      <div class="mb-3">
        <label class="form-label">Dica de Senha</label>
        <input type="text" name="password_hint" class="form-control" />
      </div>
      <button class="btn btn-success">Registrar</button>
    </form>
  </div>
</div>
<?php include 'layouts/footer.php'; ?>