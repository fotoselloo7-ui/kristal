<?php

namespace App\Policies;

use App\Models\MediaAsset;
use App\Models\User;

class MediaAssetPolicy
{
    public function viewAny(User $user): bool { return $user->canManageContent(); }
    public function create(User $user): bool { return $user->canManageContent(); }
    public function update(User $user, MediaAsset $asset): bool { return $user->canManageContent(); }
    public function delete(User $user, MediaAsset $asset): bool
    {
        return $user->canManageContent() && ! $asset->isInUse();
    }
}
