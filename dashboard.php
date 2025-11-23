<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$sql_user = "SELECT nombre FROM Usuarios WHERE id_usuario = '$id_usuario'";
$result_user = $conn->query($sql_user);
$nombre_usuario = $result_user->fetch_assoc()['nombre'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos/estilos_dashboard.css">
    <title>Dashboard de Consumo</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h1 { margin-bottom: 10px; }
        #selector { margin-bottom: 20px; }
    </style>
</head>

    <body>

        <nav class="navbar">
            <div class="logo">
                <img src="recursos/gota.png" alt="">
            </div>
            <label>SIGA</label>
            <button class="menu-toggle" id="menu-toggle">&#9776;</button>
            <ul class="nav-links" id="nav-links">
                <li><img src="recursos/grifo.png" alt=""><a href="consumos.php">Consumos</a></li>
                <li><img src="recursos/settings.png" alt=""><a href="configuraciones.php">Configuración</a></li>
            </ul>
        </nav>

        <div class="titulo">
            <img src="recursos/casa.png" alt="">
            <h1>Bienvenido <?php echo htmlspecialchars($nombre_usuario); ?></h1>
        </div>

        <center>
            <div id="filtros" style="margin-bottom: 20px;">
                <a href="#" class="filtro-btn" data-rango="dia">Día</a>
                <a href="#" class="filtro-btn" data-rango="semana">Semana</a>
                <a href="#" class="filtro-btn" data-rango="mes">Mes</a>
                <a href="#" class="filtro-btn" data-rango="anio">Año</a>
            </div>
        </center>

        <br><br>
        <canvas id="grafica" width="300" height="200"></canvas>

        <div id="total">0 litros</div>
        <br>
        <div id="gasto">$0.00</div>


    <script>
    let rangoActual = 'dia';

    function cargarGrafica() {
        fetch("datos_grafica.php?rango=" + rangoActual)
            .then(response => response.json())
            .then(data => {
                const ctx = document.getElementById("grafica").getContext("2d");

                if (window.miGrafica) {
                    window.miGrafica.destroy();
                }

                window.miGrafica = new Chart(ctx, {
                    type: "bar",
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: "Litros",
                            data: data.valores,
                            backgroundColor: "#4696E6",
                            barThickness: 100
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });

                document.getElementById("total").textContent = data.total + " litros";
                document.getElementById("gasto").textContent = "$" + data.gasto.toFixed(2);
            });
    }

    document.querySelectorAll(".filtro-btn").forEach(btn => {
        btn.addEventListener("click", function(e) {
            e.preventDefault();
            rangoActual = this.dataset.rango;

            document.querySelectorAll(".filtro-btn").forEach(b => b.classList.remove("activo"));
            this.classList.add("activo");

            cargarGrafica();
        });
    });

    window.onload = () => {
        document.querySelector('.filtro-btn[data-rango="dia"]').classList.add("activo");
        cargarGrafica();
    };

    document.getElementById("menu-toggle").addEventListener("click", function () {
        document.getElementById("nav-links").classList.toggle("show");
    });
    </script>

    </body>
</html>
