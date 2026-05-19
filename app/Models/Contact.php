<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Traits\HasTeamScope;

class Contact extends Model
{
    use HasFactory, SoftDeletes, HasTeamScope;

    protected $fillable = [
        'team_id', 'first_name', 'last_name', 'email', 'phone', 'mobile',
        'job_title', 'company_id', 'owner_id', 'lead_status',
        'lifecycle_stage', 'source', 'country', 'city', 'address', 'website'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function deals()
    {
        return $this->hasMany(Deal::class);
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

    public function scopeByOwner($query, $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }

    public function scopeByStage($query, $stage)
    {
        return $query->where('lifecycle_stage', $stage);
    }
}