<?php include '../php/session_check.php'; ?>
<?php include '../componentes/header_admin.php'; ?>
<?php include '../php/db_connection.php'; ?>

<?php
$id_compra = $_GET['id'] ?? null;
$pedido = [
    'id_cliente' => '',
    'id_vehiculo' => '',
    'fecha_compra' => date('Y-m-d'),
    'monto_final' => ''
];
$form_title = "Añadir Nuevo Pedido";

// Obtener clientes para el select
$clientes_result = $conn->query("SELECT id_cliente, nombre, apellido FROM clientes ORDER BY nombre");
$clientes = [];
while($row = $clientes_result->fetch_assoc()) {
    $clientes[] = $row;
}

// Obtener vehículos para el select
$vehiculos_result = $conn->query("SELECT id_vehiculo, marca, modelo FROM vehiculos ORDER BY marca, modelo");
$vehiculos = [];
while($row = $vehiculos_result->fetch_assoc()) {
    $vehiculos[] = $row;
}

if ($id_compra) {
    $stmt = $conn->prepare("SELECT * FROM pedidos_y_compras WHERE id_compra = ?");
    $stmt->bind_param("i", $id_compra);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $pedido = $result->fetch_assoc();
        $form_title = "Editar Pedido";
    } else {
        header("Location: pedidos.php");
        exit;
    }
    $stmt->close();
}
$conn->close();
?>

<div class="container mt-5">
    <h1><?php echo $form_title; ?></h1>
    <form action="../php/pedido_handler.php" method="POST">
        <input type="hidden" name="id_compra" value="<?php echo htmlspecialchars($id_compra); ?>">
        
        <div class="mb-3">
            <label for="id_cliente" class="form-label">Cliente</label>
            <select class="form-select" id="id_cliente" name="id_cliente" required>
                <option value="">Seleccione un cliente</option>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?php echo $cliente['id_cliente']; ?>" <?php echo ($pedido['id_cliente'] == $cliente['id_cliente']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cliente['nombre'] . " " . $cliente['apellido']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="id_vehiculo" class="form-label">Vehículo</label>
            <select class="form-select" id="id_vehiculo" name="id_vehiculo" required>
                <option value="">Seleccione un vehículo</option>
                <?php foreach ($vehiculos as $vehiculo): ?>
                    <option value="<?php echo $vehiculo['id_vehiculo']; ?>" <?php echo ($pedido['id_vehiculo'] == $vehiculo['id_vehiculo']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($vehiculo['marca'] . " " . $vehiculo['modelo']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="fecha_compra" class="form-label">Fecha de Compra</label>
            <input type="date" class="form-control" id="fecha_compra" name="fecha_compra" value="<?php echo htmlspecialchars($pedido['fecha_compra']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="monto_final" class="form-label">Monto Final</label>
            <input type="number" step="0.01" class="form-control" id="monto_final" name="monto_final" value="<?php echo htmlspecialchars($pedido['monto_final']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar Pedido</button>
        <a href="pedidos.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include '../componentes/footer.php'; ?>