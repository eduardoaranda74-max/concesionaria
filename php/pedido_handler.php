<?php
include 'session_check.php';
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_compra = $_POST['id_compra'] ?? null;
    $id_cliente = $_POST['id_cliente'];
    $id_vehiculo = $_POST['id_vehiculo'];
    $fecha_compra = $_POST['fecha_compra'];
    $monto_final = $_POST['monto_final'];

    if ($id_compra) {
        // Actualizar pedido existente
        $stmt = $conn->prepare("UPDATE pedidos_y_compras SET id_cliente=?, id_vehiculo=?, fecha_compra=?, monto_final=? WHERE id_compra=?");
        $stmt->bind_param("iisdi", $id_cliente, $id_vehiculo, $fecha_compra, $monto_final, $id_compra);
    } else {
        // Insertar nuevo pedido
        $stmt = $conn->prepare("INSERT INTO pedidos_y_compras (id_cliente, id_vehiculo, fecha_compra, monto_final) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iisd", $id_cliente, $id_vehiculo, $fecha_compra, $monto_final);
    }

    if ($stmt->execute()) {
        header("Location: ../admin/pedidos.php");
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
} elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id_compra = $_GET['id'] ?? null;
    if ($id_compra) {
        $stmt = $conn->prepare("DELETE FROM pedidos_y_compras WHERE id_compra = ?");
        $stmt->bind_param("i", $id_compra);
        if ($stmt->execute()) {
            header("Location: ../admin/pedidos.php");
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
    $conn->close();
} else {
    header("Location: ../admin/pedidos.php");
}
?>