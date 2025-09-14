<?php
// public/login.php
require_once __DIR__ . '/../src/bootstrap.php';
if(\Auth::check()) {
  header('Location: dashboard.php'); exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  try {
    \Auth::attempt($_POST['email'], $_POST['password']);
    header('Location: dashboard.php'); exit;
  } catch (\Exception $e) {
    $error = $e->getMessage();
  }
}
$title = 'Login';
include 'layouts/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h1 class="mb-4">Login</h1>
    <?php if($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif ?>
    <form method="post" novalidate>
      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" required class="form-control" />
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Senha</label>
        <input type="password" id="password" name="password" required class="form-control" />
      </div>
      <button class="btn btn-primary">Entrar</button>
      <a href="forgot.php" class="btn btn-link">Esqueci minha senha</a>
    </form>
  </div>
</div>
<?php include 'layouts/footer.php'; ?>