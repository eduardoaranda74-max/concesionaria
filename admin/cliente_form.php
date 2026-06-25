<?php include '../php/session_check.php'; ?>
<?php include '../componentes/header_admin.php'; ?>
<?php include '../php/db_connection.php'; ?>

<?php
$id_cliente = $_GET['id'] ?? null;
$cliente = [
    'nombre' => '',
    'apellido' => '',
    'email' => '',
    'telefono' => '',
    'direccion' => ''
];
$form_title = "Añadir Nuevo Cliente";

if ($id_cliente) {
    $stmt = $conn->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
    $stmt->bind_param("i", $id_cliente);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $cliente = $result->fetch_assoc();
        $form_title = "Editar Cliente";
    } else {
        header("Location: clientes.php");
        exit;
    }
    $stmt->close();
}
$conn->close();
?>

<div class="container mt-5">
    <h1><?php echo $form_title; ?></h1>
    <form action="../php/cliente_handler.php" method="POST">
        <input type="hidden" name="id_cliente" value="<?php echo htmlspecialchars($id_cliente); ?>">
        
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($cliente['nombre']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="apellido" class="form-label">Apellido</label>
            <input type="text" class="form-control" id="apellido" name="apellido" value="<?php echo htmlspecialchars($cliente['apellido']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($cliente['email']); ?>">
        </div>
        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo htmlspecialchars($cliente['telefono']); ?>">
        </div>
        <div class="mb-3">
            <label for="direccion" class="form-label">Dirección</label>
            <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo htmlspecialchars($cliente['direccion']); ?>">
        </div>
        <button type="submit" class="btn btn-primary">Guardar Cliente</button>
        <a href="clientes.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include '../componentes/footer.php'; ?>