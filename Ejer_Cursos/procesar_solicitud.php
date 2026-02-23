<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error en Solicitud</title>
</head>

<body>
    <?php
    session_start();
    if (!isset($_SESSION['token']) || !isset($_POST['token'])) {
        die("No tienes token");
    }
    if ($_SESSION['token'] != $_POST['token']) {
        die("Tu token no coincide");
    }
    unset($_SESSION['token']);
    try {
        require_once("funciones.php");
        $id = $_GET['id'];
        if (count(array_filter($_POST)) == 5) {
            $dsn = "mysql:host=127.0.0.1:3307;dbname=cursoscp;charset=utf8mb4";
            $conexion = conexion($dsn, "ethan", "ethan");
            $resul = $conexion->prepare(
                "SELECT dni,password,correo FROM solicitantes WHERE dni=? AND password=? AND correo=?"
            );
            $resul->execute(params: [$_POST["dni"], $_POST["password"], $_POST["correo"]]);
            if ($fila = $resul->fetch(PDO::FETCH_ASSOC)) {
                echo "<h5>Su solicitud ha sido tratada correctamente :D</h5><br>
                <h5><a style='color:black' href='index.php'>Pulsa aqui para volver al index</a></h5><br>";
                enviarEmail($_POST["correo"], "Solicitud enviada correctamente", "Ha hecho una solicitud con nosotros a nuestro curso con id $id de forma correcta", "");
                $resul = $conexion->prepare("INSERT INTO solicitudes(dni,codigocurso,fechasolicitud,admitido) values(?,?,?,?)");
                $resul->execute(params: [$_POST['dni'], $id, date('Y-m-d'), 0]);
            } else
                echo "<div>
                <h4>Hemos detectado un error en las credenciales proporcionadas, uno de los valores no coincide en la base de datos</h4>
                <h5><a style='color:black' href='solicitud.php?id=$id'>Pulsa aqui para volver a intentarlo</a></h5><br>
                <h5><a style='color:black' href='index.php'>Pulsa aqui para volver al index</a></h5><br>
                </div>";
        } else {
            header("Location:solicitud.php?id=$id");
        }
    } catch (Exception $e) {
enviarEmail($correo, "Error en su solicitud:{$e->getMessage()}", "Ha habido un error al procesar su registro, 
por favor intentelo de nuevo asegurandose de rellenar todos los campos obligatorios", "");    
}
    ?>
</body>

</html>