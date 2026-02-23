<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    session_start();
    $token = uniqid();
    $_SESSION['token'] = $token;
    echo "<div id='registro'><form action='procesar_registro.php' method='post'>";
    echo "<br><h3>Formulario de registro</h3><br><p>DNI* &nbsp;&nbsp;<input type='text' name='dni'></p><br>";
    echo "<p>Nombre* &nbsp;&nbsp;<input type='text' name='nombre'></p><br>";
    echo "<p>Apellidos* &nbsp;&nbsp;<input type='text' name='apellidos'></p><br>";
    echo "<p>Password* &nbsp;&nbsp;<input type='text' name='password'></p><br>";
    echo "<p>Telefono* &nbsp;&nbsp;<input type='text' name='telefono'></p><br>";
    echo "<p>Correo* &nbsp;&nbsp;<input type='text' name='correo'></p><br>";
    echo "<p>CodigoCentro* &nbsp;&nbsp;<input type='text' name='codigocentro'></p><br>";
    echo "<p>CoordinadorTic &nbsp;&nbsp;<input type='checkbox' name='coordinadortic' value='1'></p><br>";
    echo "<p>GrupoTic &nbsp;&nbsp;<input type='checkbox' name='grupotic' value='1'></p><br>";
    echo "<p>NombreGrupo &nbsp;&nbsp;<input type='text' name='nombregrupo'></p><br>";
    echo "<p>ProgramaBilingüe &nbsp;&nbsp;<input type='checkbox' name='pbilin' value='1'></p><br>";
    echo "<p>Cargo &nbsp;&nbsp;<input type='checkbox' name='cargo' value='1'></p><br>";
    echo "<p>NombreCargo &nbsp;&nbsp;<input type='text' name='nombrecargo'></p><br>";
    echo "<p>Situacion &nbsp;&nbsp;<select name='situacion'><option value='1'>Activo</option><option value='0'>Inactivo</option></select></p><br>";
    echo "<p>FechaAlta &nbsp;&nbsp;<input type='date' name='fechalta'></p><br>";
    echo "<p>Especialidad* &nbsp;&nbsp;<input type='text' name='especialidad'></p><br>";
    echo "<input type='hidden' name='token' value='$token'/>";
    echo "<br><p>&nbsp;&nbsp;<input type='submit' name='Enviar' id='enviar'></p><br>";

    echo "</form></div>";
    ?>
</body>

</html>