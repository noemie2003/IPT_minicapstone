@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white shadow-md rounded-lg p-8">
            <h1 class="text-3xl font-bold mb-4">{{ $organization->name }}</h1>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contact Email</label>
                    <p class="text-lg">{{ $organization->contact_email }}</p>
                </div>

                @if($organization->description)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <p>{{ $organization->description }}</p>
                </div>
                @endif

                <div class="mt-6 flex space-x-4">
                    <a href="{{ route('organizations.edit', $organization) }}" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">Edit</a>
                    <a href="{{ route('organizations.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

