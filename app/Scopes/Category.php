<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class Category implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $builder
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @return void
     */
    public function apply(Builder $builder, Model $model)
    {
        // JSON consumers want the full tree. Callers that specifically want a
        // parent-only listing should say so on the query rather than relying on
        // this scope to do it for them.
        if (request()->expectsJson()) {
            return;
        }

        $builder->whereNull('parent_id');
    }
}
