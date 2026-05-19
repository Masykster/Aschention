<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Traits\HasTeamScope;

class Company extends Model
{
    use HasFactory, SoftDeletes, HasTeamScope;

    protected $fillable = [
        'team_id', 'name', 'domain', 'industry', 'phone', 'country', 'city',
        'employee_count', 'annual_revenue', 'description', 'owner_id'
    ];

    protected $casts = [
        'annual_revenue' => 'decimal:2',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function deals()
    {
        return $this->hasMany(Deal::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
}