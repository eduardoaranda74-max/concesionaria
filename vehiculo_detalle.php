<?php
include 'componentes/header.php';
include 'php/db_connection.php';

$id_vehiculo = $_GET['id'] ?? null;

if (!$id_vehiculo) {
    header("Location: index.php");
    exit;
}

// Obtener detalles del vehículo
$stmt = $conn->prepare("SELECT id_vehiculo, marca, modelo, anio, precio, descripcion, estado FROM vehiculos WHERE id_vehiculo = ?");
$stmt->bind_param("i", $id_vehiculo);
$stmt->execute();
$result = $stmt->get_result();
$vehiculo = $result->fetch_assoc();
$stmt->close();

if (!$vehiculo) {
    echo "<div class=\"container mt-5\"><div class=\"alert alert-danger\">Vehículo no encontrado.</div></div>";
    include 'componentes/footer.php';
    exit;
}

// Obtener todas las imágenes del vehículo
$stmt_img = $conn->prepare("SELECT ruta_imagen FROM vehiculo_imagenes WHERE id_vehiculo = ? ORDER BY orden");
$stmt_img->bind_param("i", $id_vehiculo);
$stmt_img->execute();
$result_img = $stmt_img->get_result();
$imagenes_vehiculo = [];
while($row_img = $result_img->fetch_assoc()) {
    $imagenes_vehiculo[] = $row_img['ruta_imagen'];
}
$stmt_img->close();
$conn->close();
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8">
            <h1><?php echo htmlspecialchars($vehiculo['marca'] . ' ' . $vehiculo['modelo']); ?></h1>
            <p class="lead">Año: <?php echo htmlspecialchars($vehiculo['anio']); ?> | Precio: $<?php echo number_format($vehiculo['precio'], 2); ?></p>
            <p>Estado: <?php echo htmlspecialchars(str_replace('apartado', 'reservado', $vehiculo['estado'])); ?></p>
            
            <hr>
            <h3>Descripción</h3>
            <p><?php echo nl2br(htmlspecialchars($vehiculo['descripcion'])); ?></p>

            <?php if (!empty($imagenes_vehiculo)): ?>
                <hr>
                <h3>Galería de Imágenes</h3>
                <div class="row">
                    <?php foreach ($imagenes_vehiculo as $imagen_ruta): ?>
                        <div class="col-md-4 mb-4">
                            <div class="image-container">
                                <a href="<?php echo htmlspecialchars($imagen_ruta); ?>" data-lightbox="vehiculo-galeria" data-title="<?php echo htmlspecialchars($vehiculo['marca'] . ' ' . $vehiculo['modelo']); ?>">
                                    <img src="<?php echo htmlspecialchars($imagen_ruta); ?>" class="img-fluid rounded shadow-sm" alt="Imagen de vehículo">
                                </a>
                                <?php if ($vehiculo['estado'] == 'reservado'): ?>
                                    <img src="imagenes/reservado.png" class="watermark" alt="Reservado">
                                <?php elseif ($vehiculo['estado'] == 'vendido'): ?>
                                    <img src="imagenes/vendido.png" class="watermark" alt="Vendido">
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">No hay imágenes adicionales para este vehículo.</div>
            <?php endif; ?>

            <a href="index.php#our-vehicles" class="btn btn-secondary mt-4">Volver a Vehículos</a>
        </div>
        <div class="col-md-4">
            <!-- Podrías añadir un formulario de contacto o información adicional aquí -->
            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title">¿Interesado en este vehículo?</h5>
                    <p class="card-text">Contáctanos para más información o para agendar una prueba de manejo.</p>
                    <a href="sugerencias.php" class="btn btn-primary">Contactar</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'componentes/footer.php'; ?>
