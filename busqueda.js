document.getElementById("buscar").addEventListener("input", function() {
    let texto = this.value.toLowerCase();
    let filas = document.querySelectorAll("tbody tr");

    filas.forEach(fila => {
        let producto = fila.children[1].textContent.toLowerCase();

        if (producto.includes(texto)) {
            fila.style.display = "";
        } else {
            fila.style.display = "none";
        }
    });
});