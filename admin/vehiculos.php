<?php include '../php/session_check.php'; ?>
<?php include '../componentes/header_admin.php'; ?>
<?php include '../php/db_connection.php'; ?>

<div class="container mt-5">
    <h1>Gestión de Vehículos</h1>
    <a href="vehiculo_form.php" class="btn btn-success mb-3">Añadir Nuevo Vehículo</a>

    <?php
    $sql = "SELECT * FROM vehiculos";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<div class=\"table-responsive\">\n";
        echo "<table class=\"table table-striped\">";
        echo "<thead><tr><th>ID</th><th>Marca</th><th>Modelo</th><th>Año</th><th>Precio</th><th>Estado</th><th>Acciones</th></tr></thead>";
        echo "<tbody>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id_vehiculo'] . "</td>";
            echo "<td>" . $row['marca'] . "</td>";
            echo "<td>" . $row['modelo'] . "</td>";
            echo "<td>" . $row['anio'] . "</td>";
            echo "<td>" . number_format($row['precio'], 2) . "</td>";
            echo "<td>" . str_replace('apartado', 'reservado', $row['estado']) . "</td>";
            echo "<td>
                    <a href=\"vehiculo_form.php?id=" . $row['id_vehiculo'] . "\" class=\"btn btn-sm btn-warning me-2\">Editar</a>
                    <a href=\"../php/vehiculo_handler.php?action=delete&id=" . $row['id_vehiculo'] . "\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('¿Estás seguro de eliminar este vehículo?');\">Eliminar</a>
                  </td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
        echo "</div>\n";
    } else {
        echo "<div class=\"alert alert-info\">No hay vehículos registrados.</div>";
    }
    $conn->close();
    ?>
</div>

<?php include '../componentes/footer.php'; ?>

