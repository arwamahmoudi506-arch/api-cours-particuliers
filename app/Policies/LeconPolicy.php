<?php

namespace App\Policies;

use App\Models\Lecon;
use App\Models\User;

class LeconPolicy
{
    /**
     * Determine whether the user can update the lesson: only the teacher who owns it.
     */
    public function update(User $user, Lecon $lecon): bool
    {
        return $user->id === $lecon->user_id;
    }

    /**
     * Determine whether the user can delete the lesson: only the teacher who owns it.
     */
    public function delete(User $user, Lecon $lecon): bool
    {
        return $this->update($user, $lecon);
    }
}
