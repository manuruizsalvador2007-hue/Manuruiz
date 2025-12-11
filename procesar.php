<?php
$nombre = isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : 'Cliente';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensaje Enviado - Tienda Navidad</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="mensaje-container">
        <div class="tarjeta-mensaje exito">
            <div style="font-size: 50px;">🎄</div>
            
            <h1>¡Mensaje Recibido!</h1>
            
            <p>Muchas gracias, <strong><?php echo $nombre; ?></strong>.</p>
            <p>Hemos registrado tu consulta correctamente.</p>
            
            <a href="index.html" class="btn-volver">Volver al Inicio</a>
        </div>
    </div>

</body>
</html>