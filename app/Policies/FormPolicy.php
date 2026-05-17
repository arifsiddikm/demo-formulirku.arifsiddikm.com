<?php

namespace App\Policies;

use App\Models\Form;
use App\Models\User;

class FormPolicy
{
    public function update(User $user, Form $form): bool
    {
        return $user->id === $form->user_id || $user->isAdmin();
    }

    public function delete(User $user, Form $form): bool
    {
        return $user->id === $form->user_id || $user->isAdmin();
    }
}
