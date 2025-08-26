<?php

namespace App\Policies;

use App\Models\Menu;
use App\Models\User;

class MenuPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isFranchise();
    }

    public function view(User $user, Menu $menu): bool
    {
        return $user->isFranchise() && $user->franchise && $user->franchise->id === $menu->franchise_id;
    }

    public function create(User $user): bool
    {
        return $user->isFranchise() && $user->franchise;
    }

    public function update(User $user, Menu $menu): bool
    {
        return $user->isFranchise() && $user->franchise && $user->franchise->id === $menu->franchise_id;
    }

    public function delete(User $user, Menu $menu): bool
    {
        return $user->isFranchise() && $user->franchise && $user->franchise->id === $menu->franchise_id;
    }
}