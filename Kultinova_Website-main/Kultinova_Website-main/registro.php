<?php

$nombre = $_POST['nombre'];
$contraseña = $_POST['contraseña'];

//conexión a la base de datos

$conn = new mysqli('Localhost', 'root', '', 'greenvibes');

if ($conn->connect_error){
    die("error");

}else{
    $sql="INSERT INTO `usuario` (`nombre`, `contraseña`) VALUES ('$nombre', '$contraseña')";

    echo $sql;
    $stm=$conn->prepare($sql);
    $stm->execute();
    $stm->close();
    $conn->close();
}

?>
