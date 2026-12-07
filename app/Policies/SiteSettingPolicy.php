<?php

namespace App\Policies;

use App\Models\SiteSetting;
use App\Models\User;

class SiteSettingPolicy
{
    public function viewAny(User $user): bool { return $user->is_admin === true; }
    public function update(User $user, SiteSetting $settings): bool { return $user->is_admin && $settings->key === 'identity'; }
}
