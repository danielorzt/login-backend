const loginForm = document.getElementById('loginForm');
const mensajeDiv = document.getElementById('mensaje');

loginForm.addEventListener('submit', async function (event) {
  event.preventDefault();

  const usernameInput = document.getElementById('username').value;
  const passwordInput = document.getElementById('password').value;

  try {
    const response = await fetch('login.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        username: usernameInput,
        password: passwordInput
      })
    });

    const data = await response.json();

    if (response.status === 200) {
      mensajeDiv.innerHTML = '✅ Inicio de sesión exitoso';
    } else {
      mensajeDiv.innerHTML = '❌ Inicio de sesión fallido. Verifica tus credenciales.';
    }
  } catch (error) {
    console.error('Error al iniciar sesión:', error);
    mensajeDiv.innerHTML = '⚠️ Error de conexión con el servidor.';
  }
});