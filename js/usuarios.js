const modalOverlay = document.getElementById('modalOverlay');
const btnNuevoUsuario = document.getElementById('btnNuevoUsuario');
const btnCerrarModal = document.getElementById('btnCerrarModal');
const btnCancelarModal = document.getElementById('btnCancelarModal');
const formUsuario = document.getElementById('formUsuario');
const tablaUsuariosBody = document.getElementById('tablaUsuariosBody');

const modalTitulo = document.getElementById('modalTitulo');
const passwordHint = document.getElementById('passwordHint');

const campoId = document.getElementById('id');
const campoUsername = document.getElementById('username');
const campoCedula = document.getElementById('cedula');
const campoNombre = document.getElementById('nombre_completo');
const campoPassword = document.getElementById('password');
const campoConfirmPassword = document.getElementById('confirm_password');
const campoRol = document.getElementById('rolUsuario');
const campoEstado = document.getElementById('estadoUsuario');

const filtroBusqueda = document.getElementById('filtroBusqueda');
const filtroRol = document.getElementById('filtroRol');
const filtroEstado = document.getElementById('filtroEstado');
const btnFiltrar = document.getElementById('btnFiltrar');
const btnLimpiarFiltros = document.getElementById('btnLimpiarFiltros');

document.addEventListener('DOMContentLoaded', () => {
    cargarUsuarios();

    btnNuevoUsuario.addEventListener('click', abrirModalNuevo);
    btnCerrarModal.addEventListener('click', cerrarModal);
    btnCancelarModal.addEventListener('click', cerrarModal);

    modalOverlay.addEventListener('click', (e) => {
        if (e.target === modalOverlay) cerrarModal();
    });

    formUsuario.addEventListener('submit', guardarUsuario);

    btnFiltrar.addEventListener('click', cargarUsuarios);
    btnLimpiarFiltros.addEventListener('click', limpiarFiltros);

    filtroBusqueda.addEventListener('keyup', (e) => {
        if (e.key === 'Enter') cargarUsuarios();
    });
});

function abrirModalNuevo() {
    limpiarFormulario();
    modalTitulo.textContent = 'Nuevo Usuario';
    passwordHint.textContent = '*';
    campoPassword.required = true;
    campoConfirmPassword.required = true;
    modalOverlay.classList.add('active');
}

function cerrarModal() {
    modalOverlay.classList.remove('active');
}

function limpiarFormulario() {
    formUsuario.reset();
    campoId.value = '';
    campoEstado.value = '1';
}

function limpiarFiltros() {
    filtroBusqueda.value = '';
    filtroRol.value = '';
    filtroEstado.value = '';
    cargarUsuarios();
}

