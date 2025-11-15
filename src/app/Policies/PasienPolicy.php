<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Pasien;
use Illuminate\Auth\Access\HandlesAuthorization;

class PasienPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Pasien');
    }

    public function view(AuthUser $authUser, Pasien $pasien): bool
    {
        return $authUser->can('View:Pasien');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Pasien');
    }

    public function update(AuthUser $authUser, Pasien $pasien): bool
    {
        return $authUser->can('Update:Pasien');
    }

    public function delete(AuthUser $authUser, Pasien $pasien): bool
    {
        return $authUser->can('Delete:Pasien');
    }

}