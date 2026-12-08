<?php
// Datos de la pagina (arreglos simples para no repetir HTML)
$integrantes = [
    'Barzola Barre Ambar Magdalena',
    'Cobos Chele Tania Pamela',
    'Diaz Trujillo Manuel Francisco',
    'Lindao Yager Roger Clifford',
    'Chamorro Diaz Dilan Smith',
];

// Cada fila: elemento, como se aplica en SIBIO, estado (clave) y texto del estado
$matriz = [
    ['Plataforma tecnologica',
     'PHP orientado a objetos con arquitectura MVC, PDO y MySQL sobre XAMPP. El carrito usa la misma API REST de SIBIO y una interfaz en HTML y JavaScript. Se eligio porque el sistema ya esta construido asi: se reutilizan modelos, repositorios y conexion, sin licencias ni plataformas nuevas, y el volumen de una biblioteca universitaria no justifica otra.',
     'existente', 'Existente; modulo de carrito por extender'],
    ['Catalogo digital',
     'Se comercializan ejemplares de los libros de la tabla libros. El comprador ve titulo, autor, anio de publicacion, precio y disponibilidad (stock); solo puede comprar libros con stock mayor que 0.',
     'existente', 'Existente; falta el campo precio'],
    ['Carrito de compras',
     'Se guarda en la sesion PHP como lista de idLibro y cantidad. Agregar: valida que la cantidad no supere el stock. Modificar: la cantidad va de 1 hasta el stock. Eliminar: quita el articulo y recalcula. Importes: subtotal = precio x cantidad; total = suma de subtotales, calculado en el servidor.',
     'desarrollo', 'En desarrollo'],
    ['Medio de pago',
     'Tarjeta de credito/debito simulada, sin pasarela real. Una funcion PHP devuelve aprobado o rechazado (tarjeta de prueba terminada en 0000 = rechazada). Permite probar ambos resultados sin manejar dinero y no se guardan numeros de tarjeta.',
     'desarrollo', 'En desarrollo'],
    ['Confirmacion del pedido',
     'Antes de intentar el pago, el pedido se guarda con estado "pendiente" (idPedido autoincremental, datos del comprador, fecha, total) y su detalle. Con el pago aprobado, una transaccion PDO revalida el stock, lo descuenta y pasa el pedido a "pagado". Con el pago rechazado pasa a "rechazado" y el stock no cambia; el comprador puede reintentar sobre el mismo pedido. Si un paso falla, se hace rollback.',
     'desarrollo', 'En desarrollo; tablas pedidos y detallePedido por crear'],
];

$pasosProceso = [
    'Seleccionar libros del catalogo.',
    'Agregar o modificar productos en el carrito.',
    'Validar cantidad contra stock disponible. Si no alcanza: informar y ajustar la cantidad (vuelve al paso 2).',
    'Calcular el total de la compra.',
    'Registrar los datos del comprador y guardar el pedido como "pendiente".',
    'Seleccionar el medio de pago simulado y procesar el pago.',
    'Si el pago es rechazado: marcar el pedido como "rechazado", informar al comprador y permitir reintentar (vuelve al paso 6) o cancelar.',
    'Si el pago es aprobado: descontar el stock, marcar el pedido como "pagado" y mostrar la confirmacion.',
];

$sqlProyectado = <<<'SQL'
-- PROYECTADO: aun no esta en database/esquema.sql
ALTER TABLE libros ADD COLUMN precio DECIMAL(8,2) NOT NULL DEFAULT 0.00;

CREATE TABLE pedidos (
    idPedido INT AUTO_INCREMENT PRIMARY KEY,
    nombreComprador VARCHAR(150) NOT NULL,
    emailComprador VARCHAR(150) NOT NULL,
    fechaPedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    estado ENUM('pendiente','pagado','rechazado') NOT NULL DEFAULT 'pendiente'
) ENGINE=InnoDB;

CREATE TABLE detallePedido (
    idDetalle INT AUTO_INCREMENT PRIMARY KEY,
    idPedido INT NOT NULL,
    idLibro INT NOT NULL,
    cantidad INT NOT NULL,
    precioUnitario DECIMAL(8,2) NOT NULL,
    FOREIGN KEY (idPedido) REFERENCES pedidos(idPedido) ON DELETE CASCADE,
    -- RESTRICT (no CASCADE): borrar un libro no debe borrar el historial de ventas
    FOREIGN KEY (idLibro) REFERENCES libros(idLibro) ON DELETE RESTRICT
) ENGINE=InnoDB;
SQL;

