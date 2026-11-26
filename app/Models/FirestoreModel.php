<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Eloquent yang datanya disimpan di Firestore melalui repository.
 */
abstract class FirestoreModel extends Model
{
    public function newEloquentBuilder($query): FirestoreQueryBuilder
    {
        return new FirestoreQueryBuilder($query);
    }

    /**
     * @param  Builder<Model>  $query
     */
    protected function newBelongsToMany(
        Builder $query,
        Model $parent,
        $table,
        $foreignPivotKey,
        $relatedPivotKey,
        $parentKey,
        $relatedKey,
        $relationName = null,
    ): FirestoreBelongsToMany {
        return new FirestoreBelongsToMany(
            $query,
            $parent,
            $table,
            $foreignPivotKey,
            $relatedPivotKey,
            $parentKey,
            $relatedKey,
            $relationName,
        );
    }
}
