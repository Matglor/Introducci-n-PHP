<?php
session_start();
$catalogo =  [
    "Gorillaz" => [
        'Clint Eastwood',
        'Feel Good Inc.',
        'Dare',
        'On Melancholy Hill',
        '19-2000',
    ],
    "JVKE" => [
        'Upside Down',
        'Golden Hour',
        'This Is What Falling In Love Feels Like',
        'This Is What heartbreak Feels Like',
        'Her',
    ],
    "Queen" => [
        'Bohemian Rhapsody',
        'We Will Rock You',
        'Killer Queen',
        'Another One Bites The Dust',
        'Sheer Heart Attack',
    ]
    
];

$accion = $_POST["accion"] ?? "";
$artista = $_POST["artista"] ?? "";
$cancion = $_POST["cancion"] ?? "";


if ($accion == "mostrar_artistas") {
    echo "<h3>Artistas disponibles</h3>";

    foreach ($catalogo as $nombreArtista => $listaCanciones) {
        echo $nombreArtista . "<br>";
    }
}
if ($accion == "ver_canciones") {
    // Verificamos si el artista existe en el catálogo (distingue mayúsculas)
    if (array_key_exists($artista, $catalogo)) {
        echo "<h3>Canciones de $artista:</h3><ul>";
        foreach ($catalogo[$artista] as $cancion) {
            echo "<li>$cancion</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color:orange;'>El artista <b>$artista</b> no se encuentra en el catálogo.</p>";
    }
}

if ($accion == "existe_playlist") {
    if (isset($_SESSION['mi_playlist']) && !empty($_SESSION['mi_playlist'])) {
        echo "<p style='color:green;'>¡Sí existe una playlist guardada!</p>";
    } else {
        echo "<p style='color:orange;'>Aún no has creado una playlist favorita.</p>";
    }
}

if ($accion == "crear_playlist") {
    if (!isset($_SESSION['mi_playlist'])) {
        $_SESSION['mi_playlist'] = []; 
        echo "<p style='color:blue;'>✨ <b>¡Playlist creada con éxito!</b> Ahora puedes agregar canciones.</p>";
    } else {
        echo "<p style='color:orange;'>ℹ️ Ya tienes una playlist activa. ¡Sigue agregando canciones!</p>";
    }
}

if ($accion == "agregar_cancion") {
    if (!isset($_SESSION['mi_playlist'])) {
        echo "<p style='color:red;'>⚠️ Primero debes pulsar 'Crear playlist favorita'.</p>";
    } else {
        $encontrada = false;
        $nombreReal = "";

        foreach ($catalogo as $artista => $canciones) {
            foreach ($canciones as $c) {
                if (strcasecmp($c, $cancion) == 0) {
                    $encontrada = true;
                    $nombreReal = $c;
                    break 2;
                }
            }
        }

        if ($encontrada) {
            if (!in_array($nombreReal, $_SESSION['mi_playlist'])) {
                $_SESSION['mi_playlist'][] = $nombreReal;
                echo "<p style='color:green;'>✅ <b>'$nombreReal'</b> ha sido agregada a tu playlist.</p>";
            } else {
                echo "<p style='color:orange;'>La canción ya está en tu lista.</p>";
            }
        } else {
            echo "<p style='color:red;'>❌ La canción no existe en el catálogo.</p>";
        }
    }
}

    if($accion == "ver_playlist") {
        if (isset($_SESSION['mi_playlist']) && !empty($_SESSION['mi_playlist'])) {
            echo "<h3>Tu Playlist Favorita:</h3><ul>";
            foreach ($_SESSION['mi_playlist'] as $cancion) {
                echo "<li>$cancion</li>";
            }
            echo "</ul>";
        } else {
            echo "<p style='color:orange;'>Tu playlist está vacía. Agrega canciones para verla aquí.</p>";
        }
    }

    if($accion == "eliminar_cancion_random"){
        if (isset($_SESSION['mi_playlist']) && !empty($_SESSION['mi_playlist'])) {
            $indiceRandom = array_rand($_SESSION['mi_playlist']);
            $cancionEliminada = $_SESSION['mi_playlist'][$indiceRandom];
            unset($_SESSION['mi_playlist'][$indiceRandom]);
            $_SESSION['mi_playlist'] = array_values($_SESSION['mi_playlist']);
            echo "<p style='color:green;'>🗑️ <b>'$cancionEliminada'</b> ha sido eliminada aleatoriamente de tu playlist.</p>";
        } else {
            echo "<p style='color:orange;'>Tu playlist está vacía. No hay canciones para eliminar.</p>";
        }
    }

    if($accion == "contar_canciones"){
        if (isset($_SESSION['mi_playlist']) && !empty($_SESSION['mi_playlist'])) {
            $cantidad = count($_SESSION['mi_playlist']);
            echo "<p style='color:green;'>🎵 Tienes <b> $cantidad </b> canción(es) en tu playlist.</p>";
        } else {
            echo "<p style='color:orange;'>Tu playlist está vacía. Agrega canciones para contar aquí.</p>";
        }
    }

    if($accion == "ordenar_canciones"){
        if (isset($_SESSION['mi_playlist']) && !empty($_SESSION['mi_playlist'])) {
            sort($_SESSION['mi_playlist']);
            echo "<p style='color:green;'>🔀 Tu playlist ha sido ordenada alfabéticamente.</p>";
        } else {
            echo "<p style='color:orange;'>Tu playlist está vacía. Agrega canciones para ordenar aquí.</p>";
        }
    }
    
?>