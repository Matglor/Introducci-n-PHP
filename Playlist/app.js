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