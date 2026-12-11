// Función para realizar peticiones y recibir JSON.
async function pedirJSON(url, opciones) {
  const respuesta = await fetch(url, opciones);
  const cuerpo = await respuesta.json();

  // Comprobamos si se ha producido un error.
  if (!respuesta.ok || !cuerpo.ok) {
    throw new Error(cuerpo.error?.mensaje ?? "La petición falló.");
  }

  return cuerpo.datos;
}

// Seleccionamos el formulario y el mensaje de estado.
const insertar = document.querySelector("#insertar");
const estado = document.querySelector("#estado");

// Detectamos el envío del formulario.
insertar.addEventListener("submit", async (evento) => {
  // Evitamos que se recargue la página.
  evento.preventDefault();

  try {
    // Enviamos los datos mediante POST.
    const alta = await pedirJSON("../api/insertar_equipo.php", {
      method: "POST",
      body: new FormData(evento.currentTarget),
    });

    // Mostramos el ID generado.
    estado.textContent = "Equipo creado. ID asignado: " + alta.id;

    // Limpiamos el formulario.
    insertar.reset();
  } catch (error) {
    // Mostramos el error si algo falla.
    estado.textContent = error.message;
  }
});
