<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    echo "<div id=login><form action='index.php?admin=true' method='post'>
    <br><h4>Login</h4><br>
    <p>Correo electronico &nbsp;&nbsp;<input type='text' name='correo'></p><br><br>
    <p>Contraseña &nbsp;&nbsp;<input type='text' name='password'></p><br><br>
    <input type='submit' value='Enviar' id='enviar'>";

    echo "</form></div>";
    ?>
</body>

</html>