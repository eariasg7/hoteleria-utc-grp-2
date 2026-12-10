const formReserva = document.getElementById("formReserva");
const mensajeReserva = document.getElementById("mensajeReserva");

formReserva.addEventListener("submit", function(event) {

    event.preventDefault();

    let nombre = document.getElementById("nombreReserva").value;
    let servicio = document.getElementById("servicioReserva").value;
    let fecha = document.getElementById("fechaReserva").value;

    mensajeReserva.textContent = nombre + ", reserva de prueba para " + servicio + " el día " + fecha;

    mensajeReserva.style.color = "green";

    document.getElementById("nombreReserva").value = "";
    document.getElementById("correoReserva").value = "";
    document.getElementById("servicioReserva").value = "";
    document.getElementById("fechaReserva").value = "";

});