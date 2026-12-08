<section class="panel">
    <h2>Listado de libros</h2>
    <div class="tabla-responsiva">
        <table class="tabla-datos">
            <thead>
            <tr>
                <th>ID</th>
                <th>Titulo</th>
                <th>Autor</th>
                <th>Anio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($libros)): ?>
                <tr><td colspan="6" class="celda-vacia">Aun no hay libros registrados.</td></tr>
            <?php endif; ?>
            <?php foreach ($libros as $fila): ?>
                <tr>
                    <td><?php echo (int)$fila['idLibro']; ?></td>
                    <td><?php echo htmlspecialchars($fila['titulo']); ?></td>
                    <td><?php echo htmlspecialchars($fila['autor']); ?></td>
                    <td><?php echo (int)$fila['anioPublicacion']; ?></td>
                    <td>
                        <span class="badge <?php echo (int)$fila['stock'] === 0 ? 'badge-rojo' : 'badge-verde'; ?>">
                            <?php echo (int)$fila['stock']; ?>
                        </span>
                    </td>
                    <td class="celda-acciones">
                        <a href="index.php?accion=editarLibro&id=<?php echo (int)$fila['idLibro']; ?>">Editar</a>
                        |
                        <a href="index.php?accion=eliminarLibro&id=<?php echo (int)$fila['idLibro']; ?>&csrf_token=<?php echo htmlspecialchars($token); ?>"
                           onclick="return confirm('Seguro que deseas eliminar este libro?');">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
