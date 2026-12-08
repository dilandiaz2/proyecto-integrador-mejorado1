<?php
require_once __DIR__ . '/RepositoryInterface.php';

/**
 * LibroRepository
 * Encapsula todo el acceso a datos (SQL) de la entidad Libro usando PDO.
 * Ninguna otra capa del sistema debe ejecutar SQL directamente sobre esta tabla.
 */
class LibroRepository implements RepositoryInterface {
    private PDO $conn;

    public function __construct(PDO $conn) {
        $this->conn = $conn;
    }

    // READ: listado completo
    public function listarTodos(): array {
        $stmt = $this->conn->query("SELECT * FROM libros ORDER BY titulo ASC");
        return $stmt->fetchAll();
    }

    // READ: un libro por id (para editar)
    public function buscarPorId(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM libros WHERE idLibro = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    // CREATE
    public function crear(string $titulo, string $autor, int $anioPublicacion, int $stock): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO libros (titulo, autor, anioPublicacion, stock)
             VALUES (:titulo, :autor, :anio, :stock)"
        );
        return $stmt->execute([
            ':titulo' => $titulo,
            ':autor'  => $autor,
            ':anio'   => $anioPublicacion,
            ':stock'  => $stock,
        ]);
    }

    // UPDATE
    public function actualizar(int $id, string $titulo, string $autor, int $anioPublicacion, int $stock): bool {
        $stmt = $this->conn->prepare(
            "UPDATE libros
             SET titulo = :titulo, autor = :autor, anioPublicacion = :anio, stock = :stock
             WHERE idLibro = :id"
        );
        return $stmt->execute([
            ':titulo' => $titulo,
            ':autor'  => $autor,
            ':anio'   => $anioPublicacion,
            ':stock'  => $stock,
            ':id'     => $id,
        ]);
    }

    // DELETE
    public function eliminar(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM libros WHERE idLibro = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Ajusta el stock disponible (usado por PrestamoRepository dentro de una transaccion)
    public function ajustarStock(int $idLibro, int $delta): bool {
        $stmt = $this->conn->prepare(
            "UPDATE libros SET stock = stock + :delta WHERE idLibro = :id"
        );
        return $stmt->execute([':delta' => $delta, ':id' => $idLibro]);
    }
}
