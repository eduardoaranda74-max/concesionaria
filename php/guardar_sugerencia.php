<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $tipo_mensaje = $_POST['tipo_mensaje'];
    $mensaje = $_POST['mensaje'];

    $id_cliente = null;

    // Verificar si el cliente ya existe
    $stmt = $conn->prepare("SELECT id_cliente FROM clientes WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $id_cliente = $row['id_cliente'];
    } else {
        // Si el cliente no existe, crearlo
        $stmt_insert = $conn->prepare("INSERT INTO clientes (nombre, apellido, email) VALUES (?, ?, ?)");
        $stmt_insert->bind_param("sss", $nombre, $apellido, $email);
        if ($stmt_insert->execute()) {
            $id_cliente = $stmt_insert->insert_id;
        } else {
            // Manejar error en la creación del cliente
            echo "Error al crear el cliente: " . $conn->error;
            exit();
        }
        $stmt_insert->close();
    }
    $stmt->close();

    // Insertar el mensaje
    if ($id_cliente) {
        $fecha_recibido = date('Y-m-d H:i:s');
        $stmt_msg = $conn->prepare("INSERT INTO sugerencias_y_preguntas (id_cliente, tipo_mensaje, mensaje, fecha_recibido) VALUES (?, ?, ?, ?)");
        $stmt_msg->bind_param("isss", $id_cliente, $tipo_mensaje, $mensaje, $fecha_recibido);
        
        if ($stmt_msg->execute()) {
            header("Location: ../sugerencias.php?status=success");
        } else {
            echo "Error al guardar el mensaje: " . $conn->error;
        }
        $stmt_msg->close();
    }

    $conn->close();
} else {
    header("Location: ../sugerencias.php");
}
?>