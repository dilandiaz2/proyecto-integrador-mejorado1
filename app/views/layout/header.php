<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBIO - Sistema de Prestamos de Libros</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
    <div class="marca">SIBIO<span>Biblioteca Universitaria</span></div>
    <?php if (Auth::estaAutenticado()): $u = Auth::usuarioActual(); ?>
        <nav class="navbar">
            <a href="index.php?accion=libros">Libros</a>
            <a href="index.php?accion=prestamos">Prestamos</a>
            <a href="index.php?accion=comercio">Comercio (Unidad 2)</a>
            <span class="usuario-activo">Hola, <?php echo htmlspecialchars($u['nombre']); ?></span>
            <a href="index.php?accion=logout" class="btn-salir">Salir</a>
        </nav>
    <?php endif; ?>
</header>
<main class="contenedor">
