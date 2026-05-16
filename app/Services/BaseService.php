<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseService
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->query();

        foreach ($filters as $field => $value) {
            if (!empty($value)) {
                if ($field === 'search') {
                    $query->where(function ($q) use ($value) {
                        $q->where('name', 'like', "%{$value}%")
                          ->orWhere('id', 'like', "%{$value}%");
                    });
                } elseif (in_array($field, ['status', 'department_id', 'category_id', 'brand_id', 'unit_id', 'warehouse_id', 'customer_id', 'supplier_id', 'project_id'])) {
                    $query->where($field, $value);
                }
            }
        }

        return $query->latest()->paginate($perPage);
    }

    public function findById(int $id): ?Model
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Model
    {
        $record = $this->findById($id);
        $record->update($data);
        return $record->fresh();
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function getForDropdown(): array
    {
        return $this->model->pluck('name', 'id')->toArray();
    }
}
