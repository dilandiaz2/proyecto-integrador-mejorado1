<?php require __DIR__ . '/../layout/header.php'; ?>

<section class="panel">
    <h1>Gestion de prestamos</h1>
    <p class="descripcion-panel">
        Este modulo consume la API REST (<code>api/prestamos.php</code>) mediante JavaScript (Fetch API),
        sin recargar la pagina.
    </p>

    <form id="formPrestamo" class="formulario" novalidate>
        <input type="hidden" id="idPrestamo" name="idPrestamo" value="">

        <label for="idLibro">Libro</label>
        <select id="idLibro" name="idLibro" required>
            <option value="">-- Selecciona un libro --</option>
            <?php foreach ($libros as $l): ?>
                <option value="<?php echo (int)$l['idLibro']; ?>">
                    <?php echo htmlspecialchars($l['titulo']); ?> (stock: <?php echo (int)$l['stock']; ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label for="nombrePrestatario">Nombre del prestatario</label>
        <input type="text" id="nombrePrestatario" name="nombrePrestatario" required>

        <label for="fechaPrestamo">Fecha de prestamo</label>
        <input type="date" id="fechaPrestamo" name="fechaPrestamo" required>

        <div id="campoDevolucion" class="oculto">
            <label for="fechaDevolucion">Fecha de devolucion</label>
            <input type="date" id="fechaDevolucion" name="fechaDevolucion">

            <label for="estado">Estado</label>
            <select id="estado" name="estado">
                <option value="prestado">Prestado</option>
                <option value="devuelto">Devuelto</option>
            </select>
        </div>

        <button type="submit" class="btn-primario" id="btnGuardarPrestamo">Registrar prestamo</button>
        <button type="button" class="btn-secundario oculto" id="btnCancelarEdicion">Cancelar</button>
    </form>

    <p id="mensajePrestamo" class="mensaje-estado"></p>

    <h2>Prestamos registrados</h2>
    <div class="tabla-responsiva">
        <table class="tabla-datos">
            <thead>
            <tr>
                <th>ID</th>
                <th>Libro</th>
                <th>Prestatario</th>
                <th>F. Prestamo</th>
                <th>F. Devolucion</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody id="cuerpoTablaPrestamos">
                <tr><td colspan="7" class="celda-vacia">Cargando prestamos...</td></tr>
            </tbody>
        </table>
    </div>
</section>

<script>
    // Token CSRF disponible para las peticiones Fetch (se envia en cabecera personalizada)
    const CSRF_TOKEN = "<?php echo htmlspecialchars($token); ?>";
</script>
<script src="js/prestamos.js"></script>

<?php require __DIR__ . '/../layout/footer.php'; ?>
