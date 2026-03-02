const BASE = location.pathname
  .replace(/\/(iniciar-sesion|perfil)\/?$/, "")
  .replace(/\/$/, "");
const AUTH_BASE = `${BASE}/backend/auth-service/public/index.php`;
const CONSULTA_BASE = `${BASE}/backend/consulta-service/public/index.php`;
const INSCRIPCION_BASE = `${BASE}/backend/inscripcion-service/public/index.php`;

const token = localStorage.getItem("tg_token") || "";
if (!token) location.href = `${BASE}/iniciar-sesion`;

// Toast System
function showToast(message, type = 'error') {
  const container = document.getElementById('toastContainer');
  const toast = document.createElement('div');
  const bgClass = type === 'success' ? 'bg-green-900/90 border-green-700' : 'bg-red-900/90 border-red-700';
  const textClass = type === 'success' ? 'text-green-100' : 'text-red-100';
  const icon = type === 'success' 
      ? '<i class="fa-solid fa-check w-5 h-5"></i>'
      : '<i class="fa-solid fa-exclamation-circle w-5 h-5"></i>';

  toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-lg border shadow-lg backdrop-blur-sm transform transition-all duration-300 translate-x-full opacity-0 ${bgClass} ${textClass} max-w-sm`;
  toast.innerHTML = `
      ${icon}
      <span class="text-sm font-medium">${message}</span>
  `;

  container.appendChild(toast);
  
  // Animate in
  requestAnimationFrame(() => {
      toast.classList.remove('translate-x-full', 'opacity-0');
  });

  // Remove after delay
  setTimeout(() => {
      toast.classList.add('translate-x-full', 'opacity-0');
      setTimeout(() => toast.remove(), 300);
  }, 4000);
}

document.getElementById("btnSalir").addEventListener("click", async () => {
  const btn = document.getElementById("btnSalir");
  const original = btn.innerHTML;
  btn.innerHTML = '<span class="text-neutral-400">Saliendo...</span>';
  try {
      await fetch(`${AUTH_BASE}/v1/logout`, { method: "POST", headers: { "Authorization": `Bearer ${token}` } });
  } catch(e) {}
  localStorage.removeItem("tg_token");
  location.href = `${BASE}/iniciar-sesion`;
});

async function cargarPerfil() {
  try {
      // Add skeleton classes if not present (initial load)
      
      const res = await fetch(`${CONSULTA_BASE}/v1/mi-perfil`, {
      headers: { "Accept": "application/json", "Authorization": `Bearer ${token}` }
      });
      
      if (!res.ok) {
          if (res.status === 401) {
              localStorage.removeItem("tg_token");
              location.href = `${BASE}/iniciar-sesion`;
              return;
          }
          throw new Error("Error cargando perfil");
      }

      const data = await res.json();

      // Remove skeletons
      document.querySelectorAll('.skeleton-text, .skeleton-badge').forEach(el => {
          el.classList.remove('skeleton-text', 'skeleton-badge', 'min-w-[150px]', 'min-h-[28px]', 'bg-neutral-800');
      });

      // Actualizar datos
      document.getElementById("socioNombre").textContent = `${data.socio.nombres} ${data.socio.apellidos}`;
      document.getElementById("socioNombreDisplay").textContent = data.socio.nombres.split(' ')[0];
      document.getElementById("socioTelefono").textContent = data.socio.telefono || "No registrado";
      document.getElementById("socioEmail").textContent = data.socio.email || "No registrado";

      // Membresía badge logic
      const estado = data.membresia.estado;
      const badge = document.getElementById("membresiaBadge");
      badge.textContent = estado;
      
      // Reset classes
      badge.className = "px-6 py-2 rounded-full text-sm font-black uppercase tracking-widest mb-8 border transition-all duration-300 transform hover:scale-105 shadow-lg";
      
      if (estado.toLowerCase() === 'activa') {
          badge.classList.add("bg-green-900/20", "text-green-400", "border-green-500/50", "shadow-green-900/20");
      } else {
          badge.classList.add("bg-red-900/20", "text-red-400", "border-red-500/50", "shadow-red-900/20");
      }

      document.getElementById("membresiaVence").textContent = data.membresia.fecha_vencimiento || "-";
      document.getElementById("membresiaTipo").textContent = data.membresia.tipo || "-";

      // Lista inscritos
      const ul = document.getElementById("listaInscritos");
      ul.innerHTML = "";
      
      if (data.horarios_inscritos.length === 0) {
          ul.innerHTML = `
              <li class="col-span-full flex flex-col items-center justify-center py-12 text-neutral-500 border-2 border-dashed border-titan-border rounded-xl bg-neutral-900/30">
                  <i class="fa-solid fa-clock text-5xl mb-4 opacity-30"></i>
                  <p class="text-sm font-medium">No tienes entrenamientos programados.</p>
                  <p class="text-xs mt-1 opacity-70">¡Inscríbete arriba para comenzar!</p>
              </li>
          `;
      } else {
          for (const h of data.horarios_inscritos) {
              const li = document.createElement("li");
              li.className = "bg-neutral-900/80 backdrop-blur border border-titan-border p-5 rounded-xl flex items-center justify-between group hover:border-red-600 hover:bg-neutral-900 hover:shadow-[0_4px_20px_rgba(220,38,38,0.1)] transition-all duration-300 transform hover:-translate-y-1";
              li.innerHTML = `
                  <div>
                      <p class="text-white font-bold text-lg group-hover:text-red-500 transition-colors">${h.nombre_clase}</p>
                      <p class="text-neutral-400 text-sm flex items-center gap-3 mt-1">
                          <span class="uppercase text-[10px] font-bold bg-neutral-800 px-2 py-1 rounded text-neutral-300 border border-neutral-700">${h.dia_semana}</span>
                          <span class="font-mono text-xs">${h.hora_inicio} - ${h.hora_fin}</span>
                      </p>
                  </div>
                  <button type="button" data-id-horario="${h.id_horario}" class="btnDesinscribir h-12 w-12 rounded-full bg-neutral-800 border border-neutral-700 flex items-center justify-center group-hover:bg-red-600 group-hover:border-red-500 transition-all duration-300 shadow-lg" aria-label="Desinscribirse">
                      <i class="fa-solid fa-xmark h-6 w-6 text-neutral-500 group-hover:text-white transition-colors flex items-center justify-center"></i>
                  </button>
              `;
              ul.appendChild(li);
          }
      }

  } catch (e) {
      console.error(e);
      showToast("Error al cargar perfil", "error");
  }
}

async function cargarHorariosDisponibles() {
  try {
      const res = await fetch(`${INSCRIPCION_BASE}/v1/horarios-disponibles`, { headers: { "Accept": "application/json" }});
      const data = await res.json().catch(() => ({}));
      const select = document.getElementById("selectHorario");
      select.innerHTML = "";
      
      const horarios = data.horarios || [];
      
      if (horarios.length === 0) {
          const opt = document.createElement("option");
          opt.textContent = "No hay horarios disponibles";
          select.appendChild(opt);
          const btn = document.getElementById("btnInscribir");
          btn.disabled = true;
          btn.classList.add("opacity-50", "cursor-not-allowed");
      } else {
          const defaultOpt = document.createElement("option");
          defaultOpt.textContent = "Selecciona un horario...";
          defaultOpt.value = "";
          select.appendChild(defaultOpt);

          horarios.forEach(h => {
              const opt = document.createElement("option");
              opt.value = h.id_horario;
              opt.textContent = `${h.nombre_clase} | ${h.dia_semana} ${h.hora_inicio} (${h.cupos_disponibles} cupos)`;
              select.appendChild(opt);
          });
          
          const btn = document.getElementById("btnInscribir");
          btn.disabled = false;
          btn.classList.remove("opacity-50", "cursor-not-allowed");
      }
  } catch (e) {
      console.error(e);
      showToast("Error cargando horarios", "error");
  }
}

document.getElementById("btnInscribir").addEventListener("click", async () => {
  const btn = document.getElementById("btnInscribir");
  const select = document.getElementById("selectHorario");
  
  if (!select.value) {
      showToast("Por favor selecciona un horario", "error");
      select.focus();
      return;
  }

  const originalText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin -ml-1 mr-3 h-5 w-5 text-white inline"></i> Procesando...';

  try {
      const idHorario = parseInt(select.value, 10);
      
      const res = await fetch(`${INSCRIPCION_BASE}/v1/inscripciones`, {
          method: "POST",
          headers: { "Content-Type": "application/json", "Accept": "application/json", "Authorization": `Bearer ${token}` },
          body: JSON.stringify({ id_horario: idHorario })
      });
      
      const data = await res.json().catch(() => ({}));
      
      if (!res.ok) {
          throw new Error(data.mensaje || "No se pudo inscribir");
      }

      showToast("¡Inscripción exitosa! A entrenar.", "success");
      
      // Recargar datos
      await Promise.all([cargarPerfil(), cargarHorariosDisponibles()]);

  } catch (err) {
      showToast(err.message, "error");
  } finally {
      btn.disabled = false;
      btn.innerHTML = originalText;
  }
});

document.getElementById("listaInscritos").addEventListener("click", async (e) => {
  const btn = e.target.closest(".btnDesinscribir");
  if (!btn) return;

  const idHorario = parseInt(btn.getAttribute("data-id-horario") || "0", 10);
  if (!idHorario) return;

  if (!confirm("¿Quieres desinscribirte de este entrenamiento?")) return;

  const original = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin h-6 w-6 text-white flex items-center justify-center"></i>';

  try {
      const res = await fetch(`${INSCRIPCION_BASE}/v1/inscripciones/cancelar`, {
          method: "POST",
          headers: { "Content-Type": "application/json", "Accept": "application/json", "Authorization": `Bearer ${token}` },
          body: JSON.stringify({ id_horario: idHorario })
      });

      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
          if (res.status === 401) {
              localStorage.removeItem("tg_token");
              location.href = `${BASE}/iniciar-sesion`;
              return;
          }
          throw new Error(data.mensaje || "No se pudo desinscribir");
      }

      showToast("Te desinscribiste del entrenamiento.", "success");
      await Promise.all([cargarPerfil(), cargarHorariosDisponibles()]);
  } catch (err) {
      showToast(err.message, "error");
  } finally {
      btn.disabled = false;
      btn.innerHTML = original;
  }
});

(async () => {
  await cargarPerfil();
  await cargarHorariosDisponibles();
})();
