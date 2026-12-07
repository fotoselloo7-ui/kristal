<?php

namespace App\Policies;

use App\Models\Content;
use App\Models\User;

class ContentPolicy
{
    public function viewAny(User $user): bool { return $user->canManageContent(); }
    public function view(User $user, Content $content): bool { return $user->canManageContent(); }
    public function create(User $user): bool { return $user->canManageContent(); }
    public function update(User $user, Content $content): bool { return $user->canManageContent(); }
    public function delete(User $user, Content $content): bool { return $user->canManageContent(); }
}
