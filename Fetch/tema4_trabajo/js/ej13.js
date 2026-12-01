const boton = document.getElementById("consultar");
const lista = document.getElementById("lista-tareas");
const estado = document.getElementById("estado");

boton.addEventListener("click", async () => {
  estado.textContent = "Cargando...";
  lista.textContent = "";

  await new Promise((resolve) => requestAnimationFrame(resolve));
  await new Promise((resolve) => setTimeout(resolve, 3000));

  try {
    const respuesta = await fetch("api/tareas.php");
    const tareas = await respuesta.json();

    if (tareas.length === 0) {
      estado.textContent = "No hay tareas";
      return;
    }

    estado.textContent = "Tareas encontradas";

    for (const tarea of tareas) {
      const li = document.createElement("li");
      li.textContent = tarea;
      lista.appendChild(li);
    }
  } catch (error) {
    estado.textContent = "Error al consultar las tareas";
  }
});
