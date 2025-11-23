<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contraseña = password_hash($_POST['contraseña'], PASSWORD_DEFAULT);
    $fecha_registro = date("Y-m-d H:i:s");

    // Insertar en la base de datos
    $sql = "INSERT INTO Usuarios (nombre, correo, contraseña, fecha_registro) 
            VALUES ('$nombre', '$correo', '$contraseña', '$fecha_registro')";

    if ($conn->query($sql) === TRUE) {
        echo "Nuevo registro exitoso";
         echo "<script>
                    alert('Registro Exitoso');
                    window.location.href = 'dashboard.php';  // Volver al formulario
                  </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos/estilos_login.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img src="recursos/gota.png" alt="">
        </div>
        <label>SIGA</label>
        <button class="menu-toggle" id="menu-toggle">&#9776;</button>
    </nav>
    <br>

    <center>
    <div class="formulario">
    <h2>Registrarse</h2>
    <form method="POST">
        <h4 for="nombre">Nombre:</h4>
        <input type="text" id="nombre" name="nombre" required><br><br>

        <h4 for="correo">Correo:</h4>
        <input type="email" id="correo" name="correo" required><br><br>

        <h4 for="contraseña">Contraseña:</h4>
        <input type="password" id="contraseña" name="contraseña" required><br><br>

        <button type="submit">Registrarse</button>
    </form>
    </div>
    </center>
</body>
</html>
