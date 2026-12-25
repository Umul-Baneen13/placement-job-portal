<?php

namespace App\Http\Controllers;

use App\Models\{Company, Opportunity};
use App\Http\Requests\{CandidateProfileRequest, CompanyRequest, OpportunityRequest};
use App\Services\{OpportunityService, ProfileService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class OpportunityController extends Controller
{
    public function index() { return Opportunity::active()->with(['company', 'skills'])->latest()->paginate(20); }

    public function show(Opportunity $opportunity)
    {
        if ($opportunity->status !== 'active') {
            Gate::authorize('update', $opportunity->load('company'));
        }
        return $opportunity->load(['company', 'skills']);
    }

    public function store(OpportunityRequest $request, OpportunityService $service)
    {
        $company = Company::findOrFail($request->validated('company_id'));
        Gate::authorize('create', [Opportunity::class, $company]);
        return response()->json($service->save($company, $request->validated()), 201);
    }

    public function update(OpportunityRequest $request, Opportunity $opportunity, OpportunityService $service)
    {
        Gate::authorize('update', $opportunity->load('company'));
        return $service->save($opportunity, $request->validated());
    }

    public function destroy(Opportunity $opportunity)
    {
        Gate::authorize('delete', $opportunity->load('company'));
        $opportunity->delete();
        return response()->noContent();
    }
}
