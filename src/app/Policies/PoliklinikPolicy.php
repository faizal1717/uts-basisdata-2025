<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Poliklinik;
use Illuminate\Auth\Access\HandlesAuthorization;

class PoliklinikPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Poliklinik');
    }

    public function view(AuthUser $authUser, Poliklinik $poliklinik): bool
    {
        return $authUser->can('View:Poliklinik');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Poliklinik');
    }

    public function update(AuthUser $authUser, Poliklinik $poliklinik): bool
    {
        return $authUser->can('Update:Poliklinik');
    }

    public function delete(AuthUser $authUser, Poliklinik $poliklinik): bool
    {
        return $authUser->can('Delete:Poliklinik');
    }

}