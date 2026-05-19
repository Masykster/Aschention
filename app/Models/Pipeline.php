<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTeamScope;

class Pipeline extends Model
{
    use HasFactory, HasTeamScope;

    protected $fillable = [
        'name', 'team_id', 'is_default', 'order'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function stages()
    {
        return $this->hasMany(PipelineStage::class)->orderBy('order');
    }
}