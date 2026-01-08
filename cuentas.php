<?php 
include 'config/db.php'; 

// 1. RANGO DE FECHAS
$desde = $_GET['desde'] ?? date('Y-m-01');
$hasta = $_GET['hasta'] ?? date('Y-m-d');
$where = " WHERE fecha BETWEEN '$desde' AND '$hasta' ";

// 2. OBTENER DATOS MANUALES
$query_manual = "SELECT * FROM saldos_manuales $where ORDER BY id DESC LIMIT 1";
$res_manual = mysqli_query($conexion, $query_manual);
$manual = mysqli_fetch_assoc($res_manual);

$efectivo_manual = $manual['efectivo_bs'] ?? 0;
$qr_manual       = $manual['qr_bs'] ?? 0;
$servicio_manual = $manual['servicio_bs'] ?? 0;

// 3. JALAR TOTALES AUTOMÁTICOS
$total_compras = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT SUM(total_bs) as total FROM compras $where"))['total'] ?? 0;
$total_ventas = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT SUM(total_final_bs) as total FROM ventas $where"))['total'] ?? 0;
$total_gastos = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT SUM(monto_bs) as total FROM gastos $where"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen de Cuentas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .nav-link { color: white !important; font-weight: bold; }
        .active-link { background: #6f42c1; border-radius: 5px; }
        .card-resumen { border-top: 5px solid; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#"><i class="bi bi-cpu-fill me-2"></i>SISTEMA CONTABLE</a>
        <div class="navbar-nav mx-auto">
            <a class="nav-link px-3 mx-1" href="compras.php">COMPRAS</a>
            <a class="nav-link px-3 mx-1" href="gastos.php">GASTOS</a>
            <a class="nav-link px-3 mx-1" href="ventas.php">VENTAS</a>
            <a class="nav-link active-link px-3 mx-1" href="cuentas.php">CUENTAS</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4"><label class="small fw-bold">Desde:</label><input type="date" name="desde" class="form-control" value="<?php echo $desde; ?>"></div>
                <div class="col-md-4"><label class="small fw-bold">Hasta:</label><input type="date" name="hasta" class="form-control" value="<?php echo $hasta; ?>"></div>
                <div class="col-md-4"><button type="submit" class="btn btn-dark w-100">Filtrar Rango</button></div>
            </form>
        </div>
    </div>

    <form action="guardar_manual.php" method="POST" autocomplete="off">
        <input type="hidden" name="desde_ref" value="<?php echo $desde; ?>">
        <input type="hidden" name="hasta_ref" value="<?php echo $hasta; ?>">

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card shadow border-0 card-resumen border-primary">
                    <div class="card-header bg-white"><h5 class="mb-0 text-primary fw-bold">Lado A: Activos y Capital</h5></div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Efectivo (+):</span>
                            <input type="number" step="0.01" name="efectivo" id="in_efectivo" class="form-control form-control-sm w-50" value="<?php echo $efectivo_manual; ?>">
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>QR (+):</span>
                            <input type="number" step="0.01" name="qr" id="in_qr" class="form-control form-control-sm w-50" value="<?php echo $qr_manual; ?>">
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-bold">Compras (Inv. Actual):</span>
                            <span class="text-primary fw-bold"><?php echo number_format($total_compras, 2); ?> Bs.</span>
                            <input type="hidden" id="val_compras" value="<?php echo $total_compras; ?>">
                        </div>
                        <div class="bg-primary text-white p-3 rounded d-flex justify-content-between mt-4">
                            <span class="h5 mb-0">TOTAL LADO A:</span>
                            <span class="h5 mb-0" id="total_a_display">0.00 Bs.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card shadow border-0 card-resumen border-success">
                    <div class="card-header bg-white"><h5 class="mb-0 text-success fw-bold">Lado B: Flujo y Resultados</h5></div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-bold">Ventas (+):</span>
                            <span class="text-success fw-bold"><?php echo number_format($total_ventas, 2); ?> Bs.</span>
                            <input type="hidden" id="val_ventas" value="<?php echo $total_ventas; ?>">
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-bold text-danger">Gastos (-):</span>
                            <span class="text-danger fw-bold"><?php echo number_format($total_gastos, 2); ?> Bs.</span>
                            <input type="hidden" id="val_gastos" value="<?php echo $total_gastos; ?>">
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Servicio (+):</span>
                            <input type="number" step="0.01" name="servicio" id="in_servicio" class="form-control form-control-sm w-50" value="<?php echo $servicio_manual; ?>">
                        </div>
                        <div class="bg-success text-white p-3 rounded d-flex justify-content-between mt-4">
                            <span class="h5 mb-0">TOTAL LADO B:</span>
                            <span class="h5 mb-0" id="total_b_display">0.00 Bs.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>
</div>
<div class="text-center mb-4">
            <button type="submit" class="btn btn-dark btn-lg px-5 shadow">
                <i class="bi bi-cloud-arrow-up-fill me-2"></i> GUARDAR TODO Y ACTUALIZAR
            </button>
        </div>
    </form>

    <div class="row justify-content-center mb-5">
        <div class="col-md-8">
            <div id="status_card" class="card shadow-sm border-0 text-center">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">Balance de Situación</h4>
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <small class="text-muted">Diferencia Neta (B - A)</small>
                            <h2 id="utilidad_neta" class="fw-bold">0.00 Bs.</h2>
                        </div>
                        <div class="col-md-2">
                            <i id="status_icon" class="bi h1"></i>
                        </div>
                        <div class="col-md-5">
                            <small class="text-muted">Estado del Negocio</small>
                            <h4 id="status_text" class="fw-bold text-uppercase">Calculando...</h4>
                        </div>
                    </div>
                    <div class="progress mt-3" style="height: 10px;">
                        <div id="status_progress" class="progress-bar" role="progressbar" style="width: 0%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // ELEMENTOS LADO A
    const inEfectivo = document.getElementById('in_efectivo');
    const inQr = document.getElementById('in_qr');
    const valCompras = parseFloat(document.getElementById('val_compras').value);
    const displayA = document.getElementById('total_a_display');

    // ELEMENTOS LADO B
    const inServicio = document.getElementById('in_servicio');
    const valVentas = parseFloat(document.getElementById('val_ventas').value);
    const valGastos = parseFloat(document.getElementById('val_gastos').value);
    const displayB = document.getElementById('total_b_display');

    // ELEMENTOS DEL INDICADOR
    const utilidadTxt = document.getElementById('utilidad_neta');
    const statusTxt = document.getElementById('status_text');
    const statusIcon = document.getElementById('status_icon');
    const statusCard = document.getElementById('status_card');
    const statusProgress = document.getElementById('status_progress');

    function calcularTodo() {
        // Lógica Lado A
        let totalA = (parseFloat(inEfectivo.value) || 0) + (parseFloat(inQr.value) || 0) + valCompras;
        displayA.innerText = totalA.toLocaleString('en-US', {minimumFractionDigits: 2}) + " Bs.";

        // Lógica Lado B
        let totalB = (valVentas - valGastos) + (parseFloat(inServicio.value) || 0);
        displayB.innerText = totalB.toLocaleString('en-US', {minimumFractionDigits: 2}) + " Bs.";

        // COMPARACIÓN (B - A)
        let diferencia = totalB - totalA;
        utilidadTxt.innerText = diferencia.toLocaleString('en-US', {minimumFractionDigits: 2}) + " Bs.";

        // Actualizar Semáforo de Estado
        if (diferencia > 0) {
            statusTxt.innerText = "Ganancia neta";
            statusTxt.className = "fw-bold text-uppercase text-success";
            utilidadTxt.className = "fw-bold text-success";
            statusIcon.className = "bi bi-graph-up-arrow text-success h1";
            statusCard.style.borderBottom = "8px solid #198754";
            statusProgress.className = "progress-bar bg-success";
            statusProgress.style.width = "100%";
        } else if (diferencia < 0) {
            statusTxt.innerText = "Déficit / Inversión Pendiente";
            statusTxt.className = "fw-bold text-uppercase text-danger";
            utilidadTxt.className = "fw-bold text-danger";
            statusIcon.className = "bi bi-exclamation-triangle-fill text-danger h1";
            statusCard.style.borderBottom = "8px solid #dc3545";
            statusProgress.className = "progress-bar bg-danger";
            statusProgress.style.width = "50%";
        } else {
            statusTxt.innerText = "Punto de Equilibrio";
            statusTxt.className = "fw-bold text-uppercase text-warning";
            utilidadTxt.className = "fw-bold text-warning";
            statusIcon.className = "bi bi-dash-circle-fill text-warning h1";
            statusCard.style.borderBottom = "8px solid #ffc107";
            statusProgress.className = "progress-bar bg-warning";
            statusProgress.style.width = "25%";
        }
    }

    [inEfectivo, inQr, inServicio].forEach(input => {
        input.addEventListener('input', calcularTodo);
    });

    window.onload = calcularTodo;
</script>