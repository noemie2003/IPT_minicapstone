@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-blue-500 to-purple-600 text-white">
            <h1 class="text-2xl font-bold">Volunteers Report</h1>
            <p class="text-sm opacity-90">Generated on {{ now()->format('Y-m-d H:i') }}</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Opportunity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Organization</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hours</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($volunteers as $vol)
                    <tr>
                        <td class="px-6 py-4">
                            {{ $vol->user->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $vol->serviceOpportunity->title ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $vol->serviceOpportunity->organization->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 font-medium">
                            {{ $vol->hours_contributed ?? 0 }} hrs
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">
                                {{ $vol->status ?? 'Pending' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($vol->image)
                                <img src="{{ Storage::url($vol->image) }}" alt="Volunteer image" class="w-16 h-16 object-cover rounded">
                            @else
                                No image
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">No volunteer records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4 text-center">
<a href="{{ route('dashboard') }}" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 mr-4">Back to Dashboard</a>
<a href="{{ route('reports', ['download' => 'pdf']) }}" class="bg-gradient-to-r from-purple-500 to-pink-500 text-white px-6 py-2 rounded-lg hover:shadow-lg transform hover:-translate-y-1 transition-all font-semibold">
    <i class="fas fa-download mr-2"></i>Download PDF Report
</a>
    </div>
</div>
@endsection

