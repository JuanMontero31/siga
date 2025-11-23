<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$mensaje = "";

// Registrar dispositivo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre_dispositivo'])) {
    $nombre = $_POST['nombre_dispositivo'];

    $stmt = $conn->prepare("INSERT INTO Dispositivos (id_usuario, nombre_dispositivo) VALUES (?, ?)");
    $stmt->bind_param("is", $id_usuario, $nombre);
    
    if ($stmt->execute()) {
        $mensaje = "✅ Dispositivo registrado correctamente (ID: " . $conn->insert_id . ")";
    } else {
        $mensaje = "❌ Error al registrar dispositivo: " . $stmt->error;
    }
    $stmt->close();
}

// Registrar o actualizar tarifa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['precio_por_litro'])) {
    $precio = $_POST['precio_por_litro'];

    // Verificar si ya hay tarifa registrada
    $check = $conn->prepare("SELECT * FROM Tarifas WHERE id_usuario = ?");
    $check->bind_param("i", $id_usuario);
    $check->execute();
    $resultado = $check->get_result();

    if ($resultado->num_rows > 0) {
        // Ya existe, actualizar
        $stmt = $conn->prepare("UPDATE Tarifas SET precio_por_litro = ?, fecha_actualizacion = NOW() WHERE id_usuario = ?");
        $stmt->bind_param("di", $precio, $id_usuario);
        $stmt->execute();
        $mensaje .= "<br>✅ Tarifa actualizada correctamente.";
    } else {
        // Insertar nueva tarifa
        $stmt = $conn->prepare("INSERT INTO Tarifas (id_usuario, precio_por_litro) VALUES (?, ?)");
        $stmt->bind_param("id", $id_usuario, $precio);
        $stmt->execute();
        $mensaje .= "<br>✅ Tarifa registrada correctamente.";
    }
    $check->close();
    $stmt->close();
}

// Obtener lista de dispositivos del usuario
$dispositivos = $conn->query("SELECT * FROM Dispositivos WHERE id_usuario = $id_usuario");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos/estilos_conf.css">
    <title>Configuracion</title>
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
            <li><img src="recursos/grifo.png" alt=""><a href="consumos.php">Consumos</a></li>
        </ul>
    </nav>
    
    <div class="titulo">
        <img src="recursos/settings.png" alt="">
        <h2>Configuración</h2>
    </div>

    <?php if ($mensaje) echo "<p>$mensaje</p>"; ?>

    <div class="formulario">
        <br>
        <h3>Registrar un Dispositivo</h3>
        <form method="POST">
            <input type="text" name="nombre_dispositivo" placeholder="Nombre" required><br><br>
            <button type="submit">Agregar</button>
        </form><br><br>

        <h3>Establecer Tarifa</h3>
        <form method="POST">
            <input type="number" step="0.0001" name="precio_por_litro" placeholder="Precio por litro" required><br><br>
            <button type="submit">Guardar</button>
        </form>
    </div>

    <div class="tabla">
        <center>
            <br>
            <h3>Mis Dispositivos</h3>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre del Dispositivo</th>
                        <th>Fecha de Activación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $dispositivos->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id_dispositivo'] ?></td>
                            <td><?= $row['nombre_dispositivo'] ?></td>
                            <td><?= date('d-m-Y', strtotime($row['fecha_activacion'])) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </center>
    </div>

    <script>
        document.getElementById("menu-toggle").addEventListener("click", function () {
            document.getElementById("nav-links").classList.toggle("show");
        });
    </script>

</body>
</html>
