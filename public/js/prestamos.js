// Modulo de Prestamos: consume api/prestamos.php usando Fetch API.
// Realiza el CRUD completo (listar, crear, actualizar, eliminar) sin recargar la pagina.

const URL_API = '../api/prestamos.php';

const cuerpoTabla       = document.getElementById('cuerpoTablaPrestamos');
const formPrestamo      = document.getElementById('formPrestamo');
const campoId           = document.getElementById('idPrestamo');
const campoLibro        = document.getElementById('idLibro');
const campoNombre       = document.getElementById('nombrePrestatario');
const campoFechaPrestamo = document.getElementById('fechaPrestamo');
const campoFechaDevolucion = document.getElementById('fechaDevolucion');
const campoEstado       = document.getElementById('estado');
const bloqueDevolucion  = document.getElementById('campoDevolucion');
const btnGuardar        = document.getElementById('btnGuardarPrestamo');
const btnCancelar       = document.getElementById('btnCancelarEdicion');
const mensaje           = document.getElementById('mensajePrestamo');

document.addEventListener('DOMContentLoaded', cargarPrestamos);
formPrestamo.addEventListener('submit', manejarEnvio);
btnCancelar.addEventListener('click', limpiarFormulario);

function mostrarMensaje(texto, tipo) {
    mensaje.textContent = texto;
    mensaje.className = 'mensaje-estado ' + tipo;
    setTimeout(() => { mensaje.textContent = ''; mensaje.className = 'mensaje-estado'; }, 4000);
}

// ---------- READ ----------
async function cargarPrestamos() {
    try {
        const respuesta = await fetch(URL_API, { method: 'GET' });
        const datos = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(datos.error || 'No se pudieron cargar los prestamos.');
        }
        pintarTabla(datos);
    } catch (error) {
        cuerpoTabla.innerHTML = `<tr><td colspan="7" class="celda-vacia">${error.message}</td></tr>`;
    }
}

function pintarTabla(prestamos) {
    if (!prestamos.length) {
        cuerpoTabla.innerHTML = '<tr><td colspan="7" class="celda-vacia">Aun no hay prestamos registrados.</td></tr>';
        return;
    }

    cuerpoTabla.innerHTML = '';
    prestamos.forEach((p) => {
        const fila = document.createElement('tr');

        const badgeClase = p.estado === 'devuelto' ? 'badge-verde' : 'badge-rojo';

        fila.innerHTML = `
            <td>${p.idPrestamo}</td>
            <td>${escaparHtml(p.tituloLibro)}</td>
            <td>${escaparHtml(p.nombrePrestatario)}</td>
            <td>${p.fechaPrestamo}</td>
            <td>${p.fechaDevolucion ?? '-'}</td>
            <td><span class="badge ${badgeClase}">${p.estado}</span></td>
            <td class="celda-acciones">
                <a href="#" data-id="${p.idPrestamo}" class="accion-editar">Editar</a>
                |
                <a href="#" data-id="${p.idPrestamo}" class="accion-eliminar">Eliminar</a>
            </td>
        `;
        cuerpoTabla.appendChild(fila);
    });

    document.querySelectorAll('.accion-editar').forEach((enlace) => {
        enlace.addEventListener('click', (e) => { e.preventDefault(); cargarParaEditar(e.target.dataset.id, prestamos); });
    });
    document.querySelectorAll('.accion-eliminar').forEach((enlace) => {
        enlace.addEventListener('click', (e) => { e.preventDefault(); eliminarPrestamo(e.target.dataset.id); });
    });
}

function escaparHtml(texto) {
    const div = document.createElement('div');
    div.textContent = texto ?? '';
    return div.innerHTML;
}

// ---------- CREATE / UPDATE ----------
async function manejarEnvio(evento) {
    evento.preventDefault();

    const esEdicion = campoId.value !== '';

    // En creacion se exige elegir libro; en edicion el libro ya viene fijo (campo bloqueado).
    if (!esEdicion && !campoLibro.value) {
        mostrarMensaje('Selecciona un libro.', 'error');
        return;
    }
    if (!campoNombre.value.trim() || !campoFechaPrestamo.value) {
        mostrarMensaje('Completa todos los campos obligatorios.', 'error');
        return;
    }

    try {
        let respuesta;
        if (esEdicion) {
            respuesta = await fetch(`${URL_API}?id=${campoId.value}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF_TOKEN },
                body: JSON.stringify({
                    nombrePrestatario: campoNombre.value.trim(),
                    fechaDevolucion: campoFechaDevolucion.value,
                    estado: campoEstado.value,
                }),
            });
        } else {
            respuesta = await fetch(URL_API, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF_TOKEN },
                body: JSON.stringify({
                    idLibro: campoLibro.value,
                    nombrePrestatario: campoNombre.value.trim(),
                    fechaPrestamo: campoFechaPrestamo.value,
                }),
            });
        }

        const datos = await respuesta.json();
        if (!respuesta.ok) throw new Error(datos.error || 'Ocurrio un error al guardar.');

        mostrarMensaje(datos.mensaje, 'exito');
        limpiarFormulario();
        cargarPrestamos();
    } catch (error) {
        mostrarMensaje(error.message, 'error');
    }
}

function cargarParaEditar(id, prestamos) {
    const p = prestamos.find((item) => String(item.idPrestamo) === String(id));
    if (!p) return;

    campoId.value = p.idPrestamo;

    // Aseguramos que el select muestre el libro correcto antes de bloquearlo
    campoLibro.value = p.idLibro;
    campoLibro.disabled = true;

    campoNombre.value = p.nombrePrestatario;
    campoFechaPrestamo.value = p.fechaPrestamo;
    campoFechaDevolucion.value = p.fechaDevolucion ?? '';
    campoEstado.value = p.estado;

    bloqueDevolucion.classList.remove('oculto');
    btnCancelar.classList.remove('oculto');
    btnGuardar.textContent = 'Actualizar prestamo';
    formPrestamo.scrollIntoView({ behavior: 'smooth' });
}

function limpiarFormulario() {
    formPrestamo.reset();
    campoId.value = '';
    campoLibro.disabled = false;
    bloqueDevolucion.classList.add('oculto');
    btnCancelar.classList.add('oculto');
    btnGuardar.textContent = 'Registrar prestamo';
}

// ---------- DELETE ----------
async function eliminarPrestamo(id) {
    if (!confirm('Seguro que deseas eliminar este prestamo?')) return;

    try {
        const respuesta = await fetch(`${URL_API}?id=${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-Token': CSRF_TOKEN },
        });
        const datos = await respuesta.json();
        if (!respuesta.ok) throw new Error(datos.error || 'No se pudo eliminar.');

        mostrarMensaje(datos.mensaje, 'exito');
        cargarPrestamos();
    } catch (error) {
        mostrarMensaje(error.message, 'error');
    }
}
