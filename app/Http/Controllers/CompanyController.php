<?php

namespace App\Http\Controllers;

use App\Models\{Company, Opportunity};
use App\Http\Requests\{CandidateProfileRequest, CompanyRequest, OpportunityRequest};
use App\Services\{OpportunityService, ProfileService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CompanyController extends Controller
{
    public function index(Request $request) { return $request->user()->companies()->paginate(20); }

    public function store(CompanyRequest $request)
    {
        Gate::authorize('create', Company::class);
        $company = $request->user()->companies()->make($request->validated());
        $company->slug = Str::slug($company->name).'-'.Str::lower(Str::random(6));
        $company->save();
        return response()->json($company, 201);
    }

    public function show(Company $company) { Gate::authorize('update', $company); return $company; }

    public function update(CompanyRequest $request, Company $company)
    {
        Gate::authorize('update', $company);
        $company->update($request->validated());
        return $company;
    }

    public function destroy(Company $company)
    {
        Gate::authorize('delete', $company);
        $company->delete();
        return response()->noContent();
    }
}
