<?php 
include 'config/db.php'; 

// LÓGICA DE FILTRADO
$where = "";
if (isset($_GET['desde']) && isset($_GET['hasta']) && $_GET['desde'] != "" && $_GET['hasta'] != "") {
    $desde = $_GET['desde'];
    $hasta = $_GET['hasta'];
    $where = " WHERE fecha BETWEEN '$desde' AND '$hasta' ";
}

// Consulta de registros
$query = "SELECT * FROM compras $where ORDER BY id DESC";
$resultado = mysqli_query($conexion, $query);

// CONSULTA PARA LA SUMA TOTAL (El apartado de abajo que pediste)
$query_sum = "SELECT SUM(total_bs) as inversion_total FROM compras $where";
$res_sum = mysqli_query($conexion, $query_sum);
$dato_sum = mysqli_fetch_assoc($res_sum);
$inversion_total = $dato_sum['inversion_total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Compras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .nav-link { color: white !important; font-weight: bold; }
        .nav-link:hover { background: rgba(255,255,255,0.2); border-radius: 5px; }
        .active-link { background: #0d6efd; border-radius: 5px; }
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
                <div class="card-header bg-primary text-white text-center">
                    <h5 class="mb-0">Registrar Compra</h5>
                </div>
                <div class="card-body">
                    <form action="guardar_compra.php" method="POST">
                        <div class="mb-2">
                            <label class="small fw-bold">Producto</label>
                            <input type="text" name="nombre" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Empresa</label>
                            <input type="text" name="empresa" class="form-control form-control-sm" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-2">
                                <label class="small fw-bold">Cant.</label>
                                <input type="number" id="cantidad" name="cantidad" class="form-control form-control-sm" value="1" required>
                            </div>
                            <div class="col-6 mb-2">
                                <label class="small fw-bold">T/C</label>
                                <input type="number" step="0.01" id="tipo_cambio" name="tipo_cambio" class="form-control form-control-sm" value="6.96" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold">Precio Unit. (USD)</label>
                            <input type="number" step="0.01" id="precio_usd" name="precio_usd" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold text-primary">Total Inversión (Bs)</label>
                            <input type="text" id="total_bs_display" class="form-control form-control-sm bg-light fw-bold" readonly>
                            <input type="hidden" id="total_bs" name="total_bs">
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold text-success">P. Venta Sugerido (Bs)</label>
                            <input type="number" step="0.01" name="precio_venta_bs" class="form-control form-control-sm border-success" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">GUARDAR PRODUCTO</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-secondary uppercase"><i class="bi bi-list-task"></i> Historial de Compras</h6>
                    <form action="compras.php" method="GET" class="d-flex gap-2">
                        <input type="date" name="desde" class="form-control form-control-sm" value="<?php echo $_GET['desde'] ?? ''; ?>">
                        <input type="date" name="hasta" class="form-control form-control-sm" value="<?php echo $_GET['hasta'] ?? ''; ?>">
                        <button type="submit" class="btn btn-sm btn-dark">Filtrar Rango</button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Fecha</th>
                                <th>Producto</th>
                                <th>Empresa</th>
                                <th>Cant.</th>
                                <th>T/C</th>
                                <th>Unit. $</th>
                                <th>Total Bs</th>
                                <th>P. Venta</th>
                                <th class="text-center">Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($resultado)): ?>
                            <tr>
                                <td class="small text-muted"><?php echo $row['fecha']; ?></td>
                                <td class="fw-bold"><?php echo $row['nombre']; ?></td>
                                <td><?php echo $row['empresa']; ?></td>
                                <td><?php echo $row['cantidad']; ?></td>
                                <td><?php echo $row['tipo_cambio']; ?></td>
                                <td>$<?php echo number_format($row['precio_usd'], 2); ?></td>
                                <td class="text-primary fw-bold"><?php echo number_format($row['total_bs'], 2); ?></td>
                                <td class="text-success fw-bold"><?php echo number_format($row['precio_venta_bs'], 2); ?></td>
                                <td class="text-center">
                                    <a href="eliminar_compra.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-link text-danger p-0"
                                       onclick="return confirm('¿Eliminar este registro?')">
                                        <i class="bi bi-trash3-fill"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot class="table-secondary">
                            <tr>
                                <td colspan="6" class="text-end fw-bold text-uppercase">Total Inversión en Compras:</td>
                                <td colspan="3" class="fw-bold text-primary h5">
                                    <?php echo number_format($inversion_total, 2); ?> Bs.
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
    const inPrecio = document.getElementById('precio_usd'), 
          inCambio = document.getElementById('tipo_cambio'), 
          inCant = document.getElementById('cantidad'), 
          outDisplay = document.getElementById('total_bs_display'), 
          outHidden = document.getElementById('total_bs');

    function calcular() {
        let total = (parseFloat(inPrecio.value) || 0) * (parseFloat(inCambio.value) || 0) * (parseFloat(inCant.value) || 0);
        outDisplay.value = total.toFixed(2) + " Bs.";
        outHidden.value = total.toFixed(2);
    }
    [inPrecio, inCambio, inCant].forEach(el => el.addEventListener('input', calcular));
</script>
</body>
</html>