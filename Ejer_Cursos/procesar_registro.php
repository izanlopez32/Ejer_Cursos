<?php
require_once("funciones.php");
session_start();
try {
    if (!isset($_SESSION['token']) || !isset($_POST['token'])) {
        die("No tienes token");
    }
    if ($_SESSION['token'] != $_POST['token']) {
        die("Tu token no coincide");
    }
    unset($_SESSION['token']);
    $dni = isset($_POST["dni"]) ? $_POST["dni"] : null;
    $nombre = isset($_POST["nombre"]) ? $_POST["nombre"] : null;
    $apellidos = isset($_POST["apellidos"]) ? $_POST["apellidos"] : null;
    $password = isset($_POST["password"]) ? $_POST["password"] : null;
    $telefono = isset($_POST["telefono"]) ? $_POST["telefono"] : null;
    $correo = isset($_POST["correo"]) ? $_POST["correo"] : null;
    if (is_null($correo))
        header("Location:index.php");
    $codigocentro = isset($_POST["codigocentro"]) ? $_POST["codigocentro"] : null;
    $coordinadortic = isset($_POST["coordinadortic"]) ? $_POST["coordinadortic"] : null;
    $grupotic = isset($_POST["grupotic"]) ? $_POST["grupotic"] : null;
    $nombregrupo = isset($_POST["nombregrupo"]) ? $_POST["nombregrupo"] : null;
    $pbilin = isset($_POST["pbilin"]) ? $_POST["pbilin"] : null;
    $cargo = isset($_POST["cargo"]) ? strtolower(trim($_POST["cargo"])) : null;
    $nombrecargo = isset($_POST["nombrecargo"]) ? $_POST["nombrecargo"] : null;
    $situacion = isset($_POST["situacion"]) ? $_POST["situacion"] : null;
    $fechalta = isset($_POST["fechalta"]) ? $_POST["fechalta"] : null;
    $especialidad = isset($_POST["especialidad"]) ? $_POST["especialidad"] : null;
    $puntos = puntos($coordinadortic, $grupotic, $nombrecargo, $fechalta, $situacion, $pbilin);

    $dsn = "mysql:host=127.0.0.1:3307;dbname=cursoscp;charset=utf8mb4";
    $conexion = conexion($dsn, "ethan", "ethan");
    $sentencia = $conexion->prepare("
    INSERT INTO solicitantes
    (dni, nombre, apellidos, password, telefono, correo, codigocentro, coordinadortic, grupotic, nombregrupo, pbilin, cargo, nombrecargo, situacion, fechalta, especialidad, puntos)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $sentencia->execute([
        $dni,
        $nombre,
        $apellidos,
        $password,
        $telefono,
        $correo,
        $codigocentro,
        $coordinadortic,
        $grupotic,
        $nombregrupo,
        $pbilin,
        $cargo,
        $nombrecargo,
        $situacion,
        $fechalta,
        $especialidad,
        $puntos
    ]);
    enviarEmail($correo, "Registro creado", "Ha creado correctamente su registro! :D", "");
    echo "<h5>Su registro ha sido tratado correctamente :D</h5><br>
                <h5><a style='color:black' href='index.php'>Pulsa aqui para volver al index</a></h5><br>";
} catch (Exception $e) {
    $correo = isset($_POST["correo"]) ? $_POST["correo"] : null;
    if (is_null($correo))
        header("Location:index.php");
    enviarEmail($correo, "Error en su registro:{$e->getMessage()}", "Ha habido un error al procesar su registro, 
por favor intentelo de nuevo asegurandose de rellenar todos los campos obligatorios", "");
}
?>