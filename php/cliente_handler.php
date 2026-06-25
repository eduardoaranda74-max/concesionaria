<?php
include 'session_check.php';
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_cliente = $_POST['id_cliente'] ?? null;
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];

    if ($id_cliente) {
        // Actualizar cliente existente
        $stmt = $conn->prepare("UPDATE clientes SET nombre=?, apellido=?, email=?, telefono=?, direccion=? WHERE id_cliente=?");
        $stmt->bind_param("sssssi", $nombre, $apellido, $email, $telefono, $direccion, $id_cliente);
    } else {
        // Insertar nuevo cliente
        $stmt = $conn->prepare("INSERT INTO clientes (nombre, apellido, email, telefono, direccion) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nombre, $apellido, $email, $telefono, $direccion);
    }

    if ($stmt->execute()) {
        header("Location: ../admin/clientes.php");
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
} elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id_cliente = $_GET['id'] ?? null;
    if ($id_cliente) {
        $stmt = $conn->prepare("DELETE FROM clientes WHERE id_cliente = ?");
        $stmt->bind_param("i", $id_cliente);
        if ($stmt->execute()) {
            header("Location: ../admin/clientes.php");
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
    $conn->close();
} else {
    header("Location: ../admin/clientes.php");
}
?>