<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesion - SIBIO</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="pagina-auth">
<div class="tarjeta-auth">
    <div class="marca marca-centrada">SIBIO<span>Biblioteca Universitaria</span></div>
    <h1>Iniciar sesion</h1>

    <?php if (!empty($error)): ?>
        <p class="mensaje-error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?accion=procesarLogin" class="formulario" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">

        <label for="email">Correo electronico</label>
        <input type="email" id="email" name="email" required autofocus>

        <label for="password">Contrasena</label>
        <input type="password" id="password" name="password" required minlength="6">

        <button type="submit" class="btn-primario">Ingresar</button>
    </form>

    <p class="enlace-secundario">
        Aun no tienes cuenta? <a href="index.php?accion=registro">Registrate aqui</a>
    </p>
    <p class="enlace-secundario">
        <a href="index.php?accion=comercio">Ver avance Unidad 2 (comercio electronico)</a>
    </p>
</div>

<script src="js/validaciones.js"></script>
</body>
</html>
