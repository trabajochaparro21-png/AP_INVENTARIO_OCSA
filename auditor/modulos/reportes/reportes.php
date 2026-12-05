<?php

require_once __DIR__ . '/../../../assets/header_A.php';

?>

<link rel="stylesheet" href="css/reportes.css">

<div class="container-fluid">

    <div class="page-header">

        <h2>
            Gestión de Reportes y Plantillas Excel
        </h2>

        <small>
            Exportación, generación de plantillas y carga masiva de datos
        </small>

    </div>

    <div class="card card-custom">

        <div class="card-body">

            <!-- TABLAS -->

            <div class="mb-3">

                <label class="form-label">
                    Tabla
                </label>

                <select
                id="tabla"
                class="form-select">

                    <option value="">
                        Seleccione una tabla
                    </option>

                </select>

            </div>

            <!-- CAMPOS -->

            <div class="mb-3">

                <label class="form-label">
                    Campos
                </label>

                <div class="check-todos">

                    <input
                    type="checkbox"
                    id="seleccionarTodo">

                    <label for="seleccionarTodo">
                        Seleccionar todos los campos
                    </label>

                </div>

                <div
                id="campos"
                class="campos-container">

                </div>

            </div>

            <!-- BOTONES -->

            <div class="d-flex gap-2 flex-wrap">

                <button
                class="btn btn-empresa btn-reporte"
                onclick="generarReporte()">

                    📊 Generar Reporte

                </button>

                <button
                class="btn btn-empresa btn-plantilla"
                onclick="generarPlantilla()">

                    📄 Generar Plantilla

                </button>

            </div>

            <!-- CARGA MASIVA -->

            <div class="seccion">

                <h5>
                    Carga Masiva de Información
                </h5>

                <form
                id="formCarga"
                action="ajax/cargar_plantilla.php"
                method="POST"
                enctype="multipart/form-data">

                    <input
                    type="hidden"
                    id="tablaCarga"
                    name="tabla">

                    <input
                    type="file"
                    name="excel"
                    class="form-control"
                    accept=".xlsx,.xls"
                    required>

                    <br>

                    <button
                    type="submit"
                    class="btn btn-empresa btn-carga">

                        ⬆ Cargar Plantilla

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<script src="js/reportes.js"></script>

<?php

require_once __DIR__ . '/../../../assets/footer.php';

?>