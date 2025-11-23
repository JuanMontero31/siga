<?php
session_start();
include 'db.php';

date_default_timezone_set('America/Mexico_City');

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['labels' => [], 'valores' => [], 'total' => 0, 'gasto' => 0]);
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$rango = $_GET['rango'] ?? 'dia';

$labels = [];
$valores = [];
$total = 0;
$gasto = 0;

switch ($rango) {
    case 'dia':
        $hoy = date('Y-m-d');
        $sql = "SELECT d.nombre_dispositivo, SUM(c.total_litros) AS litros, SUM(c.gasto_estimado) AS gasto
                FROM Consumo c
                JOIN Dispositivos d ON c.id_dispositivo = d.id_dispositivo
                WHERE c.fecha = '$hoy' AND d.id_usuario = '$id_usuario'
                GROUP BY d.nombre_dispositivo";
        break;

    case 'semana':
        $inicio_semana = date('Y-m-d', strtotime('monday this week'));
        $sql = "SELECT c.fecha, SUM(c.total_litros) AS litros, SUM(c.gasto_estimado) AS gasto
                FROM Consumo c
                JOIN Dispositivos d ON c.id_dispositivo = d.id_dispositivo
                WHERE c.fecha >= '$inicio_semana' AND d.id_usuario = '$id_usuario'
                GROUP BY c.fecha ORDER BY c.fecha";
        break;

    case 'mes':
        $inicio_mes = date('Y-m-01');
        $sql = "SELECT c.fecha, SUM(c.total_litros) AS litros, SUM(c.gasto_estimado) AS gasto
                FROM Consumo c
                JOIN Dispositivos d ON c.id_dispositivo = d.id_dispositivo
                WHERE c.fecha >= '$inicio_mes' AND d.id_usuario = '$id_usuario'
                GROUP BY c.fecha ORDER BY c.fecha";
        break;

    case 'anio':
        $inicio_anio = date('Y-01-01');
        $sql = "SELECT MONTH(c.fecha) AS mes, SUM(c.total_litros) AS litros, SUM(c.gasto_estimado) AS gasto
                FROM Consumo c
                JOIN Dispositivos d ON c.id_dispositivo = d.id_dispositivo
                WHERE c.fecha >= '$inicio_anio' AND d.id_usuario = '$id_usuario'
                GROUP BY mes ORDER BY mes";
        break;

    default:
        echo json_encode(['labels' => [], 'valores' => [], 'total' => 0, 'gasto' => 0]);
        exit();
}

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if ($rango === 'anio') {
            $labels[] = date("F", mktime(0, 0, 0, $row['mes'], 1));
        } else {
            $labels[] = $row['fecha'] ?? $row['nombre_dispositivo'];
        }
        $litros = floatval($row['litros']);
        $valores[] = $litros;
        $total += $litros;
        $gasto += floatval($row['gasto']);
    }
}

echo json_encode([
    'labels' => $labels,
    'valores' => $valores,
    'total' => round($total, 2),
    'gasto' => round($gasto, 2)
]);
?>
