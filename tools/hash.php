<?php
declare(strict_types=1);
/* Simple herramienta web para generar hashes y probar verificación.
   URL: /tools/hash.php */

$input = $_POST['password'] ?? '';
$hash = '';
$verify_result = null;

if ($input !== '') {
    $hash = password_hash($input, PASSWORD_DEFAULT);
}

if (isset($_POST['verify_password'], $_POST['verify_hash'])) {
    $verify_result = password_verify($_POST['verify_password'], $_POST['verify_hash']);
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Generador de Hash · EFI</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-light">
  <div class="container py-4">
    <h1 class="h4 mb-3">Generar y verificar hash de contraseña</h1>

    <div class="row g-4">
      <div class="col-12 col-lg-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <h2 class="h6 mb-3">Generar hash</h2>
            <form method="post">
              <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input name="password" type="text" class="form-control" placeholder="Escribí tu contraseña">
              </div>
              <button class="btn btn-primary" type="submit">Generar</button>
            </form>
            <?php if ($hash): ?>
              <div class="mt-3">
                <label class="form-label">Hash generado</label>
                <textarea class="form-control" rows="2" readonly><?= htmlspecialchars($hash, ENT_QUOTES, 'UTF-8'); ?></textarea>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-6">
        <div class="card shadow-sm">
          <div class="card-body">
            <h2 class="h6 mb-3">Verificar hash</h2>
            <form method="post">
              <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input name="verify_password" type="text" class="form-control" placeholder="Contraseña a verificar">
              </div>
              <div class="mb-3">
                <label class="form-label">Hash</label>
                <textarea name="verify_hash" class="form-control" rows="2" placeholder="Pegá el hash aquí"></textarea>
              </div>
              <button class="btn btn-outline-primary" type="submit">Verificar</button>
            </form>
            <?php if ($verify_result !== null): ?>
              <div class="alert mt-3 <?= $verify_result ? 'alert-success' : 'alert-danger' ?>">
                <?= $verify_result ? 'Coincide ✅' : 'No coincide ❌' ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-4">
      <a href="/login.php" class="text-muted text-decoration-none">← Volver al login</a>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
