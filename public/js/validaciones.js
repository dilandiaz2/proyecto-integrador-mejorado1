// Validacion basica en el cliente antes de enviar los formularios de autenticacion.
document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.querySelector('.formulario');
    if (!formulario) return;

    formulario.addEventListener('submit', (evento) => {
        const campoPassword = formulario.querySelector('#password');
        if (campoPassword && campoPassword.value.length < 6) {
            evento.preventDefault();
            alert('La contrasena debe tener al menos 6 caracteres.');
            campoPassword.focus();
        }
    });
});
