<?php

namespace App\Services;

use App\Models\{Company, Opportunity};
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class OpportunityService
{
    public function save(Opportunity|Company $target, array $data): Opportunity
    {
        return DB::transaction(function () use ($target, $data) {
            $attributes = Arr::except($data, ['skill_ids', 'company_id']);
            if ($target instanceof Company) {
                $opportunity = $target->opportunities()->create($attributes);
            } else {
                $opportunity = $target;
                $opportunity->update($attributes);
            }
            if (array_key_exists('skill_ids', $data)) {
                $opportunity->skills()->sync($data['skill_ids']);
            }
            return $opportunity->load('skills');
        });
    }
}
