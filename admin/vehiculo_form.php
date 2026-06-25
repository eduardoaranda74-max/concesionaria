<?php include '../php/session_check.php'; ?>
<?php include '../componentes/header_admin.php'; ?>
<?php include '../php/db_connection.php'; ?>

<?php
$id_vehiculo = $_GET['id'] ?? null;
$vehiculo = [
    'marca' => '',
    'modelo' => '',
    'anio' => '',
    'precio' => '',
    'descripcion' => '',
    'estado' => 'disponible'
];
$imagenes_vehiculo = [];
$form_title = "Añadir Nuevo Vehículo";

if ($id_vehiculo) {
    $stmt = $conn->prepare("SELECT * FROM vehiculos WHERE id_vehiculo = ?");
    $stmt->bind_param("i", $id_vehiculo);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $vehiculo = $result->fetch_assoc();
        $form_title = "Editar Vehículo";

        // Obtener imágenes del vehículo
        $stmt_img = $conn->prepare("SELECT id_imagen, ruta_imagen FROM vehiculo_imagenes WHERE id_vehiculo = ? ORDER BY orden");
        $stmt_img->bind_param("i", $id_vehiculo);
        $stmt_img->execute();
        $result_img = $stmt_img->get_result();
        while($row_img = $result_img->fetch_assoc()) {
            $imagenes_vehiculo[] = $row_img;
        }
        $stmt_img->close();

    } else {
        header("Location: vehiculos.php");
        exit;
    }
    $stmt->close();
}
$conn->close();
?>

<div class="container mt-5">
    <h1><?php echo $form_title; ?></h1>
    <form action="../php/vehiculo_handler.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_vehiculo" value="<?php echo htmlspecialchars($id_vehiculo); ?>">
        
        <div class="mb-3">
            <label for="marca" class="form-label">Marca</label>
            <input type="text" class="form-control" id="marca" name="marca" value="<?php echo htmlspecialchars($vehiculo['marca']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="modelo" class="form-label">Modelo</label>
            <input type="text" class="form-control" id="modelo" name="modelo" value="<?php echo htmlspecialchars($vehiculo['modelo']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="anio" class="form-label">Año</label>
            <input type="number" class="form-control" id="anio" name="anio" value="<?php echo htmlspecialchars($vehiculo['anio']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" class="form-control" id="precio" name="precio" value="<?php echo htmlspecialchars($vehiculo['precio']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="5"><?php echo htmlspecialchars($vehiculo['descripcion']); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <select class="form-select" id="estado" name="estado">
                <option value="disponible" <?php echo ($vehiculo['estado'] == 'disponible') ? 'selected' : ''; ?>>Disponible</option>
                <option value="vendido" <?php echo ($vehiculo['estado'] == 'vendido') ? 'selected' : ''; ?>>Vendido</option>
                <option value="reservado" <?php echo ($vehiculo['estado'] == 'reservado') ? 'selected' : ''; ?>>Reservado</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="imagenes" class="form-label">Subir Imágenes</label>
            <input type="file" class="form-control" id="imagenes" name="imagenes[]" multiple accept="image/*">
            <small class="form-text text-muted">Puedes seleccionar múltiples imágenes.</small>
        </div>

        <?php if (!empty($imagenes_vehiculo)): ?>
            <div class="mb-3">
                <label class="form-label">Imágenes Actuales</label>
                <div class="row">
                    <?php foreach ($imagenes_vehiculo as $imagen): ?>
                        <div class="col-md-3 mb-3">
                            <div class="card">
                                <img src="<?php echo htmlspecialchars('../' . $imagen['ruta_imagen']); ?>" class="card-img-top" alt="Imagen de vehículo">
                                <div class="card-body text-center">
                                    <a href="../php/vehiculo_handler.php?action=delete_image&id_imagen=<?php echo $imagen['id_imagen']; ?>&id_vehiculo=<?php echo $id_vehiculo; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar esta imagen?');">Eliminar</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary">Guardar Vehículo</button>
        <a href="vehiculos.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include '../componentes/footer.php'; ?>