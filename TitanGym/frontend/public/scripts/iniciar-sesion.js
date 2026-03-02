const BASE = location.pathname
  .replace(/\/(iniciar-sesion|perfil)\/?$/, "")
  .replace(/\/$/, "");
const AUTH_BASE = `${BASE}/backend/auth-service/public/index.php`;

const form = document.getElementById("formLogin");
const mensaje = document.getElementById("mensaje");
const mensajeTexto = document.getElementById("mensajeTexto");

// Simple animation for button shimmer
tailwind.config.theme.extend.keyframes.shimmer = {
  '100%': { transform: 'translateX(100%)' }
};

form.addEventListener("submit", async (e) => {
  e.preventDefault();
  mensaje.classList.add("hidden");
  
  const btn = form.querySelector('button');
  const btnSpan = btn.querySelector('span');
  const originalContent = btnSpan.innerHTML;
  
  btn.disabled = true;
  btnSpan.innerHTML = '<i class="fa-solid fa-spinner fa-spin -ml-1 mr-3 text-white"></i> Validando...';
  btn.classList.add('opacity-75', 'cursor-not-allowed');

  const dni = document.getElementById("dni").value.trim();
  const contrasena = document.getElementById("contrasena").value;

  try {
    // Simulate slight delay for effect if too fast (optional, but feels better)
    const start = Date.now();
    
    const res = await fetch(`${AUTH_BASE}/v1/login`, {
      method: "POST",
      headers: { "Content-Type": "application/json", "Accept": "application/json" },
      body: JSON.stringify({ dni, contrasena }),
    });

    const data = await res.json().catch(() => ({}));
    
    if (!res.ok) {
      throw new Error(data.mensaje || "Credenciales inválidas");
    }

    // Ensure at least 500ms of loading state for UX
    const elapsed = Date.now() - start;
    if (elapsed < 500) await new Promise(r => setTimeout(r, 500 - elapsed));

    localStorage.setItem("tg_token", data.access_token);
    location.href = `${BASE}/perfil`;
  } catch (err) {
    mensajeTexto.textContent = err.message || "Error de conexión";
    mensaje.classList.remove("hidden");
    // Shake animation
    form.classList.add('animate-[shake_0.5s_ease-in-out]');
    setTimeout(() => form.classList.remove('animate-[shake_0.5s_ease-in-out]'), 500);
    
    btn.disabled = false;
    btnSpan.innerHTML = originalContent;
    btn.classList.remove('opacity-75', 'cursor-not-allowed');
  }
});

// Password toggle functionality
const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('contrasena');

togglePassword.addEventListener('click', function() {
  const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
  passwordInput.setAttribute('type', type);
  
  // Toggle icon
  const icon = this.querySelector('i');
  if (type === 'password') {
    icon.classList.remove('fa-eye-slash');
    icon.classList.add('fa-eye');
  } else {
    icon.classList.remove('fa-eye');
    icon.classList.add('fa-eye-slash');
  }
});