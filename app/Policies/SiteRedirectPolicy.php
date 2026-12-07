<?php

namespace App\Policies;

use App\Models\SiteRedirect;
use App\Models\User;

class SiteRedirectPolicy
{
    public function viewAny(User $user): bool { return $user->is_admin === true; }
    public function create(User $user): bool { return $user->is_admin === true; }
    public function update(User $user, SiteRedirect $redirect): bool { return $user->is_admin === true; }
    public function delete(User $user, SiteRedirect $redirect): bool { return $user->is_admin === true; }
}
