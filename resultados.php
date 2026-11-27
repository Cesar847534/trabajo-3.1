
<?php

$nombre = htmlspecialchars($_POST["nombre"] ?? "");
$correo = htmlspecialchars($_POST["correo"] ?? "");

$destinos = $_POST["destinos"] ?? [];
$actividades = $_POST["actividades"] ?? [];
$servicios = $_POST["servicios"] ?? [];

$totalDestinos = 0;
$totalActividades = 0;
$totalServicios = 0;

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados del paquete</title>

    <style>
        body {
            font-family: Arial;
            background: #eaf4f4;
            margin: 30px;
        }

        .contenedor {
            background: white;
            max-width: 650px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
        }

        h1, h2 {
            color: #087e8b;
        }

        .volver {
            display: inline-block;
            background: #087e8b;
            color: white;
            padding: 10px;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="contenedor">

<h1>Resumen de tu paquete turístico</h1>

<h2>Datos del cliente</h2>

<p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
<p><strong>Correo:</strong> <?php echo $correo; ?></p>

<h2>Destinos seleccionados</h2>

<ul>
<?php
if (count($destinos) > 0) {
    foreach ($destinos as $destino) {
        echo "<li>" . htmlspecialchars($destino) . "</li>";
        $totalDestinos++;
    }
} else {
    echo "<li>No seleccionaste ningún elemento</li>";
}
?>
</ul>

<p>Total de destinos: <?php echo $totalDestinos; ?></p>

<h2>Actividades seleccionadas</h2>

<ul>
<?php
if (count($actividades) > 0) {
    foreach ($actividades as $actividad) {
        echo "<li>" . htmlspecialchars($actividad) . "</li>";
        $totalActividades++;
    }
} else {
    echo "<li>No seleccionaste ningún elemento</li>";
}
?>
</ul>

<p>Total de actividades: <?php echo $totalActividades; ?></p>

<h2>Servicios adicionales</h2>

<ul>
<?php
if (count($servicios) > 0) {
    foreach ($servicios as $servicio) {
        echo "<li>" . htmlspecialchars($servicio) . "</li>";
        $totalServicios++;
    }
} else {
    echo "<li>No seleccionaste ningún elemento</li>";
}
?>
</ul>

<p>Total de servicios: <?php echo $totalServicios; ?></p>

<h2>Total general</h2>

<p>
<strong>
<?php
echo $totalDestinos + $totalActividades + $totalServicios;
?>
elementos seleccionados.
</strong>
</p>

<a href="index.php" class="volver">Regresar</a>

</div>

</body>
</html>
