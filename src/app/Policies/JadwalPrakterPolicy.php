<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\JadwalPrakter;
use Illuminate\Auth\Access\HandlesAuthorization;

class JadwalPrakterPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:JadwalPrakter');
    }

    public function view(AuthUser $authUser, JadwalPrakter $jadwalPrakter): bool
    {
        return $authUser->can('View:JadwalPrakter');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:JadwalPrakter');
    }

    public function update(AuthUser $authUser, JadwalPrakter $jadwalPrakter): bool
    {
        return $authUser->can('Update:JadwalPrakter');
    }

    public function delete(AuthUser $authUser, JadwalPrakter $jadwalPrakter): bool
    {
        return $authUser->can('Delete:JadwalPrakter');
    }

}