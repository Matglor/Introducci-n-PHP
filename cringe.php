<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documents</title>
</head>
<body>

    <form method="POST">
        <label>Ingresa tu frase:</label>
        <textarea name="frase_input" required><?php echo isset($_POST['frase_input']) ? htmlspecialchars($_POST['frase_input']) : ''; ?></textarea>
        <button type="submit">Calcular Niveles</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $frase = $_POST['frase_input']; 
        $nivelCringe = 0;               
        $nivelCursi = 0;               
        $nivelRandom = 0;              
        
        $palabrasContadas = str_word_count($frase);
        
        $valorAzar = random_int(0, 20);

        $puntosPalabras = 0;
        $fraseMinusculas = strtolower($frase);
        if (str_contains($fraseMinusculas, "éxito")) $puntosPalabras += 15;
        if (str_contains($fraseMinusculas, "meta"))  $puntosPalabras += 15;
        if (str_contains($fraseMinusculas, "sueños")) $puntosPalabras += 15;

        $nivelCringe = $palabrasContadas + $puntosPalabras;
        $nivelCursi  = $palabrasContadas + $puntosPalabras;
        $nivelRandom = $palabrasContadas + $puntosPalabras + $valorAzar;
        echo "Cringe: $nivelCringe pts</li>";
        echo "Cursi: $nivelCursi pts</li>";
        echo "Random: $nivelRandom pts <small>(inc. +$valorAzar azar)";
        echo "</ul>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>
