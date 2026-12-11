
// Seleccionamos el formulario y los elementos HTML.
const buscar = document.querySelector("#buscar");
const estadoBuscar = document.querySelector("#estadoBuscar");
const resultado = document.querySelector("#resultado");

// Detectamos el envío del formulario.
buscar.addEventListener("submit", async (evento) => {
  // Evitamos que se recargue la página.
  evento.preventDefault();

  // Recogemos el ID del formulario.
  const parametros = new URLSearchParams(new FormData(buscar));

  // Limpiamos los resultados anteriores.
  resultado.replaceChildren();
  estadoBuscar.textContent = "";

  try {
    // Realizamos la petición GET.
    const equipo = await pedirJSON("api/equipo.php?" + parametros);

    // Mostramos un mensaje de éxito.
    estadoBuscar.textContent = "Equipo encontrado.";

    // Mostramos todos los datos del equipo.
    const datos = [
      "ID: " + equipo.id,
      "Nombre: " + equipo.nombre,
      "Ciudad: " + equipo.ciudad,
      "Fundación: " + equipo.fundacion,
      "Socios: " + equipo.socios,
    ];

    datos.forEach((dato) => {
      const parrafo = document.createElement("p");
      parrafo.textContent = dato;
      resultado.appendChild(parrafo);
    });
  } catch (error) {
    // Mostramos el error si el equipo no existe.
    estadoBuscar.textContent = error.message;
  }
});
