<?php

namespace App\Services;

use App\Models\{CandidateProfile, User};
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ProfileService
{
    public function save(User $user, array $data): CandidateProfile
    {
        return DB::transaction(function () use ($user, $data) {
            $profile = $user->candidateProfile()->updateOrCreate([], Arr::except($data, 'skill_ids'));
            if (array_key_exists('skill_ids', $data)) {
                $profile->skills()->sync($data['skill_ids']);
            }
            return $profile->load('skills');
        });
    }
}
