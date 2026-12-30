<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Building;
use App\Models\User;

class BuildingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::PIMPINAN->value,
            RoleName::MANAJER_SARPRAS->value,
            RoleName::TEKNISI->value,
            RoleName::PETUGAS_KESLING->value,
        ]);
    }

    public function view(User $user, Building $building): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::MANAJER_SARPRAS->value,
        ]);
    }

    public function update(User $user, Building $building): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, Building $building): bool
    {
        return $this->create($user);
    }
}
