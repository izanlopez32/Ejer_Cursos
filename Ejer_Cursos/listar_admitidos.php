<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Admitidos</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    require_once("funciones.php");
    try {
        $id = $_GET["id"];
        $dsn = "mysql:host=127.0.0.1:3307;dbname=cursoscp;charset=utf8mb4";
        $conexion = conexion($dsn, "ethan", "ethan");
        $lista = $conexion->prepare("SELECT * FROM solicitudes WHERE codigocurso=? AND admitido=?");
        $lista->execute([$id, 1]);
        echo "<div id='admitidos'><h2>Admitidos en el curso con ID $id</h2><br><table>";
        $Cabeceras = true;
        while ($fila = $lista->fetch(PDO::FETCH_ASSOC)) {
            if ($Cabeceras) {
                $NombreColumna = array_keys($fila);
                echo "<tr>";
                foreach ($NombreColumna as $key)
                    if ($key != "abierto")
                        echo "<th>$key</th>";
                echo "</tr>";
                $Cabeceras = false;
            }
            echo "<tr>";
            foreach ($fila as $clave => $valor) 
                echo "<td>$valor</td>";    
            echo "</tr>";
        }
        echo "</table>";

            echo "<div id='botones'>
        <button><a href='index.php'>Volver a Index</a></button>
        </div></div>";
    } catch (PDOException $e) {
        echo "" . $e->getMessage() . "";
    }
    ?>
</body>

</html>