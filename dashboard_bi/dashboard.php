
<?php

require_once __DIR__ . '/../assets/header_A.php';

?>
<link rel="stylesheet"href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="css/dashboard.css">


<div class="dashboard-container">

    <!-- FILTROS -->

    <div class="filtros-panel">

        <select id="fMarca">
            <option value="">Todas las marcas</option>
        </select>

        <select id="fCategoria">
            <option value="">Todas las categorías</option>
        </select>

        <select id="fUbicacion">
            <option value="">Todas las ubicaciones</option>
        </select>

        <select id="fEstado">
            <option value="">Todos los estados</option>
        </select>

        <button
        class="btn-limpiar"
        onclick="limpiarFiltros()">

            Limpiar

        </button>

    </div>
        <!-- BOTONES -->
<div class="dashboard-actions">

    <button id="btnTabla" class="dashboard-btn active" onclick="mostrarTabla()">

        Ver Tabla

    </button>

    <button id="btnGraficos" class="dashboard-btn"
        onclick="mostrarGraficos()">

        Ver Gráficos

    </button>

</div>
    <!-- KPIS -->

        <div id="kpisContainer">
            <div class="kpi-grid">

                <div class="kpi-card">
                    <span class="kpi-title">Total Activos</span>
                    <h2 id="total_activos">0</h2>
                </div>

                <div class="kpi-card">
                    <span class="kpi-title">Activos Asignados</span>
                    <h2 id="asignados">0</h2>
                </div>

                <div class="kpi-card">
                    <span class="kpi-title">En Bodega</span>
                    <h2 id="sin_asignar">0</h2>
                </div>

                <div class="kpi-card">
                    <span class="kpi-title">Responsables</span>
                    <h2 id="responsables">0</h2>
             </div>

                <div class="kpi-card">
                    <span class="kpi-title">Suministros</span>
                    <h2 id="suministros">0</h2>
                </div>

        </div>


    <!-- GRÁFICOS -->
    <div id="graficosContainer">

        <div class="charts-grid">

            <div class="chart-card">
                <h3>Activos por Categoría</h3>
                <div id="chartCategoria"></div>
            </div>

            <div class="chart-card">
                <h3>Activos por Marca</h3>
                <div id="chartMarca"></div>
            </div>

            <div class="chart-card">
                <h3>Activos por Ubicación</h3>
                <div id="chartUbicacion"></div>
            </div>

         <div class="chart-card">
                <h3>Asignaciones por Mes</h3>
                <div id="chartAsignaciones"></div>
         </div>

         <div class="chart-card full-width">
                <h3>Stock de Suministros</h3>
                <div id="chartSuministros"></div>
            </div>

     </div>
    </div>
    <!-- TABLA -->

    <div id="tablaContainer" style="display:none;">


<div class="dashboard-card">

    <div class="dashboard-card-header">

        <h3>Detalle de Activos</h3>

    </div>

    <div class="dashboard-card-body">


             
                <table id="tablaActivos" class="dashboard-table display">

    
                    <thead>
                        <tr>

                            <th>Serial</th>
                            <th>Marca</th>
                            <th>Modelo</th>
                            <th>Categoría</th>
                            <th>Ubicación</th>
                            <th>Estado</th>
                            <th>Responsable</th>
                            <th>Cédula</th>
                        </tr>
                    </thead>

                    <tbody></tbody>

                </table>

            </div>

        </div>

    </div>
</div>
<!-- LIBRERÍAS -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="js/dashboard.js"></script>

<?php

require_once __DIR__ . '/../assets/footer.php';

?>