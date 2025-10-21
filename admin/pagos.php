<?php
declare(strict_types=1);
session_start();
if (!isset($_SESSION['uid'])) {
  header('Location: /login.php');
  exit;
}
require __DIR__ . '/../db/conexion.php';
$db = getDB();

$db->exec("CREATE TABLE IF NOT EXISTS payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_name VARCHAR(190) NOT NULL,
  concept VARCHAR(190) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  method ENUM('alias','efectivo','qr') NOT NULL,
  details VARCHAR(255) NULL,
  status ENUM('pendiente','aprobado') NOT NULL DEFAULT 'pendiente',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['approve_id'])) {
    $id = (int)$_POST['approve_id'];
    $stmt = $db->prepare('UPDATE payments SET status = "aprobado" WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: /admin/pagos.php?approved=1');
    exit;
}

$approved = isset($_GET['approved']);
$payments = $db->query('SELECT * FROM payments ORDER BY created_at DESC, id DESC')->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pagos · Admin · EFI</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="/">EFI</a>
      <div class="d-flex">
        <span class="navbar-text me-3 small d-none d-md-inline"><?php echo htmlspecialchars($_SESSION['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
        <a class="btn btn-outline-light btn-sm" href="/logout.php">Salir</a>
      </div>
    </div>
  </nav>

  <div class="container py-4">
    <h1 class="h4 mb-3">Pagos registrados</h1>
    <?php if ($approved): ?><div class="alert alert-success">Pago aprobado.</div><?php endif; ?>

    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Alumno/a</th>
            <th>Concepto</th>
            <th>Método</th>
            <th>Monto</th>
            <th>Detalles</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($payments as $p): ?>
          <tr>
            <td><?php echo (int)$p['id']; ?></td>
            <td><?php echo htmlspecialchars($p['user_name'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($p['concept'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><span class="badge text-bg-secondary"><?php echo htmlspecialchars($p['method'], ENT_QUOTES, 'UTF-8'); ?></span></td>
            <td>$<?php echo number_format((float)$p['amount'], 2, ',', '.'); ?></td>
            <td class="small text-muted"><?php echo htmlspecialchars($p['details'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            <td>
              <?php if ($p['status'] === 'aprobado'): ?>
                <span class="badge text-bg-success">Aprobado</span>
              <?php else: ?>
                <span class="badge text-bg-warning">Pendiente</span>
              <?php endif; ?>
            </td>
            <td class="small"><?php echo htmlspecialchars($p['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td>
              <?php if ($p['status'] === 'pendiente'): ?>
              <form method="post" class="d-inline">
                <input type="hidden" name="approve_id" value="<?php echo (int)$p['id']; ?>">
                <button class="btn btn-success btn-sm">Aprobar</button>
              </form>
              <?php else: ?>
                <button class="btn btn-secondary btn-sm" disabled>OK</button>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
  </html>
