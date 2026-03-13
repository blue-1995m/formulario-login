/* Validación del formulario de registro */

const registro = document.querySelector("#formRegistro");

if(registro){

registro.addEventListener("submit", function(e){

let nombre = document.querySelector('input[name="nombre"]').value;
let correo = document.querySelector('input[name="correo"]').value;
let pass = document.querySelector('input[name="contrasena"]').value;
let confirmar = document.querySelector('input[name="confirmar"]').value;

if(nombre === "" || correo === "" || pass === ""){

alert("Debe completar todos los campos");
e.preventDefault();

}

if(pass !== confirmar){

alert("Las contraseñas no coinciden");
e.preventDefault();

}

});

}


/* Validación del formulario de login */

const login = document.querySelector("#formLogin");

if(login){

login.addEventListener("submit", function(e){

let correo = document.querySelector('input[name="correo"]').value;
let pass = document.querySelector('input[name="contrasena"]').value;

if(correo === "" || pass === ""){

alert("Debe completar todos los campos");
e.preventDefault();

}

});

}