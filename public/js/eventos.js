// ── Consultar y editar eventos vía AJAX (fetch) ──────────────────────────────
// Consume api/EventoApi.php, que devuelve JSON. No se recarga la página al
// ver el detalle ni al guardar una edición.

document.addEventListener("DOMContentLoaded", function () {

  const modalVer = new bootstrap.Modal(document.getElementById("modalVerEvento"));
  const modalEditar = new bootstrap.Modal(document.getElementById("modalEditarEvento"));
  const cuerpoVer = document.getElementById("cuerpoVerEvento");
  const formEditar = document.getElementById("formEditarEvento");
  const alertaAjax = document.getElementById("alertaAjax");

  function mostrarAlerta(mensaje, tipo) {
    alertaAjax.className = "alert alert-" + tipo;
    alertaAjax.textContent = mensaje;
    alertaAjax.style.display = "block";
    window.scrollTo({ top: 0, behavior: "smooth" });
    setTimeout(() => { alertaAjax.style.display = "none"; }, 4000);
  }

  function actualizarFilaTabla(ev) {
    const fila = document.querySelector('tr[data-id="' + ev.id + '"]');
    if (!fila) return; // si no existe la fila (raro), no rompemos nada
    fila.querySelector(".col-nombre").textContent = ev.nombre;
    fila.querySelector(".col-categoria").textContent = ev.categoria.charAt(0).toUpperCase() + ev.categoria.slice(1);
    fila.querySelector(".col-lugar").textContent = ev.lugar;
    fila.querySelector(".col-estado").textContent = ev.estado.charAt(0).toUpperCase() + ev.estado.slice(1);
  }

  // ── CONSULTAR (botón "Ver") ────────────────────────────────────────────────
  document.querySelectorAll(".btn-ver-ajax").forEach(function (btn) {
    btn.addEventListener("click", async function () {
      const id = btn.dataset.id;
      cuerpoVer.innerHTML = '<p class="text-muted">Cargando...</p>';
      modalVer.show();

      try {
        const resp = await fetch("api/EventoApi.php?accion=obtener&id=" + id);
        const data = await resp.json();

        if (!data.ok) {
          cuerpoVer.innerHTML = '<p class="text-danger">' + data.mensaje + '</p>';
          return;
        }

        const ev = data.evento;
        cuerpoVer.innerHTML = `
          <h5>${ev.nombre}</h5>
          <p class="text-muted">${ev.descripcion ?? ''}</p>
          <p><strong>📅 Fecha:</strong> ${ev.fecha} &nbsp; <strong>🕐</strong> ${ev.hora_inicio}${ev.hora_fin ? ' — ' + ev.hora_fin : ''}</p>
          <p><strong>📍 Lugar:</strong> ${ev.lugar}</p>
          <p><strong>👥 Inscritos:</strong> ${ev.inscritos} / ${ev.cupo}</p>
          <p><strong>Estado:</strong> ${ev.estado} &nbsp; <strong>Categoría:</strong> ${ev.categoria}</p>
        `;
      } catch (err) {
        cuerpoVer.innerHTML = '<p class="text-danger">Error de conexión con el servidor.</p>';
      }
    });
  });

  // ── EDITAR: cargar datos en el modal (AJAX) ─────────────────────────────────
  document.querySelectorAll(".btn-editar-ajax").forEach(function (btn) {
    btn.addEventListener("click", async function () {
      const id = btn.dataset.id;

      try {
        const resp = await fetch("api/EventoApi.php?accion=obtener&id=" + id);
        const data = await resp.json();

        if (!data.ok) {
          mostrarAlerta(data.mensaje, "danger");
          return;
        }

        const ev = data.evento;
        formEditar.elements["id"].value = ev.id;
        formEditar.elements["nombre"].value = ev.nombre;
        formEditar.elements["descripcion"].value = ev.descripcion ?? "";
        formEditar.elements["categoria"].value = ev.categoria;
        formEditar.elements["estado"].value = ev.estado;
        formEditar.elements["fecha"].value = ev.fecha;
        formEditar.elements["hora_inicio"].value = (ev.hora_inicio ?? "").substring(0, 5);
        formEditar.elements["hora_fin"].value = (ev.hora_fin ?? "").substring(0, 5);
        formEditar.elements["lugar"].value = ev.lugar;
        formEditar.elements["cupo"].value = ev.cupo;

        modalEditar.show();
      } catch (err) {
        mostrarAlerta("Error de conexión con el servidor.", "danger");
      }
    });
  });

  // ── EDITAR: guardar cambios (AJAX, sin recargar la página) ──────────────────
  formEditar.addEventListener("submit", async function (e) {
    e.preventDefault();
    const btnGuardar = formEditar.querySelector('button[type="submit"]');
    btnGuardar.disabled = true;
    btnGuardar.textContent = "Guardando...";

    try {
      const formData = new FormData(formEditar);
      const resp = await fetch("api/EventoApi.php?accion=actualizar", {
        method: "POST",
        body: formData
      });
      const data = await resp.json();

      if (!data.ok) {
        mostrarAlerta(data.mensaje, "danger");
        return;
      }

      actualizarFilaTabla(data.evento);
      modalEditar.hide();
      mostrarAlerta("✅ " + data.mensaje, "success");

    } catch (err) {
      mostrarAlerta("Error de conexión con el servidor.", "danger");
    } finally {
      btnGuardar.disabled = false;
      btnGuardar.textContent = "Guardar cambios";
    }
  });

});
