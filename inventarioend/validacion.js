document.getElementById("formulario").addEventListener("submit", function(e) {

    let nombre = document.getElementById("nombre").value.trim();
    let precio = document.getElementById("precio").value;
    let cantidad = document.getElementById("cantidad").value;

    if(nombre === "" || precio === "" || cantidad === "") {
        alert("Todos los campos son obligatorios.");
        e.preventDefault();
        return;
    }

    if(precio <= 0){
        alert("Precio debe ser mayor a 0");
        e.preventDefault();
    }

    if(!Number.isInteger(Number(cantidad)) || cantidad < 0){
        alert("Cantidad invalida");
        e.preventDefault();
    }

});