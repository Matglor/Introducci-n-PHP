<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test de Compatibilidad</title>
</head>
<body>
    <fieldset>
    <legend>Test de Compatibilidad</legend>
    <form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
        Nombre: <input type="text" name="nombre1" placeholder="Nombre 1"><br>
        <p></p>
        Nombre: <input type="text" name="nombre2" placeholder="Nombre 2"><br>
        <p></p>
        <input type="submit" value="Enviar" id="button">
    </form></fieldset>
    
<div id="php">
<?php
    $nombre1 = $_POST['nombre1'];
    $nombre2 = $_POST['nombre2'];
    $alias = "";
    $porcentaje = 0;

    if(!empty($nombre1) && !empty($nombre2)) {
    $porcentaje = strlen($nombre1) + strlen($nombre2);

    if(str_contains($nombre1, 'a')) {
        $porcentaje += 5;
    }
    if(str_contains($nombre2, 'a')) {
        $porcentaje += 5;
    }
    $porcentaje = $porcentaje + random_int(0, 30);
    $alias = substr($nombre1, 0, 3) . substr($nombre2, 0, 3);
    }else{
    $nombre1 = "";
    $nombre2 = "";
    $alias = "";
    $porcentaje = 0;
    }

    echo "Nombre 1: " . $nombre1 . "<br>";
    echo "Nombre 2: " . $nombre2 . "<br>";
    echo "Alias: " . $alias . "<br>";
    echo "Porcentaje: " . $porcentaje . "<br>";

?>
</div>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
        padding: 15px;
    }

    fieldset {
        background-color: #fff;
        border: 1px solid #ccc;
        padding: 20px;
        max-width: 400px;
        margin: auto;
        text-align: center;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
    }

    legend{
        font-size: 24px;
        font-weight: bold;
        color: #333;
        margin-bottom: 15px;
    }

    p{
        font-size: 10px;
    }

    #php{
        background-color: #fff;
        border: 1px solid #ccc;
        padding: 20px;
        max-width: 400px;
        margin: auto;
        text-align: left;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
    }

    #button {
        background-color: #29353f;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        width: 70%;
    }
    </style>
</body>
</html>