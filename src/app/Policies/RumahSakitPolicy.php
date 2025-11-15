<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\RumahSakit;
use Illuminate\Auth\Access\HandlesAuthorization;

class RumahSakitPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:RumahSakit');
    }

    public function view(AuthUser $authUser, RumahSakit $rumahSakit): bool
    {
        return $authUser->can('View:RumahSakit');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:RumahSakit');
    }

    public function update(AuthUser $authUser, RumahSakit $rumahSakit): bool
    {
        return $authUser->can('Update:RumahSakit');
    }

    public function delete(AuthUser $authUser, RumahSakit $rumahSakit): bool
    {
        return $authUser->can('Delete:RumahSakit');
    }

}