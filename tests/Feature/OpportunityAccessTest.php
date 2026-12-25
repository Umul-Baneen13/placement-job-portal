<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpportunityAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_employer_cannot_change_another_employers_job(): void
    {
        $this->seed();
        $b = User::where('email', 'employer2@example.com')->firstOrFail();
        $a = User::where('email', 'employer1@example.com')->firstOrFail();
        $job = $a->companies()->first()->opportunities()->first();
        $data = ['title' => 'Changed', 'description' => 'x', 'type' => 'internship', 'status' => 'active'];

        $this->actingAs($b)->putJson("/portal/opportunities/{$job->id}", $data)->assertForbidden();
        $this->actingAs($b)->deleteJson("/portal/opportunities/{$job->id}")->assertForbidden();
        $this->actingAs($a)->putJson("/portal/opportunities/{$job->id}", $data)->assertOk();
    }

    public function test_admin_role_cannot_be_registered(): void
    {
        $this->post('/register', ['name' => 'X', 'email' => 'x@example.com', 'password' => 'password123',
            'password_confirmation' => 'password123', 'role' => 'admin'])->assertSessionHasErrors('role');
    }
}
