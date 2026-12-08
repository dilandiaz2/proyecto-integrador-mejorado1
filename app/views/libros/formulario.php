<?php require __DIR__ . '/../layout/header.php'; ?>

<?php
// Valores por defecto si es un registro nuevo (no se esta editando)
$idEditar    = $libro['idLibro'] ?? "";
$tituloEditar = $libro['titulo'] ?? "";
$autorEditar  = $libro['autor'] ?? "";
$anioEditar   = $libro['anioPublicacion'] ?? "";
$stockEditar  = $libro['stock'] ?? "";
?>

<section class="panel">
    <h1><?php echo $idEditar !== "" ? "Editar libro" : "Registrar nuevo libro"; ?></h1>

    <form method="POST" action="index.php?accion=guardarLibro" class="formulario" id="formLibro" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
        <input type="hidden" name="idLibro" value="<?php echo htmlspecialchars($idEditar); ?>">

        <label for="titulo">Titulo</label>
        <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($tituloEditar); ?>" required>

        <label for="autor">Autor</label>
        <input type="text" id="autor" name="autor" value="<?php echo htmlspecialchars($autorEditar); ?>" required>

        <label for="anioPublicacion">Anio de publicacion</label>
        <input type="number" id="anioPublicacion" name="anioPublicacion" min="1000" max="2100"
               value="<?php echo htmlspecialchars((string)$anioEditar); ?>" required>

        <label for="stock">Stock disponible</label>
        <input type="number" id="stock" name="stock" min="0"
               value="<?php echo htmlspecialchars((string)$stockEditar); ?>" required>

        <button type="submit" class="btn-primario">
            <?php echo $idEditar !== "" ? "Actualizar" : "Guardar"; ?>
        </button>
        <?php if ($idEditar !== ""): ?>
            <a href="index.php?accion=libros" class="btn-secundario">Cancelar</a>
        <?php endif; ?>
    </form>
</section>
