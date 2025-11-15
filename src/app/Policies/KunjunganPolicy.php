<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Kunjungan;
use Illuminate\Auth\Access\HandlesAuthorization;

class KunjunganPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Kunjungan');
    }

    public function view(AuthUser $authUser, Kunjungan $kunjungan): bool
    {
        return $authUser->can('View:Kunjungan');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Kunjungan');
    }

    public function update(AuthUser $authUser, Kunjungan $kunjungan): bool
    {
        return $authUser->can('Update:Kunjungan');
    }

    public function delete(AuthUser $authUser, Kunjungan $kunjungan): bool
    {
        return $authUser->can('Delete:Kunjungan');
    }

}