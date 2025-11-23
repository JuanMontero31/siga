<?php
include 'db.php';  // Asegúrate de que la ruta a db.php sea correcta

// Obtener datos del POST
$id_dispositivo = isset($_POST['id_dispositivo']) ? intval($_POST['id_dispositivo']) : 0;
$litros = isset($_POST['litros']) ? floatval($_POST['litros']) : 0;

// Validar que vengan datos válidos
if ($id_dispositivo > 0 && $litros > 0) {
    $stmt = $conn->prepare("INSERT INTO Lecturas_Flujo (id_dispositivo, litros) VALUES (?, ?)");
    $stmt->bind_param("id", $id_dispositivo, $litros);

    if ($stmt->execute()) {
        echo "Lectura registrada";
    } else {
        echo "Error al registrar: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Datos inválidos";
}

$conn->close();
?>
