<?php

namespace App\Http\Controllers;

use App\Models\ServiceOpportunity;
use App\Models\Organization;
use Illuminate\Http\Request;

class ServiceOpportunityController extends Controller
{
    public function index()
    {
        $opportunities = ServiceOpportunity::with('organization')->paginate(10);
        return view('service-opportunities.index', compact('opportunities'));
    }

    public function create()
    {
        $organizations = Organization::all();
        return view('service-opportunities.create', compact('organizations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'organization_id' => 'required|exists:organizations,id',
            'slots_available' => 'required|integer|min:1',
        ]);

        ServiceOpportunity::create($request->all());

        return redirect()->route('service-opportunities.index')->with('success', 'Opportunity created.');
    }

    public function show(ServiceOpportunity $serviceOpportunity)
    {
        $serviceOpportunity->load('organization');
        return view('service-opportunities.show', compact('serviceOpportunity'));
    }

    public function edit(ServiceOpportunity $serviceOpportunity)
    {
        $organizations = Organization::all();
        return view('service-opportunities.edit', compact('serviceOpportunity', 'organizations'));
    }

    public function update(Request $request, ServiceOpportunity $serviceOpportunity)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'organization_id' => 'required|exists:organizations,id',
            'slots_available' => 'required|integer|min:1',
        ]);

        $serviceOpportunity->update($request->all());

        return redirect()->route('service-opportunities.index')->with('success', 'Opportunity updated.');
    }

    public function destroy(ServiceOpportunity $serviceOpportunity)
    {
        $serviceOpportunity->delete();
        return redirect()->route('service-opportunities.index')->with('success', 'Opportunity deleted.');
    }
}

