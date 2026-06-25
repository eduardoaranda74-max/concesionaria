<?php include 'componentes/header.php'; ?>

<div class="container mt-5">
    <h2>Preguntas y Sugerencias</h2>
    <p>Tu opinión es importante para nosotros. Déjanos tu pregunta o sugerencia a continuación.</p>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="alert alert-success" role="alert">
            ¡Gracias! Hemos recibido tu mensaje.
        </div>
    <?php endif; ?>

    <form action="php/guardar_sugerencia.php" method="POST">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>
        <div class="mb-3">
            <label for="apellido" class="form-label">Apellido</label>
            <input type="text" class="form-control" id="apellido" name="apellido" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Correo Electrónico</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="tipo_mensaje" class="form-label">Tipo de Mensaje</label>
            <select class="form-select" id="tipo_mensaje" name="tipo_mensaje">
                <option value="pregunta">Pregunta</option>
                <option value="sugerencia">Sugerencia</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="mensaje" class="form-label">Mensaje</label>
            <textarea class="form-control" id="mensaje" name="mensaje" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Enviar Mensaje</button>
    </form>
</div>

<?php include 'componentes/footer.php'; ?>