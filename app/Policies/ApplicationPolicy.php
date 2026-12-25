<?php

namespace App\Policies;

use App\Models\{Application, Company, Opportunity, User};

class ApplicationPolicy
{
    public function before(User $user): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $u, Application $a): bool { return $u->id === $a->candidate->user_id || $this->updateStatus($u, $a); }
    public function create(User $u): bool { return $u->role === 'candidate'; }
    public function updateStatus(User $u, Application $a): bool { return $u->id === $a->opportunity->company?->user_id; }
    public function withdraw(User $u, Application $a): bool { return $u->id === $a->candidate->user_id; }
}
