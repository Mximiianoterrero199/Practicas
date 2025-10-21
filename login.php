<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/db/conexion.php';

$db = getDB();
$db->exec("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, email VARCHAR(190) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email && $password) {
        $stmt = $db->prepare('SELECT id, email, password FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['uid'] = (int)$user['id'];
            $_SESSION['email'] = $user['email'];
            header('Location: /admin/pagos.php');
            exit;
        }
    }
    $error = 'Credenciales inválidas';
}

$flash = '';
if (isset($_GET['created'])) {
    $flash = 'Usuario creado. Iniciá sesión.';
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login · EFI</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=20251020">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary w-100 position-absolute top-0">
    <div class="container">
      <a class="navbar-brand" href="/">EFI</a>
    </div>
  </nav>
  <div class="container" style="margin-top:72px">
    <div class="row justify-content-center">
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <h1 class="h4 mb-3 text-center">Iniciar sesión</h1>
            <?php if ($flash): ?>
            <div class="alert alert-success py-2 mb-3"><?php echo htmlspecialchars($flash, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
            <div class="alert alert-danger py-2 mb-3"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <form method="post" novalidate>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input name="password" type="password" class="form-control" required>
              </div>
              <button class="btn btn-primary w-100" type="submit">Entrar</button>
            </form>
            <hr>
            <form method="post" action="/register.php" class="text-center">
              <a href="/register.php" class="small">Crear usuario</a>
            </form>
          </div>
        </div>
        <div class="text-center mt-3">
          <a href="/" class="text-muted text-decoration-none">← Volver al inicio</a>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
