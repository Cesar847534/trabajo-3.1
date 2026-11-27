
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Paquete turístico</title>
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

        h1 {
            color: #087e8b;
            text-align: center;
        }

        h2 {
            color: #087e8b;
        }

        input, select {
            margin: 8px 0;
            padding: 9px;
        }

        .boton {
            background: #087e8b;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="contenedor">

<h1>Personaliza tu paquete turístico</h1>

<form action="resultados.php" method="POST">

    <h2>Datos del cliente</h2>

    <label>Nombre completo:</label><br>
    <input type="text" name="nombre" required><br>

    <label>Correo electrónico:</label><br>
    <input type="email" name="correo" required>

    <h2>Destinos turísticos</h2>

    <select name="destinos[]" multiple size="7">
        <option value="Cancún">Cancún</option>
        <option value="Puerto Vallarta">Puerto Vallarta</option>
        <option value="Acapulco">Acapulco</option>
        <option value="Los Cabos">Los Cabos</option>
        <option value="Mazatlán">Mazatlán</option>
        <option value="Huatulco">Huatulco</option>
        <option value="Puerto Escondido">Puerto Escondido</option>
    </select>

    <h2>Actividades turísticas</h2>

    <input type="checkbox" name="actividades[]" value="Buceo"> Buceo<br>
    <input type="checkbox" name="actividades[]" value="Paseo en lancha"> Paseo en lancha<br>
    <input type="checkbox" name="actividades[]" value="Visita a zonas arqueológicas"> Visita a zonas arqueológicas<br>
    <input type="checkbox" name="actividades[]" value="Senderismo"> Senderismo<br>
    <input type="checkbox" name="actividades[]" value="Pesca deportiva"> Pesca deportiva<br>
    <input type="checkbox" name="actividades[]" value="Recorrido gastronómico"> Recorrido gastronómico<br>
    <input type="checkbox" name="actividades[]" value="Visita a museos"> Visita a museos<br>

    <h2>Servicios adicionales</h2>

    <input type="checkbox" name="servicios[]" value="Transporte al aeropuerto"> Transporte al aeropuerto<br>
    <input type="checkbox" name="servicios[]" value="Desayuno incluido"> Desayuno incluido<br>
    <input type="checkbox" name="servicios[]" value="Hospedaje de lujo"> Hospedaje de lujo<br>
    <input type="checkbox" name="servicios[]" value="Seguro de viajero"> Seguro de viajero<br>
    <input type="checkbox" name="servicios[]" value="Renta de automóvil"> Renta de automóvil<br>
    <input type="checkbox" name="servicios[]" value="Guía turístico"> Guía turístico<br>

    <br>
    <button type="submit" class="boton">Generar paquete</button>

</form>

</div>

</body>
</html>
