<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Contact;
use App\Policies\ContactPolicy;
use App\Models\Company;
use App\Policies\CompanyPolicy;
use App\Models\Deal;
use App\Policies\DealPolicy;
use App\Models\Activity;
use App\Policies\ActivityPolicy;
use App\Models\Note;
use App\Policies\NotePolicy;
use App\Models\Task;
use App\Policies\TaskPolicy;
use App\Models\Pipeline;
use App\Policies\PipelinePolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Contact::class => ContactPolicy::class,
        Company::class => CompanyPolicy::class,
        Deal::class => DealPolicy::class,
        Activity::class => ActivityPolicy::class,
        Note::class => NotePolicy::class,
        Task::class => TaskPolicy::class,
        Pipeline::class => PipelinePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            return $user->hasRole('admin') ? true : null;
        });
    }
}
