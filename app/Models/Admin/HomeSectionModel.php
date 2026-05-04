<?php

namespace App\Models\Admin;

class HomeSectionModel
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getAll(string $table, array $where = []): array
    {
        $builder = $this->db->table($table);
        if ($where) $builder->where($where);
        $columns = $this->db->getFieldNames($table);
        if (in_array('sort_order', $columns)) {
            $builder->orderBy('sort_order', 'ASC');
        }
        $builder->orderBy('id', 'ASC');
        return $builder->get()->getResultArray();
    }

    public function getById(string $table, int $id): ?array
    {
        return $this->db->table($table)->where('id', $id)->get()->getRowArray() ?: null;
    }

    public function insert(string $table, array $data): bool
    {
        return $this->db->table($table)->insert($data);
    }

    public function update(string $table, int $id, array $data): bool
    {
        return $this->db->table($table)->where('id', $id)->update($data);
    }

    public function delete(string $table, int $id): bool
    {
        return $this->db->table($table)->where('id', $id)->delete();
    }

    public function toggleStatus(string $table, int $id): bool
    {
        $row = $this->getById($table, $id);
        if (!$row) return false;
        return $this->db->table($table)->where('id', $id)->update(['status' => $row['status'] == 1 ? 0 : 1]);
    }
}
