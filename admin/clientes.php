<?php include '../php/session_check.php'; ?>
<?php include '../componentes/header_admin.php'; ?>
<?php include '../php/db_connection.php'; ?>

<div class="container mt-5">
    <h1>Gestión de Clientes</h1>
    <a href="cliente_form.php" class="btn btn-success mb-3">Añadir Nuevo Cliente</a>

    <?php
    $sql = "SELECT * FROM clientes";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<div class=\"table-responsive\">\n";
        echo "<table class=\"table table-striped\">";
        echo "<thead><tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Email</th><th>Teléfono</th><th>Dirección</th><th>Acciones</th></tr></thead>";
        echo "<tbody>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id_cliente'] . "</td>";
            echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
            echo "<td>" . htmlspecialchars($row['apellido']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . htmlspecialchars($row['telefono']) . "</td>";
            echo "<td>" . htmlspecialchars($row['direccion']) . "</td>";
            echo "<td>
                    <a href=\"cliente_form.php?id=" . $row['id_cliente'] . "\" class=\"btn btn-sm btn-warning me-2\">Editar</a>
                    <a href=\"../php/cliente_handler.php?action=delete&id=" . $row['id_cliente'] . "\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('¿Estás seguro de eliminar este cliente?');\">Eliminar</a>
                  </td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
        echo "</div>\n";
    } else {
        echo "<div class=\"alert alert-info\">No hay clientes registrados.</div>";
    }
    $conn->close();
    ?>
</div>

<?php include '../componentes/footer.php'; ?>

