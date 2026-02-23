<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index Ejer_Cursos</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    try {
        session_start();
        require_once("funciones.php");
        if (isset($_GET["cerrarsesion"]))
        unset($_SESSION["admin"]);
        $dsn = "mysql:host=127.0.0.1:3307;dbname=cursoscp;charset=utf8mb4";
        $conexion = conexion($dsn, "ethan", "ethan");
        $admin = false;
        if (isset($_GET["admin"])) {
            $resul = $conexion->prepare("SELECT * FROM administradores");
            $resul->execute();
            $admin = false;
            if (isset($_POST["correo"]) && isset($_POST["password"]))
                while ($fila = $resul->fetch(PDO::FETCH_ASSOC))
                    if ($_POST["correo"] == $fila["correo"] && $_POST["password"] == $fila["password"]){
                        $admin = true;
                        $_SESSION["admin"] = $admin;
                    }
            if (!$admin)
                header("Location:login.php");            
        }
    if(isset($_SESSION["admin"]))
        $admin = true;

        echo "<div id='listainscripcion'>
<h2>Cursos disponibles para inscripcion</h2>";

        ListadoCursos($conexion, $admin);

        echo "<div id='botones'>
        <button><a href='registro.php'>Registrar</a></button>";
        if ($admin) {
            echo "<button><a href='incorporacion_curso.php'>Incorporar curso</a></button>";
        }
        echo $admin ? "<button><a href='index.php?cerrarsesion=true'>Cerrar sesion</a></button>" : "<button><a href='login.php'>Login</a></button>";

        echo "</div></div>";
    } catch (PDOException $e) {
        echo "" . $e->getMessage() . "";
    }
    ?>
</body>

</html>