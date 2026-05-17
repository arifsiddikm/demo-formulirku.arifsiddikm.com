<?php

namespace App\Providers;

use App\Models\Form;
use App\Policies\FormPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        Form::class => FormPolicy::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Fix setLocale error
        Carbon::setLocale(config('app.locale', 'id'));
        setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'Indonesian');

        // Register policies
        Gate::policy(Form::class, FormPolicy::class);
    }
}
