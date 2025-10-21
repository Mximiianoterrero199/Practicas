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

$alias = getenv('MP_ALIAS') ?: 'EFI.ALIAS.MP';
// Rutas para subdirectorio /cliente/
$qrWeb = '../assets/qr/mercadopago.png';
$qrFs  = __DIR__ . '/../assets/qr/mercadopago.png';

$ok = '';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['user_name'] ?? '');
    $concept = trim($_POST['concept'] ?? 'Cuota mensual');
    $amount = (float)($_POST['amount'] ?? 0);
    $method = $_POST['method'] ?? '';
    $details = trim($_POST['details'] ?? '');
    if ($name && $amount > 0 && in_array($method, ['alias','efectivo','qr'], true)) {
        $stmt = $db->prepare('INSERT INTO payments (user_name, concept, amount, method, details) VALUES (?,?,?,?,?)');
        $stmt->execute([$name, $concept, $amount, $method, $details ?: null]);
        $ok = 'Registro realizado. El pago quedará pendiente hasta su confirmación.';
    } else {
        $err = 'Revisá los datos ingresados.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Abonar cuota · EFI</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css?v=20251020">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand" href="../">EFI</a>
    </div>
  </nav>
  <div class="container py-4">
    <h1 class="h4 mb-3 heading-underline">Abonar cuota</h1>
    <?php if ($ok): ?><div class="alert alert-success"><?php echo htmlspecialchars($ok, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-danger"><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>

    <div class="row g-4">
      <div class="col-12 col-lg-7">
        <div class="card shadow-sm">
          <div class="card-body">
            <form method="post">
              <div class="mb-3">
                <label class="form-label">Nombre y apellido del alumno/a</label>
                <input name="user_name" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Concepto</label>
                <input name="concept" class="form-control" value="Cuota mensual">
              </div>
              <div class="mb-3">
                <label class="form-label">Monto (ARS)</label>
                <input name="amount" type="number" step="0.01" min="0" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label d-block">Método de pago</label>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="method" id="mAlias" value="alias" required>
                  <label class="form-check-label" for="mAlias">Alias</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="method" id="mEfe" value="efectivo">
                  <label class="form-check-label" for="mEfe">Efectivo</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="method" id="mQR" value="qr">
                  <label class="form-check-label" for="mQR">QR (Mercado Pago)</label>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">Detalles (ID de transferencia, últimos 4, u observaciones)</label>
                <input name="details" class="form-control" placeholder="Ej: ID 123456, últimos 4: 7890">
              </div>
              <button class="btn btn-primary" type="submit">Registrar pago</button>
            </form>
          </div>
        </div>
      </div>
      <div class="col-12 col-lg-5">
        <div class="card shadow-sm mb-3">
          <div class="card-body">
            <h2 class="h6">Pagar con alias</h2>
            <p class="mb-1">Alias:</p>
            <div class="alert alert-secondary mb-2"><strong><?php echo htmlspecialchars($alias, ENT_QUOTES, 'UTF-8'); ?></strong></div>
            <p class="small text-muted mb-0">Realizá la transferencia y pegá el ID o últimos 4 en Detalles.</p>
          </div>
        </div>
        <div class="card shadow-sm">
          <div class="card-body">
            <h2 class="h6">Pagar con QR (Mercado Pago)</h2>
            <?php if (is_file($qrFs)): ?>
              <img src="<?php echo $qrWeb; ?>" class="img-fluid rounded" alt="QR Mercado Pago">
            <?php else: ?>
              <div class="alert alert-info">Colocá tu imagen de QR en <code>assets/qr/mercadopago.png</code> dentro del proyecto.</div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
