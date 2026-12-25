<?php

namespace App\Policies;

use App\Models\{Application, Company, Opportunity, User};

class OpportunityPolicy
{
    public function before(User $user): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function create(User $u, Company $c): bool { return $u->id === $c->user_id; }
    public function update(User $u, Opportunity $o): bool { return $u->id === $o->company?->user_id; }
    public function delete(User $u, Opportunity $o): bool { return $this->update($u, $o); }
}
