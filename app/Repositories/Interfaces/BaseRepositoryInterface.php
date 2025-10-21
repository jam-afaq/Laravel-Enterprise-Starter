<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BaseRepositoryInterface
{
    /**
     * @param array|null $with
     * @param array $columns
     * @return Collection
     */
    public function all(array $with = null, array $columns = ['*']): Collection;

    /**
     * @param int $perPage
     * @param array|null $with
     * @param array $columns
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function paginate(int $perPage = 10, array $with = null, array $columns = ['*'], array $filters = []): LengthAwarePaginator;

    /**
     * @param int $id
     * @param array|null $with
     * @return Model|null
     */
    public function find(int $id, array $with = null): ?Model;

    /**
     * @param int $id
     * @param array|null $with
     * @return mixed
     */
    public function findOrFail(int $id, array $with = null): mixed;

    /**
     * @param string $column
     * @param mixed $value
     * @param array|null $with
     * @return Model|null
     */
    public function findBy(string $column, mixed $value, array $with = null): ?Model;

    /**
     * @param array $conditions
     * @param array|null $with
     * @return Collection
     */
    public function findWhere(array $conditions, array $with = null): Collection;

    /**
     * @param array $data
     * @return mixed
     */
    public function create(array $data): mixed;

    /**
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function update(int $id, array $data): mixed;

    /**
     * @param array $conditions
     * @param array $data
     * @return mixed
     */
    public function updateOrCreate(array $conditions, array $data): mixed;

    /**
     * @param int $id
     * @return bool|null
     */
    public function delete(int $id): ?bool;

    /**
     * @param int $id
     * @return bool|null
     */
    public function forceDelete(int $id): ?bool;

    /**
     * @param int $id
     * @return bool|null
     */
    public function restore(int $id): ?bool;

    /**
     * @param array $relations
     * @return $this
     */
    public function with(array $relations): static;

    /**
     * @param string $column
     * @param string $direction
     * @return $this
     */
    public function orderBy(string $column, string $direction = 'asc'): static;

    /**
     * @return Builder
     */
    public function query(): Builder;
}
