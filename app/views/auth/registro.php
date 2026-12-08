<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta - SIBIO</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="pagina-auth">
<div class="tarjeta-auth">
    <div class="marca marca-centrada">SIBIO<span>Biblioteca Universitaria</span></div>
    <h1>Crear cuenta</h1>

    <?php if (!empty($error)): ?>
        <p class="mensaje-error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?accion=registrar" class="formulario" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">

        <label for="nombre">Nombre completo</label>
        <input type="text" id="nombre" name="nombre" required autofocus>

        <label for="email">Correo electronico</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Contrasena</label>
        <input type="password" id="password" name="password" required minlength="6">
        <small>Minimo 6 caracteres.</small>

        <button type="submit" class="btn-primario">Registrarme</button>
    </form>

    <p class="enlace-secundario">
        Ya tienes cuenta? <a href="index.php?accion=login">Inicia sesion</a>
    </p>
</div>

<script src="js/validaciones.js"></script>
</body>
</html>
