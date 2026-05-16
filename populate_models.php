<?php

$dir = __DIR__ . '/app/Models/';

$models = [
    'User' => <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected \$fillable = [
        'name', 'email', 'password', 'avatar', 'role', 'team_id',
    ];

    protected \$hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function team()
    {
        return \$this->belongsTo(Team::class);
    }
}
PHP,
    'Team' => <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected \$fillable = ['name', 'owner_id'];

    public function owner()
    {
        return \$this->belongsTo(User::class, 'owner_id');
    }

    public function users()
    {
        return \$this->hasMany(User::class);
    }
}
PHP,
    'Contact' => <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use HasFactory, SoftDeletes;

    protected \$fillable = [
        'first_name', 'last_name', 'email', 'phone', 'mobile',
        'job_title', 'company_id', 'owner_id', 'lead_status',
        'lifecycle_stage', 'source', 'country', 'city', 'address', 'website'
    ];

    public function company()
    {
        return \$this->belongsTo(Company::class);
    }

    public function owner()
    {
        return \$this->belongsTo(User::class, 'owner_id');
    }

    public function deals()
    {
        return \$this->hasMany(Deal::class);
    }

    public function activities()
    {
        return \$this->hasMany(Activity::class);
    }

    public function scopeByOwner(\$query, \$ownerId)
    {
        return \$query->where('owner_id', \$ownerId);
    }

    public function scopeByStage(\$query, \$stage)
    {
        return \$query->where('lifecycle_stage', \$stage);
    }
}
PHP,
    'Company' => <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected \$fillable = [
        'name', 'domain', 'industry', 'phone', 'country', 'city',
        'employee_count', 'annual_revenue', 'description', 'owner_id'
    ];

    protected \$casts = [
        'annual_revenue' => 'decimal:2',
    ];

    public function owner()
    {
        return \$this->belongsTo(User::class, 'owner_id');
    }

    public function contacts()
    {
        return \$this->hasMany(Contact::class);
    }

    public function deals()
    {
        return \$this->hasMany(Deal::class);
    }

    public function activities()
    {
        return \$this->hasMany(Activity::class);
    }
}
PHP,
    'Deal' => <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Deal extends Model
{
    use HasFactory, SoftDeletes;

    protected \$fillable = [
        'name', 'amount', 'currency', 'close_date',
        'pipeline_id', 'stage_id', 'contact_id', 'company_id',
        'owner_id', 'probability', 'status', 'lost_reason'
    ];

    protected \$casts = [
        'amount' => 'decimal:2',
        'close_date' => 'date',
    ];

    public function pipeline()
    {
        return \$this->belongsTo(Pipeline::class);
    }

    public function stage()
    {
        return \$this->belongsTo(PipelineStage::class, 'stage_id');
    }

    public function contact()
    {
        return \$this->belongsTo(Contact::class);
    }

    public function company()
    {
        return \$this->belongsTo(Company::class);
    }

    public function owner()
    {
        return \$this->belongsTo(User::class, 'owner_id');
    }

    public function activities()
    {
        return \$this->hasMany(Activity::class);
    }
}
PHP,
    'Pipeline' => <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pipeline extends Model
{
    use HasFactory;

    protected \$fillable = [
        'name', 'team_id', 'is_default', 'order'
    ];

    protected \$casts = [
        'is_default' => 'boolean',
    ];

    public function team()
    {
        return \$this->belongsTo(Team::class);
    }

    public function stages()
    {
        return \$this->hasMany(PipelineStage::class)->orderBy('order');
    }
}
PHP,
    'PipelineStage' => <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PipelineStage extends Model
{
    use HasFactory;

    protected \$fillable = [
        'pipeline_id', 'name', 'probability', 'order',
        'is_won', 'is_lost', 'color'
    ];

    protected \$casts = [
        'is_won' => 'boolean',
        'is_lost' => 'boolean',
    ];

    public function pipeline()
    {
        return \$this->belongsTo(Pipeline::class);
    }

    public function deals()
    {
        return \$this->hasMany(Deal::class, 'stage_id');
    }
}
PHP,
    'Activity' => <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected \$fillable = [
        'type', 'subject', 'body', 'due_date', 'completed_at',
        'contact_id', 'company_id', 'deal_id', 'owner_id'
    ];

    protected \$casts = [
        'due_date' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function contact()
    {
        return \$this->belongsTo(Contact::class);
    }

    public function company()
    {
        return \$this->belongsTo(Company::class);
    }

    public function deal()
    {
        return \$this->belongsTo(Deal::class);
    }

    public function owner()
    {
        return \$this->belongsTo(User::class, 'owner_id');
    }
}
PHP,
    'Tag' => <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected \$fillable = ['name', 'color', 'team_id'];

    public function team()
    {
        return \$this->belongsTo(Team::class);
    }
}
PHP,
    'CustomField' => <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomField extends Model
{
    use HasFactory;

    protected \$fillable = [
        'team_id', 'entity_type', 'name', 'key', 'type',
        'options', 'is_required', 'order'
    ];

    protected \$casts = [
        'options' => 'array',
        'is_required' => 'boolean',
    ];

    public function team()
    {
        return \$this->belongsTo(Team::class);
    }

    public function values()
    {
        return \$this->hasMany(CustomFieldValue::class);
    }
}
PHP,
    'CustomFieldValue' => <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomFieldValue extends Model
{
    use HasFactory;

    protected \$fillable = [
        'custom_field_id', 'entity_id', 'entity_type', 'value'
    ];

    public function customField()
    {
        return \$this->belongsTo(CustomField::class);
    }
}
PHP,
    'EmailLog' => <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    use HasFactory;

    protected \$fillable = [
        'from', 'to', 'subject', 'body', 'status',
        'contact_id', 'owner_id', 'sent_at'
    ];

    protected \$casts = [
        'sent_at' => 'datetime',
    ];

    public function contact()
    {
        return \$this->belongsTo(Contact::class);
    }

    public function owner()
    {
        return \$this->belongsTo(User::class, 'owner_id');
    }
}
PHP,
];

foreach ($models as $name => $content) {
    file_put_contents($dir . $name . '.php', $content);
    echo "Updated Model: $name\n";
}

