$(function() {

    $("#btn-reservar").on("click", reservar)
    $("#btn-login").on("click", login)

    function reservar(e) {
        window.location.href = './src/views/reservaciones.php' 
    }
    
    function login() {
        window.location.href = './src/views/login.html'
    }
})