document.addEventListener("DOMContentLoaded", () => {
    
    const tablaBody = document.querySelector("#tablaSuministros tbody");
    const formAgregar = document.querySelector("#formAgregar");
    const formMovimiento = document.querySelector("#formMovimiento");

    const modalMovimiento = document.getElementById("modalMovimiento");
    const modalHistorial = document.getElementById("modalHistorial");

    const cerrarMovimiento = modalMovimiento?.querySelector(".cerrar");
    const cerrarHistorial = modalHistorial?.querySelector(".cerrarHistorial");

    const tablaHistorialBody = document.querySelector("#tablaHistorial tbody");

    const btnNuevoRegistro = document.getElementById("btnNuevoRegistro");
    const seccionRegistro = document.getElementById("seccionRegistro");
    const btnCancelarEdicion = document.getElementById("btnCancelarEdicion");
    const tituloFormulario = document.getElementById("tituloFormulario");
    const btnGuardar = document.getElementById("btnGuardar");

    const buscador = document.getElementById("buscadorSuministro");
    const filtroStockBajo = document.getElementById("filtroStockBajo");
    const userRole = window.USER_ROLE || "BASICO";
    

    let suministrosGlobal = [];
    let modoEdicion = false;

    /* =========================
       UTILIDADES
    ========================= */
    function abrirModal(modal) {
        if (!modal) return;
        modal.style.display = "flex";
        modal.classList.add("show");
    }

    function cerrarModal(modal) {
        if (!modal) return;
        modal.style.display = "none";
        modal.classList.remove("show");
    }

    function escapeHTML(text) {
        if (text === null || text === undefined) return "";
        return String(text)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    async function fetchJSON(url, options = {}) {
        const response = await fetch(url, options);

        let data;
        try {
            data = await response.json();
        } catch {
            throw new Error("La respuesta del servidor no es JSON válido.");
        }

        if (!response.ok) {
            throw new Error(data.message || `Error HTTP ${response.status}`);
        }

        return data;
    }

    function showToast(message, type = "success") {
        const container = document.getElementById("toastContainer");
        const toast = document.createElement("div");

        toast.className = `toast toast-${type}`;
        toast.textContent = message;

        container.appendChild(toast);

        setTimeout(() => {
            toast.classList.add("show");
        }, 50);

        setTimeout(() => {
            toast.classList.remove("show");
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    function resetFormulario() {
        formAgregar.reset();
        document.getElementById("edit_id").value = "";
        document.getElementById("cantidad").value = 0;
        document.getElementById("stock_minimo").value = 0;

        modoEdicion = false;
        tituloFormulario.textContent = "Agregar Nuevo Suministro";
        btnGuardar.textContent = "Guardar";
        btnCancelarEdicion.style.display = "none";
    }

    function abrirFormulario() {
        seccionRegistro.style.display = "block";
    }

    function cerrarFormulario() {
        seccionRegistro.style.display = "none";
        resetFormulario();
    }

    function obtenerEstado(cantidad, stockMinimo) {
        cantidad = Number(cantidad);
        stockMinimo = Number(stockMinimo);

        if (cantidad <= 0) {
            return { texto: "Agotado", clase: "estado-agotado" };
        }

        if (cantidad <= stockMinimo) {
            return { texto: "Bajo Stock", clase: "estado-bajo" };
        }

        return { texto: "Normal", clase: "estado-normal" };
    }

    /* =========================
       RENDER TABLA
    ========================= */
function renderTabla() {
    const textoBusqueda = (buscador.value || "").toLowerCase().trim();
    const soloStockBajo = filtroStockBajo.checked;

    let filtrados = [...suministrosGlobal];

    if (textoBusqueda) {
        filtrados = filtrados.filter(s =>
            (s.nombre || "").toLowerCase().includes(textoBusqueda)
        );
    }

    if (soloStockBajo) {
        filtrados = filtrados.filter(s =>
            Number(s.cantidad) <= Number(s.stock_minimo)
        );
    }

    tablaBody.innerHTML = "";

    if (filtrados.length === 0) {
        tablaBody.innerHTML = `
            <tr>
                <td colspan="7" style="text-align:center;">No se encontraron registros.</td>
            </tr>
        `;
        return;
    }

    const rows = filtrados.map(s => {
        const estado = obtenerEstado(s.cantidad, s.stock_minimo);

        let botones = `
            <button type="button" data-id="${escapeHTML(s.id)}" class="btn btn-sm btn-info histBtn">📜</button>
        `;

        // SOLO ROOT y ADMIN
        if (userRole === "ROOT" || userRole === "ADMIN") {
            botones += `
                <button type="button" data-id="${escapeHTML(s.id)}" class="btn btn-sm btn-primary movBtn">🔄</button>
                <button type="button" data-id="${escapeHTML(s.id)}" class="btn btn-sm btn-warning editBtn">✏️</button>
            `;
        }

        // SOLO ROOT
        if (userRole === "ROOT") {
            botones += `
                <button type="button" data-id="${escapeHTML(s.id)}" class="btn btn-sm btn-danger delBtn">🗑️</button>
            `;
        }

        return `
            <tr>
                <td>${escapeHTML(s.id)}</td>
                <td>${escapeHTML(s.nombre)}</td>
                <td>${escapeHTML(s.cantidad)}</td>
                <td>${escapeHTML(s.stock_minimo)}</td>
                <td>${escapeHTML(s.ubicacion || "-")}</td>
                <td><span class="badge ${estado.clase}">${estado.texto}</span></td>
                <td class="acciones">${botones}</td>
            </tr>
        `;
    }).join("");

    tablaBody.innerHTML = rows;
}

    /* =========================
       CARGAR SUMINISTROS
    ========================= */
    async function cargarSuministros() {
        try {
            tablaBody.innerHTML = `
                <tr>
                    <td colspan="7" style="text-align:center;">Cargando suministros...</td>
                </tr>
            `;

            const data = await fetchJSON("api/get_suministros.php");

            if (!Array.isArray(data)) {
                throw new Error("Formato de datos inválido.");
            }

            suministrosGlobal = data;
            renderTabla();
            actualizarDashboard();           
        } catch (error) {
            console.error(error);
            tablaBody.innerHTML = `
                <tr>
                    <td colspan="7" style="text-align:center;color:red;">Error al cargar suministros.</td>
                </tr>
            `;
            showToast(error.message || "Error al cargar suministros", "error");
        }
    }

    /* =========================
       EVENTOS GENERALES
    ========================= */
    btnNuevoRegistro?.addEventListener("click", () => {
        if (seccionRegistro.style.display === "none" || seccionRegistro.style.display === "") {
            abrirFormulario();
        } else {
            cerrarFormulario();
        }
    });

    btnCancelarEdicion?.addEventListener("click", () => {
        cerrarFormulario();
    });

    buscador?.addEventListener("input", renderTabla);
    filtroStockBajo?.addEventListener("change", renderTabla);

    /* =========================
       CLICK DELEGADO
    ========================= */
    document.addEventListener("click", async (e) => {
        const movBtn = e.target.closest(".movBtn");
        const histBtn = e.target.closest(".histBtn");
        const editBtn = e.target.closest(".editBtn");
        const delBtn = e.target.closest(".delBtn");

        /* MOVIMIENTO */
        if (movBtn) {
            document.getElementById("suministro_id").value = movBtn.dataset.id;
            abrirModal(modalMovimiento);
            return;
        }

        /* HISTORIAL */
        if (histBtn) {
            const id = histBtn.dataset.id;

            tablaHistorialBody.innerHTML = `
                <tr><td colspan="7" style="text-align:center;">Cargando historial...</td></tr>
            `;

            abrirModal(modalHistorial);

            try {
                const data = await fetchJSON(`api/get_historial.php?suministro_id=${encodeURIComponent(id)}`);

                if (!Array.isArray(data) || data.length === 0) {
                    tablaHistorialBody.innerHTML = `
                        <tr><td colspan="7" style="text-align:center;">No hay movimientos registrados.</td></tr>
                    `;
                    return;
                }

                tablaHistorialBody.innerHTML = data.map(m => `
                    <tr>
                        <td>${escapeHTML(m.fecha_movimiento)}</td>
                        <td class="tipo-${escapeHTML(m.tipo_movimiento)}">${escapeHTML(m.tipo_movimiento)}</td>
                        <td>${escapeHTML(m.cantidad)}</td>
                        <td>${escapeHTML(m.cantidad_anterior)}</td>
                        <td>${escapeHTML(m.cantidad_nueva)}</td>
                        <td>${escapeHTML(m.observacion || "-")}</td>
                        <td>${escapeHTML(m.usuario || "Sistema")}</td>
                    </tr>
                `).join("");
            } catch (error) {
                console.error(error);
                tablaHistorialBody.innerHTML = `
                    <tr><td colspan="7" style="text-align:center;color:red;">Error al cargar historial.</td></tr>
                `;
                showToast(error.message || "Error al cargar historial", "error");
            }
            return;
        }

        /* EDITAR */
        if (editBtn) {
            const id = Number(editBtn.dataset.id);
            const suministro = suministrosGlobal.find(s => Number(s.id) === id);

            if (!suministro) {
                showToast("No se encontró el suministro a editar.", "error");
                return;
            }

            document.getElementById("edit_id").value = suministro.id;
            document.getElementById("nombre").value = suministro.nombre || "";
            document.getElementById("cantidad").value = suministro.cantidad ?? 0;
            document.getElementById("stock_minimo").value = suministro.stock_minimo ?? 0;
            document.getElementById("ubicacion").value = suministro.ubicacion || "";

            modoEdicion = true;
            tituloFormulario.textContent = "Editar Suministro";
            btnGuardar.textContent = "Actualizar";
            btnCancelarEdicion.style.display = "inline-block";

            abrirFormulario();
            window.scrollTo({ top: 0, behavior: "smooth" });
            return;
        }

        /* ELIMINAR */
        if (delBtn) {
            const id = delBtn.dataset.id;

            const confirmar = confirm("¿Seguro que deseas eliminar este suministro?\n\nTambién se eliminará su historial si tienes restricción en cascada o deberás limpiar primero sus movimientos.");
            if (!confirmar) return;

            try {
                const formData = new FormData();
                formData.append("id", id);

                const result = await fetchJSON("api/eliminar_suministro.php", {
                    method: "POST",
                    body: formData
                });

                showToast(result.message || "Suministro eliminado correctamente.");
                await cargarSuministros();

                // Si estaba editando el mismo, resetear
                if (Number(document.getElementById("edit_id").value) === Number(id)) {
                    cerrarFormulario();
                }
            } catch (error) {
                console.error(error);
                showToast(error.message || "Error al eliminar suministro", "error");
            }
        }
    });

    /* =========================
       GUARDAR / EDITAR SUMINISTRO
    ========================= */
    formAgregar?.addEventListener("submit", async (e) => {
        e.preventDefault();

        const submitBtn = formAgregar.querySelector("button[type='submit']");
        const originalText = submitBtn?.textContent;

        try {
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = modoEdicion ? "Actualizando..." : "Guardando...";
            }

            const formData = new FormData(formAgregar);
            const url = modoEdicion ? "api/editar_suministro.php" : "api/guardar_suministro.php";

            const result = await fetchJSON(url, {
                method: "POST",
                body: formData
            });

            showToast(result.message || (modoEdicion ? "Suministro actualizado correctamente." : "Suministro guardado correctamente."));
            resetFormulario();
            await cargarSuministros();

            if (!modoEdicion) {
                formAgregar.reset();
                document.getElementById("cantidad").value = 0;
                document.getElementById("stock_minimo").value = 0;
            } else {
                cerrarFormulario();
            }

        } catch (error) {
            console.error(error);
            showToast(error.message || "Error al guardar suministro", "error");
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText || "Guardar";
            }
        }
    });

    /* =========================
       REGISTRAR MOVIMIENTO
    ========================= */
    formMovimiento?.addEventListener("submit", async (e) => {
        e.preventDefault();

        const submitBtn = formMovimiento.querySelector("button[type='submit']");
        const originalText = submitBtn?.textContent;

        try {
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = "Registrando...";
            }

            const formData = new FormData(formMovimiento);

            const result = await fetchJSON("api/registrar_movimiento.php", {
                method: "POST",
                body: formData
            });

            cerrarModal(modalMovimiento);
            formMovimiento.reset();
            showToast(result.message || "Movimiento registrado correctamente.");
            await cargarSuministros();
        } catch (error) {
            console.error(error);
            showToast(error.message || "Error al registrar movimiento", "error");
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText || "Registrar";
            }
        }
    });

    /* =========================
       CERRAR MODALES
    ========================= */
    cerrarMovimiento?.addEventListener("click", () => cerrarModal(modalMovimiento));
    cerrarHistorial?.addEventListener("click", () => cerrarModal(modalHistorial));

    window.addEventListener("click", (e) => {
        if (e.target === modalMovimiento) cerrarModal(modalMovimiento);
        if (e.target === modalHistorial) cerrarModal(modalHistorial);
    });

    /* =========================
       INICIAL
    ========================= */
    cerrarModal(modalMovimiento);
    cerrarModal(modalHistorial);
    cargarSuministros();

/* =========================
   DASHBOARD SIN GRÁFICOS (NUEVO)
========================= */

function actualizarDashboard() {
    if (!Array.isArray(suministrosGlobal) || suministrosGlobal.length === 0) return;

    // TOTAL DE CANTIDADES
    const totalCantidad = suministrosGlobal.reduce((total, s) => {
        return total + Number(s.cantidad);
    }, 0);

    // TOTAL DE REGISTROS
    const totalRegistros = suministrosGlobal.length;

    // MOSTRAR
    document.getElementById("totalCantidad").textContent = totalCantidad;
    document.getElementById("totalRegistros").textContent = totalRegistros + " registros";
    // MAYOR
    const mayor = suministrosGlobal.reduce((a, b) =>
        Number(a.cantidad) > Number(b.cantidad) ? a : b
    );

    // MENOR
    const menor = suministrosGlobal.reduce((a, b) =>
        Number(a.cantidad) < Number(b.cantidad) ? a : b
    );

    // STOCK BAJO
    const stockBajo = suministrosGlobal.filter(s =>
        Number(s.cantidad) <= Number(s.stock_minimo)
    ).length;

    document.getElementById("mayorStock").textContent = `${mayor.nombre} (${mayor.cantidad})`;
    document.getElementById("menorStock").textContent = `${menor.nombre} (${menor.cantidad})`;
    document.getElementById("stockBajo").textContent = stockBajo;
}
});