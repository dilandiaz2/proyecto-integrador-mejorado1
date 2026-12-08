<?php
require_once __DIR__ . '/RepositoryInterface.php';

/**
 * UsuarioRepository
 * Encapsula el acceso a datos de la entidad Usuario (autenticacion).
 */
class UsuarioRepository implements RepositoryInterface {
    private PDO $conn;

    public function __construct(PDO $conn) {
        $this->conn = $conn;
    }

    public function listarTodos(): array {
        $stmt = $this->conn->query("SELECT idUsuario, nombre, email, fechaRegistro FROM usuarios");
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE idUsuario = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    public function buscarPorEmail(string $email): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $fila = $stmt->fetch();
        return $fila ?: null;
    }

    public function crear(string $nombre, string $email, string $passwordPlano): bool {
        $hash = password_hash($passwordPlano, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare(
            "INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)"
        );
        return $stmt->execute([
            ':nombre'   => $nombre,
            ':email'    => $email,
            ':password' => $hash,
        ]);
    }

    public function eliminar(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM usuarios WHERE idUsuario = :id");
        return $stmt->execute([':id' => $id]);
    }
}
