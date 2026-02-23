<?php
function enviarEmail($email, $asunto, $body, $attach)
{
  require('PHPMailer-master/src/PHPMailer.php');
  require('PHPMailer-master/src/SMTP.php');

  $recipients = $email;


  $mail = new PHPMailer();
  $mail->isSMTP();
  $mail->Mailer = "SMTP";
  $mail->SMTPAuth = true;
  $mail->isHTML(true);
  $mail->SMTPAutoTLS = false;
  $mail->Port = 25;
  $mail->CharSet = 'UTF-8';
  $mail->Host = "localhost";
  $mail->Username = "danko@danko.es";
  $mail->Password = "danko";
  $mail->setFrom('danko@danko.es');

  $mail->addAttachment($attach);
  //Compruebo si es un correo o son varios
  if (is_array($email)) {
    foreach ($recipients as $correo) {
      $mail->addAddress($correo);
    }
  } else {
    $mail->addAddress($email);
  }
  $mail->Subject = $asunto;
  $mail->Body = $body;

  if (!$mail->send()) {
    echo $mail->ErrorInfo;
  }

}

function puntos($coordinadortic, $grupotic, $cargo, $fechalta, $situacion, $pbilin)
{
  $puntos = 0;
  if ($coordinadortic == 1)
    $puntos += 4;
  if ($grupotic == 1)
    $puntos += 3;
  if ($pbilin == 1)
    $puntos += 3;
  if (in_array($cargo, ["director", "jefe de estudios", "secretario"]))
    $puntos += 2;
  if ($cargo == "jefe de departamento")
    $puntos += 1;

  $fechaBD = new DateTime($fechalta);
  $hoy = new DateTime();
  //diff compara las fechas y con la ->y compara solo los años
  $diferencia = $hoy->diff($fechaBD)->y;
  if ($diferencia > 15)
    $puntos += 1;
  if ($situacion == 1)
    $puntos += 1;

  return $puntos;
}

function ListadoCursos($conexion, $admin)
{
  $resul = $conexion->prepare("SELECT codigo,nombre,numeroplazas,plazoinscripcion,abierto FROM cursos");
  $resul->execute();
  $Cabeceras = true;
  echo "
    <table border=2>";

  while ($fila = $resul->fetch(PDO::FETCH_ASSOC)) {
    if ($Cabeceras) {
      $NombreColumna = array_keys($fila);
      echo "<tr>";
      foreach ($NombreColumna as $key)
        if ($key != "abierto")
          echo "<th>$key</th>";
      if ($admin)
        echo "<th>Desactivación</th><th>Eliminación</th><th>Baremación</th><th>Admitidos</th>";

      echo "</tr>";
      $Cabeceras = false;
    }
    if ($fila["plazoinscripcion"] >= date("Y-m-d")) {
      echo "<tr>";
      foreach ($fila as $clave => $valor) {
        if ($clave != "abierto")
          if (!$admin) {
            if ($fila["abierto"] == 1)
              if ($clave == "nombre") {
                echo "<td><a href='solicitud.php?id={$fila['codigo']}'>$valor</a></td>";
              } else
                echo "<td>$valor</td>";

          } else {
            if ($clave != "abierto")
              echo "<td>$valor</td>";
          }
      }
      if ($admin) {
        if ($fila["abierto"] == 1)
          echo "<td><a href='cambioestado.php?id={$fila['codigo']}&desactivar=true'>Desactivar</a></td>";
        else
          echo "<td><a href='cambioestado.php?id={$fila['codigo']}'>Activar</a></td>";
        echo "<td><a href='procesar_eliminacion.php?id={$fila['codigo']}'>Eliminar</a></td>";
        if ($fila["plazoinscripcion"] == date("Y-m-d"))
          echo "<td><a href='procesar_baremo.php?id={$fila['codigo']}'>Hacer Baremo</a></td>";
        else
          echo "<td></td>";
        echo "<td><a href='listar_admitidos.php?id={$fila['codigo']}'>Mostrar</a></td>";

      }
      echo "</tr>";
    }
  }
  echo "</table>";
}
function conexion($dsn, $username, $password)
{
  $conexion = new PDO($dsn, $username, $password);
  $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  return $conexion;
}
    function cursosAdmitidos($conexion, $dni) {
        $querycurso = $conexion->prepare("
            SELECT COUNT(*) 
            FROM solicitudes 
            WHERE dni = ? AND admitido = 1
        ");
        $querycurso->execute([$dni]);
        return (int)$querycurso->fetchColumn();
    }
?>