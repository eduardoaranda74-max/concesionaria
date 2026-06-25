<?php include '../php/session_check.php'; ?>
<?php include '../componentes/header_admin.php'; ?>

<div class="container mt-5">
    <h1>Panel de Administración</h1>
    <p>Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>.</p>
    <p>Desde aquí puedes gestionar el contenido del sitio web.</p>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Gestionar Vehículos</h5>
                    <p class="card-text">Añadir, editar o eliminar vehículos del inventario.</p>
                    <a href="vehiculos.php" class="btn btn-primary">Ir a Vehículos</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Gestionar Clientes</h5>
                    <p class="card-text">Añadir, editar o eliminar clientes.</p>
                    <a href="clientes.php" class="btn btn-primary">Ir a Clientes</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Gestionar Pedidos</h5>
                    <p class="card-text">Añadir, editar o eliminar pedidos y compras.</p>
                    <a href="pedidos.php" class="btn btn-primary">Ir a Pedidos</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Ver Sugerencias</h5>
                    <p class="card-text">Revisar las preguntas y sugerencias enviadas por los usuarios.</p>
                    <a href="sugerencias.php" class="btn btn-primary">Ir a Sugerencias</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../componentes/footer.php'; ?>