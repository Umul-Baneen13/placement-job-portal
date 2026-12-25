<?php

namespace Database\Seeders;

use App\Models\{Skill, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $skills = collect(['PHP', 'Laravel', 'Vue', 'MySQL', 'Git'])->map(fn ($n) => Skill::create(['name' => $n]));
        User::factory()->create(['email' => 'admin@example.com', 'role' => 'admin']);

        foreach (range(1, 3) as $i) {
            $employer = User::factory()->create(['email' => "employer$i@example.com", 'role' => 'employer']);
            $company = $employer->companies()->make(['name' => "Sample Company $i", 'city' => 'Karachi']);
            $company->slug = "sample-company-$i";
            $company->save();
            $job = $company->opportunities()->create(['title' => "Sample Developer $i", 'description' => 'Synthetic job post.', 'type' => 'internship', 'status' => 'active']);
            $job->skills()->attach($skills->random(2)->pluck('id'));
        }
        foreach (range(1, 5) as $i) {
            $user = User::factory()->create(['email' => "candidate$i@example.com"]);
            $profile = $user->candidateProfile()->create(['headline' => 'Sample candidate', 'city' => 'Lahore']);
            $profile->skills()->attach($skills->random(2)->pluck('id'));
        }
    }
}
