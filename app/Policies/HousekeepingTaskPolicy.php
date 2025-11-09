<?php

namespace App\Policies;

use App\Models\HousekeepingTask;
use App\Models\User;

class HousekeepingTaskPolicy
{
    public function viewAny(User $u): bool
    {
        return in_array($u->role, ['receptionist','admin'], true);
    }

    public function view(User $u, HousekeepingTask $t): bool
    {
        return $this->viewAny($u) || $t->assignee_id === $u->id;
    }

    public function create(User $u): bool
    {
        return in_array($u->role, ['receptionist','admin'], true);
    }

    public function update(User $u, HousekeepingTask $t): bool
    {
        // Staff can update anything; assignee can update their own task (status/title/notes/time)
        if ($this->viewAny($u)) return true;
        return $t->assignee_id === $u->id;
    }

    public function delete(User $u, HousekeepingTask $t): bool
    {
        return $u->role === 'admin';
    }
}
