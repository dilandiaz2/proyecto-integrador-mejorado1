<?php
require_once __DIR__ . '/RepositoryInterface.php';
require_once __DIR__ . '/LibroRepository.php';

/**
 * PrestamoRepository
 * Encapsula el acceso a datos de la entidad Prestamo usando PDO.
 * Se relaciona con libros (idLibro) y usuarios (idUsuario).
 */
class PrestamoRepository implements RepositoryInterface {
    private PDO $conn;
    private LibroRepository $libroRepository;

    public function __construct(PDO $conn) {
        $this->conn = $conn;
        $this->libroRepository = new LibroRepository($conn);
    }

    // READ: listado con JOIN a libros
    public function listarTodos(): array {
        $stmt = $this->conn->query(
            "SELECT p.idPrestamo, p.idLibro, p.idUsuario, p.nombrePrestatario,
                    p.fechaPrestamo, p.fechaDevolucion, p.estado,
                    l.titulo AS tituloLibro, u.nombre AS nombreUsuario
             FROM prestamos p
             INNER JOIN libros l ON p.idLibro = l.idLibro
             INNER JOIN usuarios u ON p.idUsuario = u.idUsuario
             ORDER BY p.fechaPrestamo DESC"
        );
        return $stmt->fetchAll();
    }

    // READ: un prestamo por id
    public function buscarPorId(int $id): ?array {
        $stmt = $this->conn->prepare(
            "SELECT p.*, l.titulo AS tituloLibro
             FROM prestamos p
             INNER JOIN libros l ON p.idLibro = l.idLibro
             WHERE p.idPrestamo = :id"
        );
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    // CREATE: registra el prestamo y descuenta el stock del libro en una transaccion
    public function crear(int $idLibro, int $idUsuario, string $nombrePrestatario, string $fechaPrestamo): bool {
        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare(
                "INSERT INTO prestamos (idLibro, idUsuario, nombrePrestatario, fechaPrestamo, estado)
                 VALUES (:idLibro, :idUsuario, :nombre, :fecha, 'prestado')"
            );
            $stmt->execute([
                ':idLibro'   => $idLibro,
                ':idUsuario' => $idUsuario,
                ':nombre'    => $nombrePrestatario,
                ':fecha'     => $fechaPrestamo,
            ]);

            $this->libroRepository->ajustarStock($idLibro, -1);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // UPDATE: actualiza datos del prestamo (y devuelve stock si cambia a "devuelto")
    public function actualizar(int $id, string $nombrePrestatario, string $fechaDevolucion, string $estado): bool {
        try {
            $this->conn->beginTransaction();

            $anterior = $this->buscarPorId($id);

            $stmt = $this->conn->prepare(
                "UPDATE prestamos
                 SET nombrePrestatario = :nombre, fechaDevolucion = :fechaDevolucion, estado = :estado
                 WHERE idPrestamo = :id"
            );
            $stmt->execute([
                ':nombre'          => $nombrePrestatario,
                ':fechaDevolucion' => $fechaDevolucion ?: null,
                ':estado'          => $estado,
                ':id'              => $id,
            ]);

            // Si el prestamo pasa de "prestado" a "devuelto", se repone el stock
            if ($anterior && $anterior['estado'] === 'prestado' && $estado === 'devuelto') {
                $this->libroRepository->ajustarStock((int)$anterior['idLibro'], +1);
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // DELETE
    public function eliminar(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM prestamos WHERE idPrestamo = :id");
        return $stmt->execute([':id' => $id]);
    }
}
