const formulario = document.getElementById("formulario");

formulario.addEventListener("submit", async (e) => {
  e.preventDefault();

  const nombre = document.getElementById("nombre").value;
  const email = document.getElementById("email").value;

  const r = await fetch("api/eco-json.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      nombre: nombre,
      email: 'ana',
    }),
  });
  const cuerpo = await r.json();

  const mensaje = document.getElementById("mensaje");
  mensaje.textContent = cuerpo.datos;
});
