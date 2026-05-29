document.getElementById("formulario").addEventListener("submit", function(e) {
        e.preventDefault(); 

        let nombre = document.getElementById("nombre").value.trim();
        let categoria = document.getElementById("categoria").value;
        let precio =  parseFloat(document.getElementById("precio").value);
        let cantidad = document.getElementById("cantidad").value;
        let descripcion = document.getElementById("descripcion").value.trim();

        if(nombre === "" || descripcion === "" || categoria === "" ) {
                alert("debes rellenar todos los campos.");
                return;
        }

        if (isNaN(precio) || precio <= 0) {
                alert("ingresa un numero mayor a 0.");
                return;
        }

        if (!Number.isInteger(Number(cantidad)) || cantidad < 0) {
                alert("la cantidad debe ser numero entero valido.");
                return;
        }

        alert("Enviado correctamente");
});