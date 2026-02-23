<?php
try {
    require_once("funciones.php");
    $id = $_GET["id"];
    $dsn = "mysql:host=127.0.0.1:3307;dbname=cursoscp;charset=utf8mb4";
    $conexion = conexion($dsn, "ethan", "ethan");
    $resul = $conexion->prepare("DELETE FROM cursos WHERE codigo=?");
    $resul->execute([$id]);
    header("Location:index.php");
} catch (PDOException $e) {
    echo $e->getMessage();
}
?>