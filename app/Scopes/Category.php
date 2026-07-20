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
        // JSON consumers want the full tree. Hiding sub-categories here forces
        // every one of them to remember withSubCategory(), and the ones that
        // forget silently return a truncated list.
        if (request()->expectsJson()) {
            return;
        }

        $builder->whereNull('parent_id');
    }
}
