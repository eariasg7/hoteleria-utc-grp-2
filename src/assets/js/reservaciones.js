let formulario_registro = document.getElementById("formulario_registro");
let nombre = document.getElementById("nombre");
let documento = document.getElementById("documento");
let telefono = document.getElementById("telefono");
let email = document.getElementById("email");
let habitacion = document.getElementById("habitacion");
let personas = document.getElementById("personas");
let entrada = document.getElementById("entrada");
let salida = document.getElementById("salida");

formulario_registro.addEventListener("submit", function(event) {

    event.preventDefault();

    console.log("Nombre: " + nombre.value);
    console.log("Documento: " + documento.value);
    console.log("Telefono: " + telefono.value);
    console.log("Email: " + email.value);
    console.log("Habitacion: " + habitacion.value);
    console.log("Huespedes: " + personas.value);
    console.log("Entrada: " + entrada.value);
    console.log("Salida: " + salida.value);

    flashy("¡Reservación exitosa!", {
        type: "success",
        position: "bottom-right",
        duration: 5000
    });

});


nombre.addEventListener("focus", function() {
nombre.style.backgroundColor = "lightyellow";
return true;
});
nombre.addEventListener("blur", function() {
nombre.style.backgroundColor = "";
return true;
});

documento.addEventListener("focus", function() {
documento.style.backgroundColor = "lightyellow";
return true;
});
documento.addEventListener("blur", function() {
documento.style.backgroundColor = "";
return true;
});

telefono.addEventListener("focus", function() {
telefono.style.backgroundColor = "lightyellow";
return true;
});
telefono.addEventListener("blur", function() {
telefono.style.backgroundColor = "";
return true;
});

email.addEventListener("focus", function() {
email.style.backgroundColor = "lightyellow";
return true;
});
email.addEventListener("blur", function() {
email.style.backgroundColor = "";
return true;
});

telefono.addEventListener("input", function() {
    telefono.value = telefono.value.replace(/[^0-9]/g, "");
});

habitacion.addEventListener("change", function() {

    personas.value = "";
    let Huespedes;

    switch (habitacion.value) {
        case "estandar":
            Huespedes = 2;
            break;

            case "superior":
            Huespedes = 3;
            break;

        case "suite":
            Huespedes = 2;
            break;
    }

    for (let i = 0; i < personas.options.length; i++) {

    let opcion = personas.options[i];

    opcion.disabled = opcion.value == "" || opcion.value > Huespedes;
    opcion.hidden = opcion.value > Huespedes;
    }



});