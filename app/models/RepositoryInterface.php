<?php
/**
 * RepositoryInterface
 * Contrato comun que deben cumplir todas las clases Repository del sistema,
 * garantizando que cada entidad exponga las mismas operaciones basicas (CRUD).
 */
interface RepositoryInterface {
    public function listarTodos(): array;
    public function buscarPorId(int $id): ?array;
    public function eliminar(int $id): bool;
}
