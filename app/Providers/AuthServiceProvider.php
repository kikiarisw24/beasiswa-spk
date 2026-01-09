<?php

namespace App\Providers;

use App\Models\Ranking;
use App\Policies\RankingPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Ranking::class => RankingPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
