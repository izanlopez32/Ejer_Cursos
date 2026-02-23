<?php
try {
    require_once("funciones.php");

    $id = $_GET["id"];
    $dsn = "mysql:host=127.0.0.1:3307;dbname=cursoscp;charset=utf8mb4";
    $conexion = conexion($dsn, "ethan", "ethan");

    $resul = $conexion->prepare("
        SELECT s.dni, sol.codigocurso, sol.fechasolicitud, sol.admitido, s.puntos
        FROM solicitantes s
        INNER JOIN solicitudes sol ON s.dni = sol.dni
        WHERE sol.codigocurso = ?
    ");
    $resul->execute([$id]);
    $solicitudes = $resul->fetchAll(PDO::FETCH_ASSOC);

    $nuevasSolicitudes = array();
    foreach ($solicitudes as $sol) {
        $sol['cursos_admitidos'] = cursosAdmitidos($conexion, $sol['dni']);
        $nuevasSolicitudes[] = $sol;
    }
    $solicitudes = $nuevasSolicitudes;

    usort($solicitudes, function($a, $b) {

        if ($a['cursos_admitidos'] != $b['cursos_admitidos']) 
            return $a['cursos_admitidos'] - $b['cursos_admitidos'];
        else
            return $b['puntos'] - $a['puntos'];
    });

    $curso = $conexion->prepare("SELECT numeroplazas FROM cursos WHERE codigo = ?");
    $curso->execute([$id]);
    $plazas = $curso->fetch(PDO::FETCH_NUM);

    $contador = 0;
    foreach ($solicitudes as $solicitud) {
        $admitido = ($contador < $plazas[0]) ? 1 : 0;
        $alumno = $conexion->prepare("
            UPDATE solicitudes 
            SET admitido = ? 
            WHERE dni = ? AND codigocurso = ?
        ");
        $alumno->execute([$admitido, $solicitud['dni'], $id]);
        $contador++;
    }

    header('Location: index.php');

} catch (Exception $e) {
    echo $e->getMessage();
}
?>

