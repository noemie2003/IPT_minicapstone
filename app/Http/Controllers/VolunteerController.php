<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use App\Models\User;
use App\Models\ServiceOpportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VolunteerController extends Controller
{
    public function index()
    {
        $volunteers = Volunteer::with('user', 'serviceOpportunity')->paginate(10);
        return view('volunteers.index', compact('volunteers'));
    }

    public function create()
    {
        $users = User::all();
        $opportunities = ServiceOpportunity::all();
        return view('volunteers.create', compact('users', 'opportunities'));
    }

    public function store(Request $request)
    {
$request->validate([
            'user_id' => 'required|exists:users,id',
'service_opportunity_id' => 'required|exists:service_opportunities,id',
            'status' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'hours_contributed' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $data = $request->all();
        if ($request->hasFile('image')) {
$data['image'] = $request->file('image')->store('volunteers', 'public');
        }

        if (Volunteer::where('user_id', $request->user_id)->where('service_opportunity_id', $request->service_opportunity_id)->exists()) {
            return back()->withErrors(['service_opportunity_id' => 'This user is already assigned to this opportunity.']);
        }
        Volunteer::create($data);

        return redirect()->route('volunteers.index')->with('success', 'Volunteer record created with image upload.');
    }

    // Additional CRUD methods...
    public function show(Volunteer $volunteer)
    {
        $volunteer->load('user', 'serviceOpportunity');
        return view('volunteers.show', compact('volunteer'));
    }

    public function edit(Volunteer $volunteer)
    {
        return view('volunteers.edit', compact('volunteer'));
    }

    public function update(Request $request, Volunteer $volunteer)
    {
        $request->validate([
            'status' => 'required|string|max:255',
            'hours_contributed' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $volunteer->update($request->all());
        return redirect()->route('volunteers.index');
    }

    public function destroy(Volunteer $volunteer)
    {
        if ($volunteer->image) {
            Storage::disk('public')->delete($volunteer->image);
        }
        $volunteer->delete();
        return redirect()->route('volunteers.index');
    }
}

