<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: formulario.php");
    exit;
}

$nombre = htmlspecialchars($_POST["nombre"] ?? "");
$edad = htmlspecialchars($_POST["edad"] ?? "");
$grupo = htmlspecialchars($_POST["grupo"] ?? "");
$residuo = htmlspecialchars($_POST["residuo"] ?? "");
$separa = htmlspecialchars($_POST["separa"] ?? "");
$accion = htmlspecialchars($_POST["accion"] ?? "");
$compromiso = htmlspecialchars($_POST["compromiso"] ?? "");
$comentario = htmlspecialchars($_POST["comentario"] ?? "");
$botellas = (int)($_POST["botellas"] ?? 0);
$mes = $botellas * 4;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del compromiso</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>¡Gracias por participar!</h1>
    <main>
        <p>Hola, <b><?php echo $nombre; ?></b>. Tu compromiso quedó registrado.</p>
        <p><b>Edad:</b> <?php echo $edad; ?></p>
        <p><b>Grupo:</b> <?php echo $grupo; ?></p>
        <p><b>Residuo que generas más:</b> <?php echo $residuo; ?></p>
        <p><b>¿Separas tus residuos?:</b> <?php echo $separa; ?></p>
        <p><b>Acción que realizas:</b> <?php echo $accion; ?></p>
        <p><b>Tu compromiso:</b> <?php echo $compromiso; ?></p>
        <p><b>Comentario o propuesta:</b> <?php echo $comentario; ?></p>
        <h2>Resultado del reto</h2>
        <p>Si evitas usar <?php echo $botellas; ?> botellas por semana, en cuatro semanas podrías evitar aproximadamente <?php echo $mes; ?> botellas.</p>
        <p>¡Cada acción cuenta para cuidar nuestro entorno!</p>
    </main>
    <p><a href="formulario.php">Regresar al formulario</a></p>
    <p><a href="index.html">Volver al inicio</a></p>
</body>
</html>
