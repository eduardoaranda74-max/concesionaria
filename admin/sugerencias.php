<?php include '../php/session_check.php'; ?>
<?php include '../componentes/header_admin.php'; ?>
<?php include '../php/db_connection.php'; ?>

<div class="container mt-5">
    <h1>Sugerencias y Preguntas de Usuarios</h1>

    <?php
    $sql = "SELECT s.id_mensaje, s.tipo_mensaje, s.mensaje, s.fecha_recibido, s.estado, c.nombre, c.apellido, c.email 
            FROM sugerencias_y_preguntas s
            LEFT JOIN clientes c ON s.id_cliente = c.id_cliente
            ORDER BY s.fecha_recibido DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table class=\"table table-striped\">";
        echo "<thead><tr><th>ID Mensaje</th><th>Tipo</th><th>Mensaje</th><th>Fecha</th><th>Estado</th><th>Cliente (Nombre)</th><th>Cliente (Email)</th></tr></thead>";
        echo "<tbody>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id_mensaje'] . "</td>";
            echo "<td>" . $row['tipo_mensaje'] . "</td>";
            echo "<td>" . htmlspecialchars(substr($row['mensaje'], 0, 100)) . (strlen($row['mensaje']) > 100 ? '...' : '') . "</td>";
            echo "<td>" . $row['fecha_recibido'] . "</td>";
            echo "<td>" . $row['estado'] . "</td>";
            echo "<td>" . htmlspecialchars($row['nombre'] . " " . $row['apellido']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<div class=\"alert alert-info\">No hay sugerencias o preguntas.</div>";
    }
    $conn->close();
    ?>
</div>

<?php include '../componentes/footer.php'; ?>
