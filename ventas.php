<?php 
include 'config/db.php'; 

// LÓGICA DE FILTRADO POR FECHA
$where = "";
if (isset($_GET['desde']) && isset($_GET['hasta']) && $_GET['desde'] != "" && $_GET['hasta'] != "") {
    $desde = $_GET['desde'];
    $hasta = $_GET['hasta'];
    $where = " WHERE fecha BETWEEN '$desde' AND '$hasta' ";
}

// Consulta de los registros de ventas
$query = "SELECT * FROM ventas $where ORDER BY id DESC";
$resultado = mysqli_query($conexion, $query);

// Consulta para la suma total de ventas en el rango
$query_sum = "SELECT SUM(total_final_bs) as total_ventas FROM ventas $where";
$res_sum = mysqli_query($conexion, $query_sum);
$dato_sum = mysqli_fetch_assoc($res_sum);
$total_acumulado = $dato_sum['total_ventas'] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .nav-link { color: white !important; font-weight: bold; }
        .nav-link:hover { background: rgba(255,255,255,0.2); border-radius: 5px; }
        .active-link { background: #198754; border-radius: 5px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            <i class="bi bi-cpu-fill me-2"></i>SISTEMA CONTABLE
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav mx-auto">
                <a class="nav-link px-3 mx-1 <?php echo (basename($_SERVER['PHP_SELF']) == 'compras.php') ? 'active bg-primary rounded' : ''; ?>" href="compras.php">
                    <i class="bi bi-cart-fill"></i> COMPRAS
                </a>
                <a class="nav-link px-3 mx-1 <?php echo (basename($_SERVER['PHP_SELF']) == 'gastos.php') ? 'active bg-danger rounded' : ''; ?>" href="gastos.php">
                    <i class="bi bi-cash-stack"></i> GASTOS
                </a>
                <a class="nav-link px-3 mx-1 <?php echo (basename($_SERVER['PHP_SELF']) == 'ventas.php') ? 'active bg-success rounded' : ''; ?>" href="ventas.php">
                    <i class="bi bi-graph-up-arrow"></i> VENTAS
                </a>
                <a class="nav-link px-3 mx-1 <?php echo (basename($_SERVER['PHP_SELF']) == 'cuentas.php') ? 'active bg-info text-dark rounded' : ''; ?>" href="cuentas.php">
                    <i class="bi bi-wallet2"></i> CUENTAS
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-3">
            <div class="card shadow border-0">
                <div class="card-header bg-success text-white text-center">
                    <h5 class="mb-0">Nueva Venta</h5>
                </div>
                <div class="card-body">
                    <form action="guardar_venta.php" method="POST" autocomplete="off">
                        <div class="mb-2">
                            <label class="small fw-bold">Nombre del Cliente</label>
                            <input type="text" name="nombre_cliente" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Monto de Venta (Bs)</label>
                            <input type="number" step="0.01" id="total_venta_bs" name="total_venta_bs" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Descuento (Bs)</label>
                            <input type="number" step="0.01" id="descuento_bs" name="descuento_bs" class="form-control form-control-sm" value="0.00">
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold text-success">Total Final (Calculado Bs)</label>
                            <input type="text" id="total_final_display" class="form-control form-control-sm bg-light fw-bold text-success" readonly>
                            <input type="hidden" id="total_final_bs" name="total_final_bs">
                        </div>
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-bold">REGISTRAR VENTA</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-secondary text-uppercase"><i class="bi bi-receipt"></i> Historial de Ventas</h6>
                    <form action="ventas.php" method="GET" class="d-flex gap-2">
                        <input type="date" name="desde" class="form-control form-control-sm" value="<?php echo $_GET['desde'] ?? ''; ?>">
                        <input type="date" name="hasta" class="form-control form-control-sm" value="<?php echo $_GET['hasta'] ?? ''; ?>">
                        <button type="submit" class="btn btn-sm btn-dark">Filtrar</button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Subtotal Bs</th>
                                <th>Descuento</th>
                                <th>Total Neto</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($resultado)): ?>
                            <tr>
                                <td class="small text-muted"><?php echo $row['fecha']; ?></td>
                                <td class="fw-bold"><?php echo $row['nombre_cliente']; ?></td>
                                <td><?php echo number_format($row['total_venta_bs'], 2); ?></td>
                                <td class="text-danger">-<?php echo number_format($row['descuento_bs'], 2); ?></td>
                                <td class="text-success fw-bold"><?php echo number_format($row['total_final_bs'], 2); ?> Bs.</td>
                                <td class="text-center">
                                    <a href="eliminar_venta.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-link text-danger p-0"
                                       onclick="return confirm('¿Eliminar esta venta?')">
                                        <i class="bi bi-trash3-fill"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot class="table-success">
                            <tr>
                                <td colspan="4" class="text-end fw-bold text-uppercase">Total Ventas en el Rango:</td>
                                <td colspan="2" class="fw-bold text-success h5">
                                    <?php echo number_format($total_acumulado, 2); ?> Bs.
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Script para cálculo en tiempo real
    const inVenta = document.getElementById('total_venta_bs'), 
          inDesc = document.getElementById('descuento_bs'), 
          outDisplay = document.getElementById('total_final_display'), 
          outHidden = document.getElementById('total_final_bs');

    function calcularVenta() {
        let venta = parseFloat(inVenta.value) || 0;
        let desc = parseFloat(inDesc.value) || 0;
        let total = venta - desc;
        outDisplay.value = total.toFixed(2) + " Bs.";
        outHidden.value = total.toFixed(2);
    }
    inVenta.addEventListener('input', calcularVenta);
    inDesc.addEventListener('input', calcularVenta);
</script>
</body>
</html>