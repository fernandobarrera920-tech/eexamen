<?php
include 'db.php';

if (ob_get_length()) ob_clean();

$index = isset($_GET['index']) ? (int)$_GET['index'] : 0;

// Obtener el total
$stmt  = $conexion->query("SELECT COUNT(*) AS total FROM imagenes");
$total = (int)$stmt->fetch()['total'];

if ($total === 0) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['total' => 0, 'imagen' => null]);
    exit();
}

// Normalizar índice
$index = (($index % $total) + $total) % $total;

$stmt = $conexion->prepare("SELECT nombre, ruta FROM imagenes ORDER BY id DESC LIMIT 1 OFFSET :offset");
$stmt->bindValue(':offset', $index, PDO::PARAM_INT);
$stmt->execute();
$imagen = $stmt->fetch();

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'total'  => $total,
    'index'  => $index,
    'imagen' => $imagen
]);
exit();
?>
