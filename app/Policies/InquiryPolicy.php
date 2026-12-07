<?php

namespace App\Policies;

use App\Models\Inquiry;
use App\Models\User;

class InquiryPolicy
{
    public function viewAny(User $user): bool { return $user->is_admin === true; }
    public function view(User $user, Inquiry $inquiry): bool { return $user->is_admin === true; }
    public function update(User $user, Inquiry $inquiry): bool { return $user->is_admin === true; }
    public function delete(User $user, Inquiry $inquiry): bool { return $user->is_admin === true; }
}
