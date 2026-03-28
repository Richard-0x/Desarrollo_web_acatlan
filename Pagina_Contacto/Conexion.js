const connection = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: '', 
    database: 'ptar_acatlan'
  });
  

  // Guardar mensaje en localStorage
document.querySelector('form').addEventListener('submit', function(e) {
  const mensaje = {
      nombre: document.getElementById('nombre').value,
      email: document.getElementById('email').value,
      mensaje: document.getElementById('mensaje').value
  };
  localStorage.setItem('ultimoMensaje', JSON.stringify(mensaje));
});

// Eliminar mensaje
function eliminarMensaje() {
  localStorage.removeItem('ultimoMensaje');
  alert('Mensaje eliminado del historial local.');
}