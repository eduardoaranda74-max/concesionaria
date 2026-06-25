<?php include '../php/session_check.php'; ?>
<?php include '../componentes/header_admin.php'; ?>
<?php include '../php/db_connection.php'; ?>

<div class="container mt-5">
    <h1>Gestión de Pedidos y Compras</h1>
    <a href="pedido_form.php" class="btn btn-success mb-3">Añadir Nuevo Pedido</a>

    <?php
    $sql = "SELECT pc.id_compra, c.nombre as cliente_nombre, c.apellido as cliente_apellido, v.marca, v.modelo, pc.fecha_compra, pc.monto_final 
            FROM pedidos_y_compras pc
            LEFT JOIN clientes c ON pc.id_cliente = c.id_cliente
            LEFT JOIN vehiculos v ON pc.id_vehiculo = v.id_vehiculo
            ORDER BY pc.fecha_compra DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table class=\"table table-striped\">";
        echo "<thead><tr><th>ID Compra</th><th>Cliente</th><th>Vehículo</th><th>Fecha Compra</th><th>Monto Final</th><th>Acciones</th></tr></thead>";
        echo "<tbody>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id_compra'] . "</td>";
            echo "<td>" . htmlspecialchars($row['cliente_nombre'] . " " . $row['cliente_apellido']) . "</td>";
            echo "<td>" . htmlspecialchars($row['marca'] . " " . $row['modelo']) . "</td>";
            echo "<td>" . $row['fecha_compra'] . "</td>";
            echo "<td>" . number_format($row['monto_final'], 2) . "</td>";
            echo "<td>
                    <a href=\"pedido_form.php?id=" . $row['id_compra'] . "" class=\"btn btn-sm btn-warning me-2\">Editar</a>
                    <a href=\"../php/pedido_handler.php?action=delete&id=" . $row['id_compra'] . "" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('¿Estás seguro de eliminar este pedido?');\">Eliminar</a>
                  </td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<div class=\"alert alert-info\">No hay pedidos registrados.</div>";
    }
    $conn->close();
    ?>
</div>

<?php include '../componentes/footer.php'; ?>