<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Dokter;
use Illuminate\Auth\Access\HandlesAuthorization;

class DokterPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Dokter');
    }

    public function view(AuthUser $authUser, Dokter $dokter): bool
    {
        return $authUser->can('View:Dokter');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Dokter');
    }

    public function update(AuthUser $authUser, Dokter $dokter): bool
    {
        return $authUser->can('Update:Dokter');
    }

    public function delete(AuthUser $authUser, Dokter $dokter): bool
    {
        return $authUser->can('Delete:Dokter');
    }

}