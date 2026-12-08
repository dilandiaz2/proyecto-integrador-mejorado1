<?php
/**
 * ComercioController
 * Muestra la documentacion del avance de la Unidad 2 (comercio electronico).
 * Es una pagina informativa: no consulta la base de datos ni modifica datos,
 * por eso no necesita conexion PDO ni token CSRF.
 */
class ComercioController {

    public function mostrarAvance(): void {
        require __DIR__ . '/../views/comercio/avance.php';
    }
}
