<?php
namespace App\Http\Traits;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Query\Builder as QueryBuilder;

trait CanLoadRelationships
{
    protected function shouldIncludeRelation(string $relation): bool
    {
        $include = request()->query('include');

        if(!$include) {
            return false;
        }

        $relations = array_map('trim', explode(',', $include));

        return in_array($relation, $relations, true);
    }

    public function loadRelationships(
        Model|EloquentBuilder|QueryBuilder|HasMany $for,
        ? array $relations = null,
    ): Model|EloquentBuilder|QueryBuilder|HasMany{
        $relations = $relations ?? $this->relations ?? [];

        foreach($relations as $relation) {
            $for->when(
                $this->shouldIncludeRelation($relation),
                fn() => $for instanceof Model ? $for->load($relation) : $for->with($relation)
            );
        }

        return $for;
    }
}
