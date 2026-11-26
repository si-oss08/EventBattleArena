<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Support\Facades\Hash;

class FirestoreUserProvider implements UserProvider
{
    public function __construct(protected readonly string $model = User::class) {}

    public function retrieveById($identifier): ?Authenticatable
    {
        return $this->createModel()->newQuery()->find($identifier);
    }

    public function retrieveByToken($identifier, $token): ?Authenticatable
    {
        $user = $this->retrieveById($identifier);

        return $user !== null && hash_equals((string) $user->getRememberToken(), $token)
            ? $user
            : null;
    }

    public function updateRememberToken(Authenticatable $user, $token): void
    {
        $user->setRememberToken($token);
        $user->save();
    }

    public function retrieveByCredentials(array $credentials): ?Authenticatable
    {
        $query = $this->createModel()->newQuery();

        foreach ($credentials as $key => $value) {
            if (str_contains((string) $key, 'password')) {
                continue;
            }

            if (is_array($value)) {
                $query->whereIn($key, $value);
            } else {
                $query->where($key, $value);
            }
        }

        return $query->first();
    }

    public function validateCredentials(Authenticatable $user, array $credentials): bool
    {
        $plain = (string) ($credentials['password'] ?? '');

        if ($plain === '') {
            return false;
        }

        return Hash::check($plain, (string) $user->getAuthPassword());
    }

    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false): void
    {
        $plain = (string) ($credentials['password'] ?? '');

        if ($plain === '' || ! Hash::needsRehash((string) $user->getAuthPassword())) {
            return;
        }

        if (! $force && ! Hash::check($plain, (string) $user->getAuthPassword())) {
            return;
        }

        $user->forceFill([
            'password' => Hash::make($plain),
        ])->save();
    }

    /**
     * @return class-string<User>
     */
    public function getModel(): string
    {
        return $this->model;
    }

    protected function createModel(): User
    {
        $model = new $this->model;

        if (! $model instanceof User) {
            throw new \LogicException(class_basename($this->model).' must extend '.User::class.'.');
        }

        return $model;
    }
}