$phpProyectado = <<<'PHP'
// PROYECTADO: confirmacion del pedido con pago aprobado
$conn->beginTransaction();
try {
    // Bloquea la fila del libro y revalida el stock dentro de la transaccion
    $buscar = $conn->prepare('SELECT stock, precio FROM libros WHERE idLibro = :id FOR UPDATE');
    $total = 0;
    foreach ($carrito as $idLibro => $cantidad) {
        $buscar->execute([':id' => $idLibro]);
        $libro = $buscar->fetch(PDO::FETCH_ASSOC);
        if (!$libro || $libro['stock'] < $cantidad) {
            throw new RuntimeException('Stock insuficiente');
        }
        $total += $libro['precio'] * $cantidad;
    }

    // Registra el pedido (el idPedido lo genera AUTO_INCREMENT)
    $conn->prepare('INSERT INTO pedidos (nombreComprador, emailComprador, total, estado)
                    VALUES (:n, :e, :t, "pagado")')
         ->execute([':n' => $nombre, ':e' => $email, ':t' => $total]);
    $idPedido = (int)$conn->lastInsertId();

    // Inserta el detalle y descuenta el stock de cada libro
    // (INSERT INTO detallePedido ... y UPDATE libros SET stock = stock - :cant ...)

    $conn->commit();
} catch (Throwable $e) {
    $conn->rollBack(); // si algo falla, el stock queda como estaba
}
PHP;
?>
<?php require __DIR__ . '/../layout/header.php'; ?>

<section class="panel">
    <h1>Avance Unidad 2: Comercio electronico y carrito de compras</h1>
    <p class="descripcion-panel">
        Sistemas de Informacion Avanzada &middot; Unidad 2 &middot; Temas 2.3 (plataformas y tecnologias de comercio electronico)
        y 2.4 (medios y pasarelas de pago).
    </p>
    <p>
        <strong>Proyecto:</strong> SIBIO, Sistema de Gestion de Prestamos de Libros (modulo de comercio electronico).<br>
        <strong>Paralelo:</strong> 6B &middot; <strong>Docente:</strong> MSI. Carlota Delgado Vera<br>
        <strong>Presentacion del proyecto integrador:</strong> 2 de diciembre de 2026
    </p>
    <p><strong>Integrantes:</strong></p>
    <ul>
        <?php foreach ($integrantes as $nombre): ?>
            <li><?php echo htmlspecialchars($nombre); ?></li>
        <?php endforeach; ?>
    </ul>
    <p class="nota-alcance">
        <strong>Alcance:</strong> esta pagina documenta el funcionamiento existente o proyectado del sistema.
        No se usan pasarelas de pago reales y el carrito todavia no esta implementado: los componentes que
        siguen en desarrollo se senalan en la columna <em>Estado</em>. La actividad es formativa y sirve
        para recibir retroalimentacion antes de la presentacion final.
    </p>
</section>

<section class="panel">
    <h2>1. Matriz de analisis tecnologico</h2>
    <div class="tabla-responsiva">
        <table class="tabla-datos">
            <thead>
            <tr><th>Elemento</th><th>Como se aplica en SIBIO</th><th>Estado</th></tr>
            </thead>
            <tbody>
            <?php foreach ($matriz as $fila): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($fila[0]); ?></strong></td>
                    <td><?php echo htmlspecialchars($fila[1]); ?></td>
                    <td>
                        <span class="badge <?php echo $fila[2] === 'existente' ? 'badge-verde' : 'badge-ambar'; ?>">
                            <?php echo htmlspecialchars($fila[3]); ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="panel">
    <h2>2. Diagrama del proceso de compra</h2>
    <p class="descripcion-panel">Desde la seleccion de productos hasta la confirmacion del pedido, con las alternativas de stock insuficiente y pago rechazado.</p>
    <div class="diagrama">
        <img src="img/diagrama-proceso-compra.png"
             alt="Diagrama de flujo del proceso de compra: seleccion de libros, carrito, validacion de stock, total, datos del comprador, pago simulado, confirmacion o rechazo del pedido">
    </div>
    <details>
        <summary>Ver el proceso en texto</summary>
        <ol>
            <?php foreach ($pasosProceso as $paso): ?>
                <li><?php echo htmlspecialchars($paso); ?></li>
            <?php endforeach; ?>
        </ol>
    </details>
</section>

<section class="panel">
    <h2>3. Modelo de datos y logica proyectados</h2>
    <p class="descripcion-panel">Propuesta para el carrito. Todavia no forma parte de <code>database/esquema.sql</code> ni del codigo.</p>
    <pre class="bloque-codigo"><code><?php echo htmlspecialchars($sqlProyectado); ?></code></pre>
    <pre class="bloque-codigo"><code><?php echo htmlspecialchars($phpProyectado); ?></code></pre>
</section>

<section class="panel">
    <h2>4. Reflexion tecnica</h2>
    <p>
        El componente mas importante es la validacion de disponibilidad con el descuento de stock dentro de la
        transaccion de confirmacion. Si falla, el sistema podria vender mas ejemplares de los que existen (stock
        negativo) o cobrar un pedido sin descontar el inventario. En SIBIO ya vimos algo parecido en la Unidad 1:
        <code>actualizar()</code> solo suma stock al devolver un libro y eliminar un prestamo activo no lo repone,
        por lo que el stock dejo de ser confiable. En el carrito, ese error haria que el comprador pague por un
        libro agotado y que la biblioteca pierda control de su inventario. Por eso el stock se valida al agregar
        al carrito y se revalida y descuenta dentro de una transaccion con rollback.
    </p>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
