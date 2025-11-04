<?php
include('conexion.php');

$usuario = $_POST['usuario'];
$password = $_POST['password'];

$consulta = "SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$password'";
$resultado = mysqli_query($conexion, $consulta);

$filas = mysqli_num_rows($resultado);

if ($filas > 0) {
    header("Location: bienvenida.php");
    exit();
} else {
    echo "<script>alert('Usuario o contraseña incorrectos'); window.location='login.php';</script>";
}
mysqli_free_result($resultado);
mysqli_close($conexion);
?>
