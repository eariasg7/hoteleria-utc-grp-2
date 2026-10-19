$(function() {

    $("#btn-reservar").on("click", reservar)

    function reservar(e) {
        // para reservar debe estar logueado
        //verifica si hay un usuario logueado
        if(sessionStorage.getItem("usuario") !== null) { window.location.href = './src/views/reservaciones.html' }
        else { window.location.href = './src/views/login.html' }
    } 
})