async function cargarUsuarios() {
    tablaUsuariosBody.innerHTML = `
        <tr>
            <td colspan="8" class="text-center">Cargando usuarios...</td>
        </tr>
    `;

    try {
        const params = new URLSearchParams({
            busqueda: filtroBusqueda.value.trim(),
            rol: filtroRol.value,
            estado: filtroEstado.value
        });

        const response = await fetch(`php/usuarios/listar.php?${params.toString()}`);
        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message || 'No se pudieron cargar los usuarios');
        }

        renderizarTabla(data.usuarios || []);
        actualizarStats(data.stats || {});
    } catch (error) {
        tablaUsuariosBody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center">Error al cargar usuarios</td>
            </tr>
        `;

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message
        });
    }
}

function actualizarStats(stats) {
    document.getElementById('totalUsuarios').textContent = stats.total ?? 0;
    document.getElementById('totalActivos').textContent = stats.activos ?? 0;
    document.getElementById('totalInactivos').textContent = stats.inactivos ?? 0;
}

function renderizarTabla(usuarios) {
    if (!usuarios.length) {
        tablaUsuariosBody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center">No hay usuarios para mostrar</td>
            </tr>
        `;
        return;
    }

    tablaUsuariosBody.innerHTML = usuarios.map(usuario => {
        const rolBadge = getRolBadge(usuario.rol);
        const estadoBadge = usuario.estado == 1
            ? '<span class="badge badge-activo">ACTIVO</span>'
            : '<span class="badge badge-inactivo">INACTIVO</span>';

        const fecha = usuario.fecha_creacion ? formatearFecha(usuario.fecha_creacion) : '-';

        return `
            <tr>
                <td>${escapeHtml(usuario.id)}</td>
                <td>${escapeHtml(usuario.username)}</td>
                <td>${escapeHtml(usuario.cedula || '-')}</td>
                <td>${escapeHtml(usuario.nombre_completo || '-')}</td>
                <td>${rolBadge}</td>
                <td>${estadoBadge}</td>
                <td>${fecha}</td>
                <td>
                    <div class="acciones-tabla">
                        <button class="btn-accion btn-editar" onclick="editarUsuario(${usuario.id})">Editar</button>
                        <button class="btn-accion btn-estado" onclick="cambiarEstado(${usuario.id}, ${usuario.estado})">
                            ${usuario.estado == 1 ? 'Inactivar' : 'Activar'}
                        </button>
                        <button class="btn-accion btn-eliminar" onclick="eliminarUsuario(${usuario.id})">Eliminar</button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function getRolBadge(rol) {
    switch (rol) {
        case 'ROOT':
            return '<span class="badge badge-root">ROOT</span>';
        case 'ADMIN':
            return '<span class="badge badge-admin">ADMIN</span>';
        default:
            return '<span class="badge badge-basico">BÁSICO</span>';
    }
}

function formatearFecha(fechaStr) {
    const fecha = new Date(fechaStr.replace(' ', 'T'));
    if (isNaN(fecha)) return fechaStr;

    return fecha.toLocaleString('es-CO', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
    });
}

async function editarUsuario(id) {
    try {
        const response = await fetch(`php/usuarios/obtener.php?id=${id}`);
        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message || 'No se pudo obtener el usuario');
        }

        const u = data.usuario;

        limpiarFormulario();
        modalTitulo.textContent = 'Editar Usuario';
        passwordHint.textContent = '(dejar vacío para conservar la actual)';
        campoPassword.required = false;
        campoConfirmPassword.required = false;

        campoId.value = u.id;
        campoUsername.value = u.username || '';
        campoCedula.value = u.cedula || '';
        campoNombre.value = u.nombre_completo || '';
        campoRol.value = u.rol || '';
        campoEstado.value = u.estado;

        modalOverlay.classList.add('active');
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message
        });
    }
}

async function guardarUsuario(e) {
    e.preventDefault();

    const id = campoId.value.trim();
    const username = campoUsername.value.trim();
    const cedula = campoCedula.value.trim();
    const nombre_completo = campoNombre.value.trim();
    const password = campoPassword.value;
    const confirm_password = campoConfirmPassword.value;
    const rol = campoRol.value;
    const estado = campoEstado.value;

    if (!username || !nombre_completo || !rol) {
        Swal.fire('Atención', 'Completa los campos obligatorios.', 'warning');
        return;
    }

    if (!id && !password) {
        Swal.fire('Atención', 'La contraseña es obligatoria al crear.', 'warning');
        return;
    }

    if (password || confirm_password) {
        if (password !== confirm_password) {
            Swal.fire('Atención', 'Las contraseñas no coinciden.', 'warning');
            return;
        }

        if (password.length < 6) {
            Swal.fire('Atención', 'La contraseña debe tener al menos 6 caracteres.', 'warning');
            return;
        }
    }

    const formData = new FormData();
    formData.append('id', id);
    formData.append('username', username);
    formData.append('cedula', cedula);
    formData.append('nombre_completo', nombre_completo);
    formData.append('password', password);
    formData.append('rol', rol);
    formData.append('estado', estado);

    try {
        const response = await fetch('php/usuarios/guardar.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message || 'No se pudo guardar');
        }

        Swal.fire({
            icon: 'success',
            title: 'Éxito',
            text: data.message,
            timer: 1800,
            showConfirmButton: false
        });

        cerrarModal();
        cargarUsuarios();
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message
        });
    }
}

async function cambiarEstado(id, estadoActual) {
    const nuevoEstado = estadoActual == 1 ? 0 : 1;
    const accion = nuevoEstado === 1 ? 'activar' : 'inactivar';

    const confirm = await Swal.fire({
        title: `¿Deseas ${accion} este usuario?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, continuar',
        cancelButtonText: 'Cancelar'
    });

    if (!confirm.isConfirmed) return;

    const formData = new FormData();
    formData.append('id', id);
    formData.append('estado', nuevoEstado);

    try {
        const response = await fetch('php/usuarios/cambiar_estado.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message || 'No se pudo cambiar el estado');
        }

        Swal.fire({
            icon: 'success',
            title: 'Actualizado',
            text: data.message,
            timer: 1500,
            showConfirmButton: false
        });

        cargarUsuarios();
    } catch (error) {
        Swal.fire('Error', error.message, 'error');
    }
}

async function eliminarUsuario(id) {
    const confirm = await Swal.fire({
        title: '¿Eliminar usuario?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#d33'
    });

    if (!confirm.isConfirmed) return;

    const formData = new FormData();
    formData.append('id', id);

    try {
        const response = await fetch('php/usuarios/eliminar.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message || 'No se pudo eliminar');
        }

        Swal.fire({
            icon: 'success',
            title: 'Eliminado',
            text: data.message,
            timer: 1500,
            showConfirmButton: false
        });

        cargarUsuarios();
    } catch (error) {
        Swal.fire('Error', error.message, 'error');
    }
}

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}