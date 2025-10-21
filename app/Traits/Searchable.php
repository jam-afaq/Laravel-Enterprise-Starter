<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Searchable
{
    /**
     * @param Builder $query
     * @param string|null $term
     * @param array|null $columns
     * @return Builder
     */
    public function scopeSearch(Builder $query, ?string $term, ?array $columns = null): Builder
    {
        if (empty($term)) {
            return $query;
        }

        $searchableColumns = $columns ?? $this->searchable ?? [];

        if (empty($searchableColumns)) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term, $searchableColumns) {
            foreach ($searchableColumns as $column) {
                $query->orWhere($column, 'LIKE', "%{$term}%");
            }
        });
    }

    /**
     * @param Builder $query
     * @param array $filters
     * @return Builder
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        foreach ($filters as $field => $value) {
            if ($value !== null && $value !== '') {
                if (is_array($value)) {
                    $query->whereIn($field, $value);
                } else {
                    $query->where($field, $value);
                }
            }
        }

        return $query;
    }
}
