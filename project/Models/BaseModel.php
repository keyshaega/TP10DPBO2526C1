<?php
require_once __DIR__ . '/../config/database.php';

abstract class BaseModel {
    protected PDO $db;
    protected string $table;
    protected array $fillable = [];

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function all(): array {
        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool {
        $columns = $this->fillable;
        $placeholders = array_map(fn($column) => ':' . $column, $columns);
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($this->pick($data));
    }

    public function update(int $id, array $data): bool {
        $sets = array_map(fn($column) => "$column = :$column", $this->fillable);
        $sql = "UPDATE {$this->table} SET " . implode(', ', $sets) . " WHERE id = :id";
        $values = $this->pick($data);
        $values['id'] = $id;
        return $this->db->prepare($sql)->execute($values);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    protected function pick(array $data): array {
        $result = [];
        foreach ($this->fillable as $column) $result[$column] = $data[$column] ?? null;
        return $result;
    }
}
