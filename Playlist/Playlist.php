<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="cssplaylist/menu.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="app.js"></script>
</head>
<body>
    <div class="music-container">
        <p>Buscar por Artista</p>
        <input type="text" id="artista" placeholder="Ingresa el nombre del artista">
        
        <p>Buscar por Canción</p>
        <input type="text" id="cancion" placeholder="Ingresa el nombre de la canción">
        
        <div class="button-grid">
            <button id="btnArtistas"class="btn-primary">Ver artistas disponibles</button>
            <button id="ver_canciones" class="btn-primary">Ver canciones de un artista</button>
            <button id="buscar_playlist" class="btn-secondary">¿Existe la playlist?</button>
            <button id="crear_playlist" class="btn-accent">Crear playlist favorita</button>
            <button id="ver_playlist" class="btn-primary">Ver playlist favorita</button>
            <button id="agregar_cancion" class="btn-accent">Agregar canción</button>
            <button id="eliminar_cancion_random" class="btn-danger">Eliminar canción random</button>
            <button id="ordenar_canciones" class="btn-secondary">Ordenar playlist</button>
            <button id="contar_canciones" class="btn-info">Contar canciones</button>
        </div>
        
        <p id="mensaje">
        </p>
    </div>

    
</body>
<script>
$("#btnArtistas").click(function () {
    $.ajax({
        url: "acciones.php",
        type: "POST",
        data: {
            accion: "mostrar_artistas"
        },
        success: function (respuesta) {
            $("#mensaje").html(respuesta);
        }
    });
});
$("#buscar_playlist").click(function () {
    $.ajax({
        url: "acciones.php",
        type: "POST",
        data: {
            accion: "existe_playlist"
        },
        success: function (respuesta) {
            $("#mensaje").html(respuesta);
        },
        error: function() {
            $("#mensaje").html("<b style='color:red;'>Error al conectar con el servidor.</b>");
        }
    });
});

$("#ver_canciones").click(function () {
    // Obtenemos el nombre del artista del input
    let nombreArtista = $("#artista").val();

    if (nombreArtista === "") {
        $("#mensaje").html("<b style='color:red;'>Por favor, ingresa el nombre de un artista.</b>");
        return;
    }

    $.ajax({
        url: "acciones.php",
        type: "POST",
        data: {
            accion: "ver_canciones",
            artista: nombreArtista
        },
        success: function (respuesta) {
            $("#mensaje").html(respuesta);
        }
    });
});

$("#crear_playlist").click(function () {
    $.ajax({
        url: "acciones.php",
        type: "POST",
        data: {
            accion: "crear_playlist"
        },
        success: function (respuesta) {
            $("#mensaje").html(respuesta);
        }
    });
});

$("#agregar_cancion").click(function () {
    let cancionNombre = $("#cancion").val();

    if (cancionNombre === "") {
        $("#mensaje").html("<b style='color:orange;'>Escribe el nombre de una canción para agregarla.</b>");
        return;
    }

    $.ajax({
        url: "acciones.php",
        type: "POST",
        data: {
            accion: "agregar_cancion",
            cancion: cancionNombre
        },
        success: function (respuesta) {
            $("#mensaje").html(respuesta);
        }
    });
});

$("#ver_playlist").click(function () {
    $.ajax({
        url: "acciones.php",
        type: "POST",
        data: {
            accion: "ver_playlist"
        },
        success: function (respuesta) {
            $("#mensaje").html(respuesta);
        }
    });
});

$("#eliminar_cancion_random").click(function () {
    $.ajax({
        url: "acciones.php",
        type: "POST",
        data: {
            accion: "eliminar_cancion_random"
        },
        success: function (respuesta) {
            $("#mensaje").html(respuesta);
        }
    });
});

$("#contar_canciones").click(function () {
    $.ajax({
        url: "acciones.php",
        type: "POST",
        data: {
            accion: "contar_canciones"
        },
        success: function (respuesta) {
            $("#mensaje").html(respuesta);
        }
    });
});

$("#ordenar_canciones").click(function () {
    $.ajax({
        url: "acciones.php",
        type: "POST",
        data: {
            accion: "ordenar_canciones"
        },
        success: function (respuesta) {
            $("#mensaje").html(respuesta);
        }
    });
});
</script>
</html>