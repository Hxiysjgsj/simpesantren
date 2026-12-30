<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\EnvHealthAggregate;
use App\Models\User;

class EnvHealthAggregatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::PIMPINAN->value,
            RoleName::MANAJER_SARPRAS->value,
            RoleName::PETUGAS_KESLING->value,
        ]);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::PETUGAS_KESLING->value,
        ]);
    }

    public function update(User $user, EnvHealthAggregate $aggregate): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, EnvHealthAggregate $aggregate): bool
    {
        return $user->hasRole(RoleName::SUPER_ADMIN->value);
    }
}
