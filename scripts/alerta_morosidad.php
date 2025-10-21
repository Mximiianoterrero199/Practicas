<?php
declare(strict_types=1);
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

$stmt = $db->query("SELECT * FROM payments WHERE status='pendiente' AND created_at < (NOW() - INTERVAL 30 DAY) ORDER BY created_at ASC");
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Alerta de morosidad · EFI</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4">
    <h1 class="h4 mb-3">Pagos pendientes (+30 días)</h1>
    <?php if (!$rows): ?>
      <div class="alert alert-success">No hay registros pendientes mayores a 30 días. ¡Todo al día!</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-sm align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Alumno/a</th>
              <th>Concepto</th>
              <th>Monto</th>
              <th>Método</th>
              <th>Fecha</th>
              <th>Detalles</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
            <tr>
              <td><?php echo (int)$r['id']; ?></td>
              <td><?php echo htmlspecialchars($r['user_name'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($r['concept'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td>$<?php echo number_format((float)$r['amount'], 2, ',', '.'); ?></td>
              <td><span class="badge text-bg-secondary"><?php echo htmlspecialchars($r['method'], ENT_QUOTES, 'UTF-8'); ?></span></td>
              <td class="small"><?php echo htmlspecialchars($r['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="small text-muted"><?php echo htmlspecialchars($r['details'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
