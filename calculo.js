        function calcular() {
            let filas = document.querySelectorAll("tbody tr");
            let totalGeneral = 0;

            filas.forEach(fila => {
                let precio = parseFloat(fila.querySelector(".precio").textContent);
                let cantidad = parseInt(fila.querySelector(".cantidad").value);

                if (isNaN(cantidad) || cantidad < 0) {
                    cantidad = 0;
                }

                let total = precio * cantidad;

                fila.querySelector(".total").textContent = total;

                totalGeneral += total;
            });

            document.getElementById("granTotal").textContent = totalGeneral;
        }

        document.querySelectorAll(".cantidad").forEach(input => {
            input.addEventListener("input", calcular);
        });

    calcular();
