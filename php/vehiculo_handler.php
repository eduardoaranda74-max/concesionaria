<?php
include 'session_check.php';
include 'db_connection.php';

// Directorio donde se guardarán las imágenes
$upload_dir = '../imagenes/vehiculos_uploads/';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_vehiculo = $_POST['id_vehiculo'] ?? null;
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $anio = $_POST['anio'];
    $precio = $_POST['precio'];
    $descripcion = $_POST['descripcion'];
    $estado = $_POST['estado'];

    if ($id_vehiculo) {
        // Actualizar vehículo existente
        $stmt = $conn->prepare("UPDATE vehiculos SET marca=?, modelo=?, anio=?, precio=?, descripcion=?, estado=? WHERE id_vehiculo=?");
        $stmt->bind_param("ssisssi", $marca, $modelo, $anio, $precio, $descripcion, $estado, $id_vehiculo);
    } else {
        // Insertar nuevo vehículo
        $stmt = $conn->prepare("INSERT INTO vehiculos (marca, modelo, anio, precio, descripcion, estado) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisss", $marca, $modelo, $anio, $precio, $descripcion, $estado);
    }

    if ($stmt->execute()) {
        $vehiculo_id_for_images = $id_vehiculo ? $id_vehiculo : $conn->insert_id;

        // Manejar subida de imágenes
        if (!empty($_FILES['imagenes']['name'][0])) {
            foreach ($_FILES['imagenes']['name'] as $key => $name) {
                $file_tmp = $_FILES['imagenes']['tmp_name'][$key];
                $file_ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                $new_file_name = uniqid('vehiculo_') . '.' . $file_ext;
                $target_file = $upload_dir . $new_file_name;
                $db_path = 'imagenes/vehiculos_uploads/' . $new_file_name;

                if (move_uploaded_file($file_tmp, $target_file)) {
                    $stmt_img = $conn->prepare("INSERT INTO vehiculo_imagenes (id_vehiculo, ruta_imagen) VALUES (?, ?)");
                    $stmt_img->bind_param("is", $vehiculo_id_for_images, $db_path);
                    $stmt_img->execute();
                    $stmt_img->close();
                } else {
                    echo "Error al subir la imagen: " . $name;
                }
            }
        }
        header("Location: ../admin/vehiculos.php");
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();

} elseif (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id_vehiculo = $_GET['id'] ?? null;
    if ($id_vehiculo) {
        // Eliminar imágenes asociadas primero
        $stmt_img = $conn->prepare("SELECT ruta_imagen FROM vehiculo_imagenes WHERE id_vehiculo = ?");
        $stmt_img->bind_param("i", $id_vehiculo);
        $stmt_img->execute();
        $result_img = $stmt_img->get_result();
        while($row_img = $result_img->fetch_assoc()) {
            unlink('../' . $row_img['ruta_imagen']); // Eliminar archivo físico
        }
        $stmt_img->close();

        $stmt = $conn->prepare("DELETE FROM vehiculos WHERE id_vehiculo = ?");
        $stmt->bind_param("i", $id_vehiculo);
        if ($stmt->execute()) {
            header("Location: ../admin/vehiculos.php");
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
    $conn->close();

} elseif (isset($_GET['action']) && $_GET['action'] == 'delete_image') {
    $id_imagen = $_GET['id_imagen'] ?? null;
    $id_vehiculo = $_GET['id_vehiculo'] ?? null;

    if ($id_imagen) {
        $stmt_img = $conn->prepare("SELECT ruta_imagen FROM vehiculo_imagenes WHERE id_imagen = ?");
        $stmt_img->bind_param("i", $id_imagen);
        $stmt_img->execute();
        $result_img = $stmt_img->get_result();
        if ($row_img = $result_img->fetch_assoc()) {
            unlink('../' . $row_img['ruta_imagen']); // Eliminar archivo físico
        }
        $stmt_img->close();

        $stmt = $conn->prepare("DELETE FROM vehiculo_imagenes WHERE id_imagen = ?");
        $stmt->bind_param("i", $id_imagen);
        if ($stmt->execute()) {
            header("Location: ../admin/vehiculo_form.php?id=" . $id_vehiculo);
        } else {
            echo "Error al eliminar imagen: " . $stmt->error;
        }
        $stmt->close();
    }
    $conn->close();

} else {
    header("Location: ../admin/vehiculos.php");
}
?>