let nombre = document.getElementById("nombre");
let documento = document.getElementById("documento");
let telefono = document.getElementById("telefono");
let email = document.getElementById("email");
let habitacion = document.getElementById("habitacion");
let personas = document.getElementById("personas");
let entrada = document.getElementById("entrada");
let salida = document.getElementById("salida");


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

habitacion.addEventListener("focus", function() {
habitacion.style.backgroundColor = "lightyellow";
return true;
});
habitacion.addEventListener("blur", function() {
habitacion.style.backgroundColor = "";
return true;
});

personas.addEventListener("focus", function() {
personas.style.backgroundColor = "lightyellow";
return true;
});
personas.addEventListener("blur", function() {
personas.style.backgroundColor = "";
return true;
});

entrada.addEventListener("focus", function() {
entrada.style.backgroundColor = "lightyellow";
return true;
});
entrada.addEventListener("blur", function() {
entrada.style.backgroundColor = "";
return true;
});

salida.addEventListener("focus", function() {
salida.style.backgroundColor = "lightyellow";
return true;
});
salida.addEventListener("blur", function() {
salida.style.backgroundColor = "";
return true;
});