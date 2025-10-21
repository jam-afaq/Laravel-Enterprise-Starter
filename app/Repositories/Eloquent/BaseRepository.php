<?php

namespace App\Repositories\Eloquent;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Repositories\Interfaces\BaseRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

abstract class BaseRepository implements BaseRepositoryInterface
{
    /**
     * @var Model
     */
    protected Model $model;

    /**
     * @param Model $model
     */
    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * @param array|null $with
     * @param array $columns
     * @return Collection
     */
    public function all(array $with = null, array $columns = ['*']): Collection
    {
        $query = $this->model->newQuery();

        if ($with) {
            $query->with($with);
        }

        return $query->get($columns);
    }

    /**
     * @param int $perPage
     * @param array|null $with
     * @param array $columns
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, array $with = null, array $columns = ['*'], array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if ($with) {
            $query->with($with);
        }

        foreach ($filters as $column => $value) {
            $query->where($column, $value);
        }

        return $query->paginate($perPage, $columns);
    }

    /**
     * @param int $id
     * @param array|null $with
     * @return Model|null
     */
    public function find(int $id, array $with = null): ?Model
    {
        $query = $this->model->newQuery();

        if ($with) {
            $query->with($with);
        }

        return $query->find($id);
    }

    /**
     * @param int $id
     * @param array|null $with
     * @return mixed
     */
    public function findOrFail(int $id, array $with = null): mixed
    {
        $query = $this->model->newQuery();

        if ($with) {
            $query->with($with);
        }

        return $query->findOrFail($id);
    }

    /**
     * @param string $column
     * @param mixed $value
     * @param array|null $with
     * @return Model|null
     */
    public function findBy(string $column, mixed $value, array $with = null): ?Model
    {
        $query = $this->model->newQuery();

        if ($with) {
            $query->with($with);
        }

        return $query->where($column, $value)->first();
    }

    /**
     * @param array $conditions
     * @param array|null $with
     * @return Collection
     */
    public function findWhere(array $conditions, array $with = null): Collection
    {
        $query = $this->model->newQuery();

        if ($with) {
            $query->with($with);
        }

        foreach ($conditions as $column => $value) {
            $query->where($column, $value);
        }

        return $query->get();
    }

    /**
     * @param array $data
     * @return mixed
     */
    public function create(array $data): mixed
    {
        return $this->model->create($data);
    }

    /**
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function update(int $id, array $data): mixed
    {
        $record = $this->findOrFail($id);
        $record->update($data);
        return $record;
    }

    /**
     * @param array $conditions
     * @param array $data
     * @return mixed
     */
    public function updateOrCreate(array $conditions, array $data): mixed
    {
        return $this->model->updateOrCreate($conditions, $data);
    }

    /**
     * @param int $id
     * @return bool|null
     */
    public function delete(int $id): ?bool
    {
        $record = $this->find($id);
        return $record ? $record->delete() : false;
    }

    /**
     * @param int $id
     * @return bool|null
     */
    public function forceDelete(int $id): ?bool
    {
        $record = $this->find($id);
        return $record ? $record->forceDelete() : false;
    }

    /**
     * @param int $id
     * @return bool|null
     */
    public function restore(int $id): ?bool
    {
        $record = $this->model->withTrashed()->find($id);
        return $record ? $record->restore() : false;
    }

    /**
     * @param array $relations
     * @return $this
     */
    public function with(array $relations): static
    {
        $this->model = $this->model->with($relations);
        return $this;
    }

    /**
     * @param string $column
     * @param string $direction
     * @return $this
     */
    public function orderBy(string $column, string $direction = 'asc'): static
    {
        $this->model = $this->model->orderBy($column, $direction);
        return $this;
    }

    /**
     * @return Builder
     */
    public function query(): Builder
    {
        return $this->model->newQuery();
    }
}
