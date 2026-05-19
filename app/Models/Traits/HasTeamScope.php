<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasTeamScope
{
    protected static function bootHasTeamScope()
    {
        static::addGlobalScope('team', function (Builder $builder) {
            if (auth()->check()) {
                $builder->where($builder->getQuery()->from . '.team_id', auth()->user()->team_id);
            }
        });

        static::creating(function ($model) {
            if (auth()->check() && !$model->team_id) {
                $model->team_id = auth()->user()->team_id;
            }
        });
    }
}
