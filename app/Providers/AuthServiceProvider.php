<?php

namespace App\Providers;

use App\Models\Poli;
use App\Models\Dokter;
use App\Models\Antrian;
use App\Policies\PoliPolicy;
use App\Policies\DokterPolicy;
use App\Policies\AntrianPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Poli::class => PoliPolicy::class,
        Dokter::class => DokterPolicy::class,
        Antrian::class => AntrianPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
