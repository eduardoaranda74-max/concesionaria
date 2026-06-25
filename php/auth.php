<?php
session_start();

// Credenciales (cámbialas en un entorno de producción)
$admin_user = 'admin';
$admin_pass_hash = '$2y$10$ezsSpv4L5MRv2U07T38paewG5plAlk6V0HGPjzoe7twZmjgCnSWqK'; // Hash for 'password123'

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $admin_user && password_verify($password, $admin_pass_hash)) {
        // Credenciales correctas
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("Location: ../admin/index.php"); // Redirigir al panel de admin
    } else {
        // Credenciales incorrectas
        header("Location: ../juaanperezadmin.php?error=1");
    }
} else {
    header("Location: ../juaanperezadmin.php");
}
?>