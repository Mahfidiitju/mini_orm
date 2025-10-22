<?php

namespace App\Models;

use App\Core\Database;
use PDO;

abstract class Model
{
    protected static $table; // Child must define this
    protected $pdo;
    protected $attributes = [];

    public function __construct(array $attributes = [])
    {
        $this->pdo = Database::getInstance();
        $this->attributes = $attributes;
    }

    // Magic getter (access attributes dynamically)
    public function __get($name)
    {
        $accessor = 'get' . ucfirst($name) . 'Attribute';
        if (method_exists($this, $accessor)) {
            return $this->$accessor();
        }
        return $this->attributes[$name] ?? null;
    }

    // Magic setter (mutate before storing)
    public function __set($name, $value)
    {
        $mutator = 'set' . ucfirst($name) . 'Attribute';
        if (method_exists($this, $mutator)) {
            $this->$mutator($value);
        } else {
            $this->attributes[$name] = $value;
        }
    }

    // Get all records
    public static function all(): array
    {
        $pdo = Database::getInstance();
        $table = static::$table;
        $stmt = $pdo->query("SELECT * FROM {$table}");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new static($row), $rows);
    }

    // Find by ID
    public static function find(int $id): ?static
    {
        $pdo = Database::getInstance();
        $table = static::$table;
        $stmt = $pdo->prepare("SELECT * FROM {$table} WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new static($row) : null;
    }

    // Create new record
    public static function create(array $data): static
    {
        $pdo = Database::getInstance();
        $table = static::$table;

        $columns = implode(',', array_keys($data));
        $placeholders = implode(',', array_fill(0, count($data), '?'));

        $stmt = $pdo->prepare("INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})");
        $stmt->execute(array_values($data));

        $id = $pdo->lastInsertId();
        $data['id'] = $id;

        return new static($data);
    }

    // Save (insert or update)
    public function save(): bool
    {
        $table = static::$table;

        if (isset($this->attributes['id'])) {
            // Update existing record
            $fields = array_keys($this->attributes);
            $sets = implode(',', array_map(fn($f) => "{$f} = ?", $fields));
            $values = array_values($this->attributes);

            $stmt = $this->pdo->prepare("UPDATE {$table} SET {$sets} WHERE id = ?");
            $values[] = $this->attributes['id'];
            return $stmt->execute($values);
        } else {
            // Insert new record
            $columns = implode(',', array_keys($this->attributes));
            $placeholders = implode(',', array_fill(0, count($this->attributes), '?'));
            $stmt = $this->pdo->prepare("INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})");
            $result = $stmt->execute(array_values($this->attributes));
            if ($result) {
                $this->attributes['id'] = $this->pdo->lastInsertId();
            }
            return $result;
        }
    }

    // Convert to array (for JSON response)
    public function toArray(): array
    {
        return $this->attributes;
    }
}
