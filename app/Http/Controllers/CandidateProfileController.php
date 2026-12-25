<?php

namespace App\Http\Controllers;

use App\Models\{Company, Opportunity};
use App\Http\Requests\{CandidateProfileRequest, CompanyRequest, OpportunityRequest};
use App\Services\{OpportunityService, ProfileService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CandidateProfileController extends Controller
{
    public function show(Request $request)
    {
        abort_unless($request->user()->role === 'candidate', 403);
        return $request->user()->candidateProfile()->with('skills')->firstOrFail();
    }

    public function update(CandidateProfileRequest $request, ProfileService $service)
    {
        return $service->save($request->user(), $request->validated());
    }

    public function destroy(Request $request)
    {
        abort_unless($request->user()->role === 'candidate', 403);
        $request->user()->candidateProfile()->delete();
        return response()->noContent();
    }
}
