<?php
require_once("funciones.php");
try {
    session_start();
    if (!isset($_SESSION['token']) || !isset($_POST['token'])) {
        die("No tienes token");
    }
    if ($_SESSION['token'] != $_POST['token']) {
        die("Tu token no coincide");
    }
    unset($_SESSION['token']);
    if (count(array_filter($_POST)) == 4) {
        if (!is_numeric($_POST['numeroplazas']))
            header("Location:incorporacion_curso.php");
        $dsn = "mysql:host=127.0.0.1:3307;dbname=cursoscp;charset=utf8mb4";
        $conexion = conexion($dsn, "ethan", "ethan");
        $incorporacion = $conexion->prepare("INSERT INTO cursos(nombre,abierto,numeroplazas,plazoinscripcion) values (?,?,?,?)");
        $incorporacion->execute([$_POST["nombre"], 1, $_POST["numeroplazas"], $_POST["plazoinscripcion"]]);
        header("Location:index.php");
    } else
        header("Location:incorporacion_curso.php");
} catch (PDOException $e) {
    echo "" . $e->getMessage();
}
?>