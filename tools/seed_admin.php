<?php
declare(strict_types=1);
/* Creador de usuario admin rápido.
   URL: /tools/seed_admin.php
*/
require __DIR__ . '/../db/conexion.php';
$db = getDB();
$db->exec("CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, email VARCHAR(190) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");

$error = '';
$ok = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email && $password) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare('INSERT INTO users (email, password) VALUES (?, ?)');
            $stmt->execute([$email, $hash]);
            $ok = 'Usuario creado: ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        } catch (Throwable $e) {
            $error = 'No se pudo crear el usuario. ¿Existe ya ese email?';
        }
    } else {
        $error = 'Completá email y contraseña';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Crear usuario admin · EFI</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-light">
  <div class="container py-4">
    <h1 class="h4 mb-3">Crear usuario administrador</h1>
    <div class="alert alert-warning">Usá esta herramienta sólo para la configuración inicial y luego eliminá o protegé /tools/.</div>
    <?php if ($ok): ?><div class="alert alert-success"><?php echo $ok; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
    <form method="post" class="card shadow-sm">
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input name="email" type="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Contraseña</label>
          <input name="password" type="password" class="form-control" required>
        </div>
        <button class="btn btn-primary" type="submit">Crear usuario</button>
        <a href="/login.php" class="btn btn-link">Ir al login</a>
      </div>
    </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
