<?php
declare(strict_types=1);
/* Herramienta simple para generar hash desde CLI o via navegador.
   CLI: php tools/hash_cli.php TU_CONTRASENA
   Web: /tools/hash_cli.php?password=TU_CONTRASENA */

$pwd = '';
if (PHP_SAPI === 'cli') {
    $pwd = $argv[1] ?? '';
    if ($pwd === '') {
        fwrite(STDERR, "Uso: php tools/hash_cli.php TU_CONTRASENA\n");
        exit(1);
    }
    echo password_hash($pwd, PASSWORD_DEFAULT) . "\n";
    exit(0);
}

$pwd = $_GET['password'] ?? '';
header('Content-Type: application/json');
if ($pwd === '') {
    echo json_encode(['ok' => false, 'error' => 'Falta parametro password']);
    exit;
}
echo json_encode(['ok' => true, 'hash' => password_hash($pwd, PASSWORD_DEFAULT)]);
