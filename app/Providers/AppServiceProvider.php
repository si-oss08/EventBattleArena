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
use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\DatabasePresenceVerifierInterface;
use Illuminate\Validation\Rules\Password;
use Kreait\Firebase\Contract\Firestore;
use Kreait\Firebase\Factory;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Factory::class, function (): Factory {
            $factory = new Factory;
            $project = config('firebase.default');
            $transport = config("firebase.projects.{$project}.firestore.transport");

            return is_string($transport) && $transport !== ''
                ? $factory->withFirestoreClientConfig(['transport' => $transport])
                : $factory;
        });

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
        $this->ensureStorageDirectoriesExist();
        $this->configureDefaults();
    }

    /**
     * Recreate storage directories that shared hosts drop when extracting an archive.
     *
     * Without storage/framework/views, Laravel throws "Please provide a valid cache path."
     */
    protected function ensureStorageDirectoriesExist(): void
    {
        foreach ([
            'framework/views',
            'framework/cache/data',
            'framework/sessions',
            'logs',
        ] as $directory) {
            $path = storage_path($directory);

            if (is_dir($path)) {
                continue;
            }

            try {
                File::ensureDirectoryExists($path, 0755, true);
            } catch (\Throwable) {
                // Leave the original failure visible instead of masking it here.
            }
        }

        // config/view.php resolves the compiled path with realpath(), which returns
        // false while the directory is still missing and leaves Blade without a cache path.
        $compiledPath = config('view.compiled');

        if (! is_string($compiledPath) || $compiledPath === '') {
            config(['view.compiled' => storage_path('framework/views')]);
        }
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
