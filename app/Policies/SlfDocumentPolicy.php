<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\SlfDocument;
use App\Models\User;

class SlfDocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            RoleName::SUPER_ADMIN->value,
            RoleName::PIMPINAN->value,
            RoleName::MANAJER_SARPRAS->value,
        ]);
    }

    public function view(User $user, SlfDocument $document): bool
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

    public function update(User $user, SlfDocument $document): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, SlfDocument $document): bool
    {
        return $this->create($user);
    }
}
