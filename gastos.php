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
$query = "SELECT * FROM gastos $where ORDER BY id DESC";
$resultado = mysqli_query($conexion, $query);

// CONSULTA PARA LA SUMA TOTAL DE GASTOS
$query_sum = "SELECT SUM(monto_bs) as total_gastos FROM gastos $where";
$res_sum = mysqli_query($conexion, $query_sum);
$dato_sum = mysqli_fetch_assoc($res_sum);
$total_gastos = $dato_sum['total_gastos'] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Gastos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .nav-link { color: white !important; font-weight: bold; }
        .nav-link:hover { background: rgba(255,255,255,0.2); border-radius: 5px; }
        .active-link { background: #dc3545; border-radius: 5px; } /* Rojo para Gastos */
    </style>
</head>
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
                <div class="card-header bg-danger text-white text-center">
                    <h5 class="mb-0">Registrar Gasto</h5>
                </div>
                <div class="card-body">
                    <form action="guardar_gasto.php" method="POST">
                        <div class="mb-3">
                            <label class="small fw-bold">Descripción del Gasto</label>
                            <input type="text" name="descripcion" autocomplete="off" class="form-control form-control-sm" placeholder="Ej. Pago de luz" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Categoría</label>
                            <input name="categoria" class="form-select form-select-sm">
                            
                            </input>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold text-danger">Monto Total (Bs)</label>
                            <input type="number" step="0.01" name="monto_bs" class="form-control form-control-sm border-danger" placeholder="0.00" required>
                        </div>
                        <button type="submit" class="btn btn-danger btn-sm w-100 fw-bold">GUARDAR GASTO</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-secondary text-uppercase"><i class="bi bi-cash-stack"></i> Historial de Gastos</h6>
                    <form action="gastos.php" method="GET" class="d-flex gap-2">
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
                                <th>Descripción</th>
                                <th>Categoría</th>
                                <th>Monto Bs</th>
                                <th class="text-center">Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($resultado)): ?>
                            <tr>
                                <td class="small text-muted"><?php echo $row['fecha']; ?></td>
                                <td class="fw-bold"><?php echo $row['descripcion']; ?></td>
                                <td><span class="badge bg-secondary"><?php echo $row['categoria']; ?></span></td>
                                <td class="text-danger fw-bold"><?php echo number_format($row['monto_bs'], 2); ?> Bs.</td>
                                <td class="text-center">
                                    <a href="eliminar_gasto.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-link text-danger p-0"
                                       onclick="return confirm('¿Eliminar este gasto?')">
                                        <i class="bi bi-trash3-fill"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot class="table-danger text-white">
                            <tr style="color: black;">
                                <td colspan="3" class="text-end fw-bold text-uppercase">Total Gastos en Rango:</td>
                                <td colspan="2" class="fw-bold h5">
                                    <?php echo number_format($total_gastos, 2); ?> Bs.
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>