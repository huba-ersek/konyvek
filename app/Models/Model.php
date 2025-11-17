<?php

namespace App\Models;

use App\Database\Database;
use App\Interfaces\ModelInterface;

abstract class Model implements ModelInterface
{
    public $id;

    protected $db;

    protected static $table;

    protected static $idName = "id";

    protected static $idAutoIncrement = true;

    protected static $foreignFields = [];

    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // Ha vannak idegen kulcsok, akkor implementáld ezt
    protected function setForeignFields()
    {
        
    }

    function mapToModel(array $data): Model {
        $model = new static(); // Creates an instance of the current model
        foreach ($data as $key => $value) {
            if (property_exists($model, $key)) {
                $model->$key = $value;
            }
            else if ($key === static::$idName) {
                $model->id = $value;
            }
        }
        $model->setForeignFields();
        return $model;
    }

    static function select(): string
    {
        return "SELECT * FROM `" . static::$table . "` ";
    }

    static function orderBy($orderBy = []): string
    {
        if (empty($orderBy)) {
            return "";
        }

        $orderByClauses = [];

        // Extract 'orderBy' and 'direction' fields
        $fields = $orderBy['order_by'] ?? [];
        $directions = $orderBy['direction'] ?? [];

        foreach ($fields as $index => $field) {
            // Use the corresponding direction or default to 'ASC'
            $direction = $directions[$index] ?? 'ASC';
            $orderByClauses[] = "$field $direction";
        }

        if (empty($orderByClauses)) {
            return "";
        }

        return " ORDER BY " . implode(', ', $orderByClauses) . ";";
    }

    function find($id): ?static
    {
        $sql = self::select() . " WHERE `" . static::$idName . "` = :id";

        $qryResult = $this->db->execSql($sql, ['id' => $id]);
        if (empty($qryResult)) {
            return null;
        }

        return $this->mapToModel($qryResult[0]);
    }

    function all($orderBy = []): array
    {
        $sql = self::select();

        $sql .= self::orderBy($orderBy);

        $qryResult = $this->db->execSql($sql);

        if (empty($qryResult)) {
            return [];
        }

        $results = [];
        foreach ($qryResult as $row) {
            $results[] = $this->mapToModel($row);
        }

        return $results;
    }

    function delete()
    {
        $sql = "DELETE FROM `" . static::$table . "` WHERE `" . static::$idName . "` = :id";

        return $this->db->execSql($sql, ['id' => $this->id]);
    }

    private function filterForeignFields(array $properties)
    {
        return array_diff_key($properties, array_flip(static::$foreignFields));
    }

    // Létrehozásnál figyelni kell, hogy az ISBN azonosítót is beállítsuk.
    public function create()
    {
        $properties = get_object_vars($this);
        $properties = $this->filterForeignFields($properties);
        // Exclude 'id', it is auto-incremented
        if (!static::$idAutoIncrement)
            $properties[static::$idName] = $properties['id'];
        unset($properties['id']);
        unset($properties['db']);
        unset($properties['table']);

        $columns = implode(', ', array_keys($properties));

        $placeholders = [];
        foreach (array_keys($properties) as $key) {
            $placeholders[] = ":$key";
        }
        $placeholders = implode(', ', $placeholders);

        $sql = "INSERT INTO `" . static::$table . "` ($columns) VALUES ($placeholders)";

        error_log($sql);

        return $this->db->execSql($sql, $properties);
    }

    // Frissítésnél viszont ezt az azonosítót *tilos* megváltoztatni.
    public function update()
    {
        $properties = get_object_vars($this);
        $properties = $this->filterForeignFields($properties);
        unset($properties['db']);
        unset($properties['table']);
        $id = $properties['id'] ?? null;

        if (!$id) {
            $_SESSION['error_message'] = "Egyedi azonosító nincs megadva!";
            return false;
        }

        unset($properties['id']); // Exclude 'id' for the update values

        $setClauseParts = [];
        foreach (array_keys($properties) as $key) {
            $setClauseParts[] = "$key = :$key";
        }
        $setClause = implode(', ', $setClauseParts);

        $sql = "UPDATE `" . static::$table . "` SET $setClause WHERE `" . static::$idName . "` = :id";
        // Add 'id' back for the WHERE clause
        $properties['id'] = $id;

        return $this->db->execSql($sql, $properties);
    }
}
