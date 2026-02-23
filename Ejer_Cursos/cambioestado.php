<?php
try {
    require_once("funciones.php");
    $estado = isset($_GET["desactivar"]) ? "desactivar" : "activar";
    $id = isset($_GET["id"]) ? $_GET["id"] : "";
    $dsn = "mysql:host=127.0.0.1:3307;dbname=cursoscp;charset=utf8mb4";
    $conexion = conexion($dsn,"ethan","ethan");
    if ($estado == "desactivar")
        $resul = $conexion->prepare("UPDATE cursos SET abierto = 0 WHERE codigo=?");
    else
        $resul = $conexion->prepare("UPDATE cursos SET abierto = 1 WHERE codigo=?");
    $resul->execute([$id]);
    header("Location:index.php");
} catch (PDOException $e) {
    echo $e->getMessage();
}
?>