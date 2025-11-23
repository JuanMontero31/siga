<?php
session_start();  // Iniciar la sesión

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];

    // Buscar usuario por correo
    $sql = "SELECT * FROM Usuarios WHERE correo = '$correo'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();

        // Verificar contraseña
        if (password_verify($contraseña, $usuario['contraseña'])) {
            // Inicio de sesión exitoso
            $_SESSION['id_usuario'] = $usuario['id_usuario']; // Guardamos el ID del usuario en la sesión
            $_SESSION['nombre'] = $usuario['nombre']; // Guardamos el nombre del usuario
            header("Location: dashboard.php"); // Redirigir al dashboard
            exit(); // Asegurarnos de que no se ejecute más código después de la redirección
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "No se encontró usuario con ese correo";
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
    <title>Iniciar Sesión</title>
</head>
<body>

    <nav class="navbar">
        <div class="logo">
            <img src="recursos/gota.png" alt="">
        </div>
        <label>SIGA</label>
    </nav>
    <br>

    <center>
    <div class="formulario">
    <h2>Iniciar Sesión</h2>
    
    <?php
    if (isset($error)) {
        echo "<p style='color:red;'>$error</p>"; // Mostrar mensaje de error
    }
    ?>
    
    <form method="POST">
        <h4>Correo:</h4>
        <input type="email" id="correo" name="correo" required><br><br>
        <h4>Contraseña:</h4>
        <input type="password" id="contraseña" name="contraseña" required><br><br>

        <button type="submit">Login</button>
    </form>

    <p>¿No te has registrado? </p><a href="register.php">registrate aqui</a>
    </div>
    </center>
</body>
</html>
