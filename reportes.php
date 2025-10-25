<?php
/**
 * Generador de Reportes - Área de Empaque
 * Exportar transferencias a Excel (CSV) y PDF
 */

require_once __DIR__ . '/models/Transferencia.php';
require_once __DIR__ . '/models/Trabajador.php';

$t = new Transferencia();
$tr = new Trabajador();

// Obtener transferencias y trabajadores
$transferencias = $t->listar(1000, 0);
$trabajadores = $tr->obtenerTodos();

// Calcular estadísticas
$stats = [
    'total' => count($transferencias),
    'pendiente' => 0,
    'enviado' => 0,
    'recibido' => 0,
    'completado' => 0
];

foreach ($transferencias as $row) {
    $estado = strtolower($row['estado'] ?? 'pendiente');
    if (isset($stats[$estado])) {
        $stats[$estado]++;
    }
}

function h($s) { return htmlspecialchars($s ?? ''); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empaque | Reportes y Exportación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/2/css/theme-orange.css">
    <link rel="stylesheet" href="/2/css/styles.css">
    <style>
        .export-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border-left: 4px solid;
            transition: all 0.3s;
        }
        .export-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        .export-card.excel { border-left-color: #107C41; }
        .export-card.pdf { border-left-color: #D83B01; }
        .export-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        .export-icon.excel { background: linear-gradient(135deg, #107C41, #33A65C); color: white; }
        .export-icon.pdf { background: linear-gradient(135deg, #D83B01, #FF6347); color: white; }
        .stat-mini {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin-bottom: 10px;
        }
        .stat-mini-number {
            font-size: 2rem;
            font-weight: bold;
            color: #FF8C00;
        }
        .stat-mini-label {
            font-size: 0.85rem;
            color: #6c757d;
        }
        .filter-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
    </style>
<style>
@keyframes gradientShift { 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }
body { background: linear-gradient(-45deg, #FF8C00, #FFB84D, #FFA500, #FF9933) !important; background-size: 400% 400% !important; animation: gradientShift 15s ease infinite !important; position: relative; overflow-x: hidden; }
body::before, body::after { content: ''; position: fixed; width: 400px; height: 400px; border-radius: 50%; opacity: 0.1; z-index: 0; }
body::before { background: radial-gradient(circle, white, transparent); top: -200px; left: -200px; animation: float 20s ease-in-out infinite; }
body::after { background: radial-gradient(circle, white, transparent); bottom: -200px; right: -200px; animation: float 25s ease-in-out infinite reverse; }
@keyframes float { 0%,100%{transform:translate(0,0) scale(1)} 25%{transform:translate(50px,-50px) scale(1.1)} 50%{transform:translate(-30px,30px) scale(0.9)} 75%{transform:translate(40px,20px) scale(1.05)} }
@keyframes fadeInDown { from{opacity:0;transform:translateY(-30px)} to{opacity:1;transform:translateY(0)} }
@keyframes fadeInUp { from{opacity:0;transform:translateY(30px) scale(0.95)} to{opacity:1;transform:translateY(0) scale(1)} }
@keyframes logoFloat { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
@keyframes slideIn { from{opacity:0;transform:translateX(-20px)} to{opacity:1;transform:translateX(0)} }
.header-card, .welcome-card { animation: fadeInDown 0.6s ease-out !important; position: relative; z-index: 10; }
.stat-card { animation: fadeInUp 0.6s ease-out backwards !important; }
.stat-card:nth-child(1) { animation-delay: 0.1s !important; }
.stat-card:nth-child(2) { animation-delay: 0.2s !important; }
.stat-card:nth-child(3) { animation-delay: 0.3s !important; }
.stat-card:nth-child(4) { animation-delay: 0.4s !important; }
.table-card, .form-card { animation: fadeInUp 0.6s ease-out 0.4s backwards !important; }
tbody tr { animation: slideIn 0.4s ease-out backwards; }
tbody tr:nth-child(1) { animation-delay: 0.6s; }
tbody tr:nth-child(2) { animation-delay: 0.65s; }
tbody tr:nth-child(3) { animation-delay: 0.7s; }
tbody tr:nth-child(4) { animation-delay: 0.75s; }
tbody tr:nth-child(5) { animation-delay: 0.8s; }
tbody tr:nth-child(6) { animation-delay: 0.85s; }
tbody tr:nth-child(7) { animation-delay: 0.9s; }
tbody tr:nth-child(8) { animation-delay: 0.95s; }
tbody tr:nth-child(9) { animation-delay: 1s; }
tbody tr:nth-child(10) { animation-delay: 1.05s; }
::selection { background: #FF8C00; color: white; }
::-webkit-scrollbar { width: 10px; }
::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
::-webkit-scrollbar-thumb { background: linear-gradient(to bottom, #FF8C00, #FFA500); border-radius: 10px; }
::-webkit-scrollbar-thumb:hover { background: linear-gradient(to bottom, #E67E00, #FF8C00); }
</style>
</head>
<body>
    <div class="container-fluid">
        <div class="main-container">
            
            <!-- Header -->
            <div class="header-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <img src="/2/img/logo.jpg" alt="Logo" style="height:50px;margin-right:15px;" onerror="this.style.display='none'">
                        <div>
                            <h3 class="mb-0 text-imbox-dark">
                                <i class="fas fa-file-export me-2"></i>Reportes y Exportación
                            </h3>
                            <small class="text-muted">Área de Empaque | Generar reportes en Excel y PDF</small>
                        </div>
                    </div>
                    <div>
                        <a href="transferencias_ui.php" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-list me-2"></i>Ver Tabla
                        </a>
                        <a href="index.php" class="btn btn-outline-primary">
                            <i class="fas fa-home me-2"></i>Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Estadísticas Rápidas -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="stat-mini">
                        <div class="stat-mini-number"><?php echo $stats['total']; ?></div>
                        <div class="stat-mini-label">Total Registros</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-mini">
                        <div class="stat-mini-number"><?php echo $stats['pendiente'] + $stats['enviado']; ?></div>
                        <div class="stat-mini-label">Pendientes</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-mini">
                        <div class="stat-mini-number"><?php echo $stats['recibido']; ?></div>
                        <div class="stat-mini-label">Recibidas</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-mini">
                        <div class="stat-mini-number"><?php echo $stats['completado']; ?></div>
                        <div class="stat-mini-label">Completadas</div>
                    </div>
                </div>
            </div>

            <!-- Filtros -->
            <div class="filter-card">
                <h5 class="text-imbox-dark mb-3">
                    <i class="fas fa-filter text-imbox-orange me-2"></i>
                    Filtros de Exportación
                </h5>
                <form id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Estado</label>
                            <select class="form-select" name="estado" id="filtroEstado">
                                <option value="">Todos</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="enviado">Enviado</option>
                                <option value="recibido">Recibido</option>
                                <option value="completado">Completado</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Trabajador</label>
                            <select class="form-select" name="trabajador_id" id="filtroTrabajador">
                                <option value="">Todos</option>
                                <?php foreach ($trabajadores as $trabajador): ?>
                                    <option value="<?php echo $trabajador['id']; ?>">
                                        <?php echo h($trabajador['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Fecha Desde</label>
                            <input type="date" class="form-control" name="fecha_desde" id="filtroFechaDesde">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Fecha Hasta</label>
                            <input type="date" class="form-control" name="fecha_hasta" id="filtroFechaHasta" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                </form>
            </div>

            <!-- Opciones de Exportación -->
            <div class="row g-4">
                
                <!-- Excel/CSV -->
                <div class="col-md-6">
                    <div class="export-card excel">
                        <div class="text-center">
                            <div class="export-icon excel mx-auto">
                                <i class="fas fa-file-excel"></i>
                            </div>
                            <h4 class="mb-3">Exportar a Excel (CSV)</h4>
                            <p class="text-muted mb-4">
                                Descarga todos los datos en formato CSV compatible con Excel, Google Sheets y otros programas de hojas de cálculo.
                            </p>
                            <div class="d-grid gap-2">
                                <button onclick="exportarExcel()" class="btn btn-success btn-lg">
                                    <i class="fas fa-download me-2"></i>Descargar Excel
                                </button>
                                <button onclick="exportarExcelFiltrado()" class="btn btn-outline-success">
                                    <i class="fas fa-filter me-2"></i>Descargar con Filtros
                                </button>
                            </div>
                            <small class="text-muted mt-3 d-block">
                                <i class="fas fa-info-circle me-1"></i>
                                Incluye todas las columnas: ID, Referencia, Items, Tipo, Color, Talla, Trabajador, Estado, Observaciones, Fecha
                            </small>
                        </div>
                    </div>
                </div>

                <!-- PDF -->
                <div class="col-md-6">
                    <div class="export-card pdf">
                        <div class="text-center">
                            <div class="export-icon pdf mx-auto">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <h4 class="mb-3">Exportar a PDF</h4>
                            <p class="text-muted mb-4">
                                Genera un reporte profesional en PDF listo para imprimir o compartir. Incluye estadísticas y tabla formateada.
                            </p>
                            <div class="d-grid gap-2">
                                <button onclick="exportarPDF()" class="btn btn-danger btn-lg">
                                    <i class="fas fa-file-pdf me-2"></i>Generar PDF
                                </button>
                                <button onclick="exportarPDFFiltrado()" class="btn btn-outline-danger">
                                    <i class="fas fa-filter me-2"></i>PDF con Filtros
                                </button>
                            </div>
                            <small class="text-muted mt-3 d-block">
                                <i class="fas fa-info-circle me-1"></i>
                                Formato profesional con logo, estadísticas y tabla de datos
                            </small>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Información Adicional -->
            <div class="alert alert-info mt-4">
                <h6 class="alert-heading">
                    <i class="fas fa-lightbulb me-2"></i>Consejos de Uso
                </h6>
                <ul class="mb-0">
                    <li><strong>Excel (CSV):</strong> Mejor para análisis de datos, tablas dinámicas y gráficas personalizadas.</li>
                    <li><strong>PDF:</strong> Ideal para reportes ejecutivos, presentaciones y archivo documental.</li>
                    <li><strong>Filtros:</strong> Usa los filtros arriba para exportar solo los datos que necesitas.</li>
                    <li><strong>Frecuencia:</strong> Recomendamos generar reportes semanales para llevar control histórico.</li>
                </ul>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Exportar a Excel (CSV) - Todos los datos
        function exportarExcel() {
            window.location.href = 'api/exportar.php?formato=excel';
        }

        // Exportar a Excel con filtros
        function exportarExcelFiltrado() {
            const params = obtenerFiltros();
            window.location.href = 'api/exportar.php?formato=excel&' + params;
        }

        // Exportar a PDF - Todos los datos
        function exportarPDF() {
            window.open('api/exportar.php?formato=pdf', '_blank');
        }

        // Exportar a PDF con filtros
        function exportarPDFFiltrado() {
            const params = obtenerFiltros();
            window.open('api/exportar.php?formato=pdf&' + params, '_blank');
        }

        // Obtener parámetros de filtros
        function obtenerFiltros() {
            const estado = document.getElementById('filtroEstado').value;
            const trabajador = document.getElementById('filtroTrabajador').value;
            const fechaDesde = document.getElementById('filtroFechaDesde').value;
            const fechaHasta = document.getElementById('filtroFechaHasta').value;

            let params = [];
            if (estado) params.push('estado=' + encodeURIComponent(estado));
            if (trabajador) params.push('trabajador_id=' + encodeURIComponent(trabajador));
            if (fechaDesde) params.push('fecha_desde=' + encodeURIComponent(fechaDesde));
            if (fechaHasta) params.push('fecha_hasta=' + encodeURIComponent(fechaHasta));

            return params.join('&');
        }

        // Mostrar indicador visual cuando hay filtros activos
        document.getElementById('filterForm').addEventListener('change', function() {
            const hayFiltros = document.getElementById('filtroEstado').value ||
                              document.getElementById('filtroTrabajador').value ||
                              document.getElementById('filtroFechaDesde').value;
            
            if (hayFiltros) {
                document.querySelectorAll('.btn-outline-success, .btn-outline-danger').forEach(btn => {
                    btn.classList.add('border-3');
                });
            }
        });
    </script>
</body>
</html>
