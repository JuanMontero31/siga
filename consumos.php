<?php
session_start();
include 'db.php';

// Establecer zona horaria correcta
date_default_timezone_set('America/Mexico_City');

// Verificar sesión activa
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$fecha_hoy = date('Y-m-d'); // Fecha real de hoy en México

// Obtener dispositivos del usuario
$sql_dispositivos = "SELECT id_dispositivo, nombre_dispositivo FROM Dispositivos WHERE id_usuario = '$id_usuario'";
$result_dispositivos = $conn->query($sql_dispositivos);

// Procesar consumos diarios por dispositivo
if ($result_dispositivos && $result_dispositivos->num_rows > 0) {
    while ($row_disp = $result_dispositivos->fetch_assoc()) {
        $id_dispositivo = $row_disp['id_dispositivo'];

        // Sumar litros registrados hoy
        $sql_litros = "SELECT SUM(litros) AS total_litros 
                       FROM Lecturas_Flujo 
                       WHERE id_dispositivo = '$id_dispositivo' AND DATE(timestamp) = '$fecha_hoy'";
        $result_litros = $conn->query($sql_litros);
        $total_litros = 0;

        if ($result_litros && $result_litros->num_rows > 0) {
            $row_litros = $result_litros->fetch_assoc();
            $total_litros = $row_litros['total_litros'] ?? 0;
        }

        // Obtener tarifa más reciente
        $sql_tarifa = "SELECT precio_por_litro 
                       FROM Tarifas 
                       WHERE id_usuario = '$id_usuario' 
                       ORDER BY fecha_actualizacion DESC LIMIT 1";
        $result_tarifa = $conn->query($sql_tarifa);
        $precio_por_litro = 0;

        if ($result_tarifa && $result_tarifa->num_rows > 0) {
            $row_tarifa = $result_tarifa->fetch_assoc();
            $precio_por_litro = $row_tarifa['precio_por_litro'];
        }

        // Calcular gasto
        $gasto_estimado = round($total_litros * $precio_por_litro, 2);

        // Verificar si ya se registró consumo hoy
        $sql_verifica = "SELECT id_consumo 
                         FROM Consumo 
                         WHERE id_dispositivo = '$id_dispositivo' AND fecha = '$fecha_hoy'";
        $result_verifica = $conn->query($sql_verifica);

        if ($result_verifica && $result_verifica->num_rows == 0) {
    // Insertar nuevo registro
    $sql_insert = "INSERT INTO Consumo 
                   (id_dispositivo, fecha, total_litros, precio_por_litro, gasto_estimado)
                   VALUES ('$id_dispositivo', '$fecha_hoy', '$total_litros', '$precio_por_litro', '$gasto_estimado')";
    $conn->query($sql_insert);
} else {
    // Actualizar el registro existente
    $sql_update = "UPDATE Consumo 
                   SET total_litros = '$total_litros',
                       precio_por_litro = '$precio_por_litro',
                       gasto_estimado = '$gasto_estimado'
                   WHERE id_dispositivo = '$id_dispositivo' AND fecha = '$fecha_hoy'";
    $conn->query($sql_update);
}

    }
}

// Obtener todos los consumos históricos del usuario
$sql_consumos = "SELECT c.id_consumo, c.fecha, c.total_litros, c.precio_por_litro, c.gasto_estimado, d.nombre_dispositivo
                 FROM Consumo c
                 INNER JOIN Dispositivos d ON c.id_dispositivo = d.id_dispositivo
                 WHERE d.id_usuario = '$id_usuario'
                 ORDER BY c.fecha DESC";

$result_consumos = $conn->query($sql_consumos);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos/estilos_consumos.css">
    <title>Consumos</title>
</head>
<body>

    <nav class="navbar">
        <div class="logo">
            <img src="recursos/gota.png" alt="">
        </div>
        <label>SIGA</label>
        <button class="menu-toggle" id="menu-toggle">&#9776;</button>
        <ul class="nav-links" id="nav-links">
            <li><img src="recursos/casa.png" alt=""><a href="dashboard.php">Dashboard</a></li>
            <li><img src="recursos/settings.png" alt=""><a href="configuraciones.php">Configuración</a></li>
        </ul>
    </nav>

    <div class="titulo">
        <img src="recursos/settings.png" alt="">
    <h2>Consumos Registrados</h2>
    </div>

    <br><br>
    <center>
    <div class="tabla-scroll">
        <table>
            <thead>
                <tr>
                    <th>Dispositivo</th>
                    <th>Fecha</th>
                    <th>Litros</th>
                    <th>Tarifa</th>
                    <th>Gasto</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($result_consumos && $result_consumos->num_rows > 0) {
                while ($row = $result_consumos->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['nombre_dispositivo']) . "</td>";
                    echo "<td>" . $row['fecha'] . "</td>";
                    echo "<td>" . number_format($row['total_litros'], 2) . "</td>";
                    echo "<td>$" . number_format($row['precio_por_litro'], 2) . "</td>";
                    echo "<td>$" . number_format($row['gasto_estimado'], 2) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No se encontraron consumos registrados.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
    </center>

    <script>
        document.getElementById("menu-toggle").addEventListener("click", function () {
            document.getElementById("nav-links").classList.toggle("show");
        });
    </script>

</body>
</html>

<?php
$conn->close();
?>
