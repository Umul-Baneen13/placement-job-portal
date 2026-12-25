<?php

namespace App\Policies;

use App\Models\{Application, Company, Opportunity, User};

class CompanyPolicy
{
    public function before(User $user): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function create(User $u): bool { return $u->role === 'employer'; }
    public function update(User $u, Company $c): bool { return $u->id === $c->user_id; }
    public function delete(User $u, Company $c): bool { return $this->update($u, $c); }
}
