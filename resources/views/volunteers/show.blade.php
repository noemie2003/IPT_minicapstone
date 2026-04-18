@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white shadow-md rounded-lg p-8">
            <h1 class="text-3xl font-bold mb-4">Volunteer Record</h1>

            <div class="space-y-6">
                <div>
                    <h2 class="text-xl font-semibold mb-2">User</h2>
                    <p class="text-lg">{{ $volunteer->user->name ?? 'N/A' }}</p>
                </div>

                <div>
                    <h2 class="text-xl font-semibold mb-2">Service Opportunity</h2>
                    <p class="text-lg">{{ $volunteer->serviceOpportunity->title ?? 'N/A' }}</p>
                </div>

                <div>
                    <h2 class="text-xl font-semibold mb-2">Status</h2>
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                        {{ $volunteer->status }}
                    </span>
                </div>

                <div>
                    <h2 class="text-xl font-semibold mb-2">Hours Contributed</h2>
                    <p class="text-2xl font-bold text-green-600">{{ $volunteer->hours_contributed ?? 0 }} hours</p>
                </div>

                @if($volunteer->image)
                <div>
                    <h2 class="text-xl font-semibold mb-2">Image/Certificate</h2>
                    <img src="{{ Storage::url($volunteer->image) }}" alt="Volunteer image" class="w-full max-w-md h-64 object-cover rounded-lg shadow">
                </div>
                @endif

                @if($volunteer->notes)
                <div>
                    <h2 class="text-xl font-semibold mb-2">Notes</h2>
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $volunteer->notes }}</p>
                </div>
                @endif

                <div class="flex space-x-4 mt-8">
                    <a href="{{ route('volunteers.edit', $volunteer) }}" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">Edit</a>
                    <a href="{{ route('volunteers.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

