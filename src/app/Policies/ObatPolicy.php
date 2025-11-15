<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Obat;
use Illuminate\Auth\Access\HandlesAuthorization;

class ObatPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Obat');
    }

    public function view(AuthUser $authUser, Obat $obat): bool
    {
        return $authUser->can('View:Obat');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Obat');
    }

    public function update(AuthUser $authUser, Obat $obat): bool
    {
        return $authUser->can('Update:Obat');
    }

    public function delete(AuthUser $authUser, Obat $obat): bool
    {
        return $authUser->can('Delete:Obat');
    }

}