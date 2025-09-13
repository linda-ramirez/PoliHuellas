document.getElementById("tipo_animal").addEventListener("change", function() {
    var tipoAnimal = this.value;
    
    // Realizar la solicitud AJAX para obtener las razas según el tipo de animal
    fetch("php/obtener_razas.php?tipo_animal=" + tipoAnimal)
        .then(response => response.json())
        .then(data => {
            var razasDiv = document.getElementById("razas_div");
            razasDiv.innerHTML = ""; // Limpiar el contenido previo

            // Crear el campo de selección para razas
            var razaSelect = document.createElement("select");
            razaSelect.name = "ID_raza"; // Nombre del campo
            razaSelect.id = "ID_raza"; // ID para el campo

            // Si no hay razas para el tipo de animal, mostrar un mensaje
            if (data.length === 0) {
                var option = document.createElement("option");
                option.value = "";
                option.textContent = "No hay razas disponibles";
                razaSelect.appendChild(option);
            } else {
                data.forEach(function(raza) {
                    var option = document.createElement("option");
                    option.value = raza.ID_raza;
                    option.textContent = raza.raza;
                    razaSelect.appendChild(option);
                });
            }

            // Agregar el campo de selección al formulario
            razasDiv.appendChild(razaSelect);
        })
        .catch(error => console.error("Error al cargar las razas:", error));
});
