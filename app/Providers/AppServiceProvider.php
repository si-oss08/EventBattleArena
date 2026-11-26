<?php

namespace App\Providers;

use App\Models\User;
use App\Services\CachedDataRepository;
use App\Services\DataRepository;
use App\Services\FirestorePresenceVerifier;
use App\Services\FirestoreRepository;
use App\Services\InMemoryRepository;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\DatabasePresenceVerifierInterface;
use Illuminate\Validation\Rules\Password;
use Kreait\Firebase\Contract\Firestore;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(DataRepository::class, function (): DataRepository {
            if ($this->app->runningUnitTests()) {
                return new InMemoryRepository;
            }

            return new CachedDataRepository(
                new FirestoreRepository($this->app->make(Firestore::class)),
            );
        });

        $this->app->singleton(DatabasePresenceVerifierInterface::class, FirestorePresenceVerifier::class);
        $this->app->afterResolving('validator', function ($validator): void {
            $validator->setPresenceVerifier($this->app->make(FirestorePresenceVerifier::class));
        });

        Auth::provider('firestore', function ($app, array $config): FirestoreUserProvider {
            return new FirestoreUserProvider($config['model'] ?? User::class);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
