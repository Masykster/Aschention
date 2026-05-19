<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Traits\HasTeamScope;

class Deal extends Model
{
    use HasFactory, SoftDeletes, HasTeamScope;

    protected $fillable = [
        'team_id', 'name', 'amount', 'currency', 'close_date',
        'pipeline_id', 'stage_id', 'contact_id', 'company_id',
        'owner_id', 'probability', 'status', 'lost_reason'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'close_date' => 'date',
    ];

    public function pipeline()
    {
        return $this->belongsTo(Pipeline::class);
    }

    public function stage()
    {
        return $this->belongsTo(PipelineStage::class, 'stage_id');
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}