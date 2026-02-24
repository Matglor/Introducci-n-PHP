<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action="edad.php" method="POST">
    Edad: <input type="number" name="edad" placeholder="Ingresa tu edad"><br>
    <input type="submit" value="Enviar">
</form>

<?php
$edad = 0;
if (isset($_POST['edad'])) {
$edad = 0;
$edad = $_POST['edad'];//edad

$dias = $edad * 365;
echo "Tu edad en dias es: " . $dias . "<br>";//operacion

$horas = $dias * 24;
echo "Tu edad en horas es: " . $horas . "<br>";//operacion para convertir a horas

$minutos = $horas * 60;
echo "Tu edad en minutos es: " . $minutos . "<br>";//operacion para convertir a minutos
}
?>
</body>
</html>