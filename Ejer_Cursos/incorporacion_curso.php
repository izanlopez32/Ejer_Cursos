<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incorporacion Curso</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    session_start();
    $token = uniqid();
    $_SESSION['token'] = $token;
    echo "<div id='incorporacion'><h2>Incorporacion Curso</h2><br><form action='procesar_incorporacion_curso.php' method='post'>
<p>Nombre&nbsp;&nbsp;&nbsp;<input type=text name='nombre'></p><br>
<p>NumeroPlazas&nbsp;&nbsp;&nbsp;<input type=text name='numeroplazas'></p><br>
<p>PlazoInscripcion&nbsp;&nbsp;&nbsp;<input type=date name='plazoinscripcion'></p><br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<input type='submit' value='Enviar' id='enviar'>
<input type='hidden' name='token' value='$token'/>
";

    echo "</form></div>";
    ?>
</body>

</html>