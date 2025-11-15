<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Resep;
use Illuminate\Auth\Access\HandlesAuthorization;

class ResepPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Resep');
    }

    public function view(AuthUser $authUser, Resep $resep): bool
    {
        return $authUser->can('View:Resep');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Resep');
    }

    public function update(AuthUser $authUser, Resep $resep): bool
    {
        return $authUser->can('Update:Resep');
    }

    public function delete(AuthUser $authUser, Resep $resep): bool
    {
        return $authUser->can('Delete:Resep');
    }

}