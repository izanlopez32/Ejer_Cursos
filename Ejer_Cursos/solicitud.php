<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Solicitud</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
session_start();
    $token = uniqid();
    $_SESSION['token'] = $token;
echo "<div id='solicitudes'><h2>Creacion de solicitud</h2>";
echo "<br><br><form action='procesar_solicitud.php?id={$_GET["id"]}' method='post'>
<p>DNI&nbsp;&nbsp;&nbsp; <input type='text' name='dni'></p><br>
<p>Correo&nbsp;&nbsp;&nbsp; <input type='text' name='correo'></p><br>
<p>Password&nbsp;&nbsp;&nbsp; <input type='text' name='password'></p><br>
<p>Codigo del curso deseado&nbsp;&nbsp;&nbsp;<input type='text' name='codigocurso' value='{$_GET['id']}' readonly></p><br>
<input type='submit' value='Enviar' id='enviarsolicitud'>
";
echo "<input type='hidden' name='token' value='$token'/>";


echo"</form></div>";
?>
</body>
</html>