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
        // API consumers want the full tree. Web requests keep the parent-only
        // listing, including the JSON AJAX that drives search and pagination on
        // the settings index, so isApi() is the correct guard here rather than
        // expectsJson().
        if (request()->isApi()) {
            return;
        }

        $builder->whereNull('parent_id');
    }
}
