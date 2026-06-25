<?php
include 'php/db_connection.php';

$sql = "SELECT v.id_vehiculo, v.marca, v.modelo, v.anio, v.precio, v.descripcion, 
               (SELECT vi.ruta_imagen FROM vehiculo_imagenes vi WHERE vi.id_vehiculo = v.id_vehiculo ORDER BY vi.orden LIMIT 1) as ruta_imagen_principal,
               v.estado
        FROM vehiculos v
        WHERE v.estado = 'disponible' OR v.estado = 'reservado' OR v.estado = 'vendido'
        ORDER BY v.marca, v.modelo";
$result = $conn->query($sql);

$vehiculos = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $vehiculos[] = $row;
    }
}
$conn->close();
?>

<section id="our-vehicles" class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Nuestros Vehículos Disponibles</h2>
            <p>Explora nuestra exclusiva selección de vehículos. Haz clic en cualquier vehículo para ver más detalles.</p>
        </div>

        <?php if (!empty($vehiculos)): ?>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php foreach ($vehiculos as $vehiculo): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <div class="image-container">
                                <?php if ($vehiculo['ruta_imagen_principal']): ?>
                                    <img src="<?php echo htmlspecialchars($vehiculo['ruta_imagen_principal']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($vehiculo['marca'] . ' ' . $vehiculo['modelo']); ?>">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/400x250?text=Sin+Imagen" class="card-img-top" alt="Sin Imagen">
                                <?php endif; ?>

                                <?php if ($vehiculo['estado'] == 'reservado'): ?>
                                    <img src="imagenes/reservado.png" class="watermark" alt="Reservado">
                                <?php elseif ($vehiculo['estado'] == 'vendido'): ?>
                                    <img src="imagenes/vendido.png" class="watermark" alt="Vendido">
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($vehiculo['marca'] . ' ' . $vehiculo['modelo']); ?></h5>
                                <p class="card-text">Año: <?php echo htmlspecialchars($vehiculo['anio']); ?></p>
                                <p class="card-text">Precio: $<?php echo number_format($vehiculo['precio'], 2); ?></p>
                                <p class="card-text"><?php echo htmlspecialchars(substr($vehiculo['descripcion'], 0, 100)); ?>...</p>
                                <a href="vehiculo_detalle.php?id=<?php echo $vehiculo['id_vehiculo']; ?>" class="btn btn-primary">Ver Detalles</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center" role="alert">
                Actualmente no hay vehículos disponibles.
            </div>
        <?php endif; ?>
    </div>
</section>