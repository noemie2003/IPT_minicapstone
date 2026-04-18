@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-bold bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent">Volunteers</h1>
            <p class="text-gray-600 mt-2">Manage volunteer records and assignments</p>
        </div>
        <a href="{{ route('volunteers.create') }}" class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-8 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
            <i class="fas fa-plus mr-2"></i>Add New Volunteer
        </a>
    </div>

    @if(session('success'))
        <div class="mb-8 p-6 bg-gradient-to-r from-green-400 to-green-500 text-white rounded-2xl shadow-lg animate-pulse">
            <i class="fas fa-check-circle text-2xl mr-3"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white/70 backdrop-blur-md rounded-3xl shadow-2xl overflow-hidden animate-slide-up">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-8 py-6 text-left text-sm font-bold text-gray-800 uppercase tracking-wider">Volunteer</th>
                        <th class="px-8 py-6 text-left text-sm font-bold text-gray-800 uppercase tracking-wider">Opportunity</th>
                        <th class="px-8 py-6 text-left text-sm font-bold text-gray-800 uppercase tracking-wider">Status</th>
                        <th class="px-8 py-6 text-left text-sm font-bold text-gray-800 uppercase tracking-wider">Hours</th>
                        <th class="px-8 py-6 text-right text-sm font-bold text-gray-800 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($volunteers as $volunteer)
                    <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200">
                        <td class="px-8 py-8">
                            <div class="flex items-center space-x-4">
                                <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg flex-shrink-0">
                                    <i class="fas fa-user text-white text-2xl"></i>
                                </div>
                                <div>
                                    <div class="font-bold text-xl text-gray-900">{{ $volunteer->user->name ?? 'N/A' }}</div>
                                    <div class="text-sm text-gray-600">{{ $volunteer->user->email ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-8">
                            <div class="font-semibold text-lg text-gray-900">{{ $volunteer->serviceOpportunity->title ?? 'N/A' }}</div>
                            <div class="text-sm text-gray-600 flex items-center">
                                <i class="fas fa-building mr-1"></i>
                                {{ $volunteer->serviceOpportunity->organization->name ?? 'N/A' }}
                            </div>
                        </td>
                        <td class="px-8 py-8">
                            <span class="inline-flex px-4 py-2 rounded-full text-sm font-bold bg-gradient-to-r {{ $volunteer->status == 'completed' ? 'from-emerald-100 to-green-200 text-emerald-800' : 'from-yellow-100 to-orange-200 text-orange-800' }} shadow-md">
                                <i class="fas fa-circle mr-2"></i>
                                {{ ucfirst($volunteer->status) }}
                            </span>
                        </td>
                        <td class="px-8 py-8">
                            <div class="text-3xl font-bold bg-gradient-to-r from-emerald-400 to-green-500 bg-clip-text text-transparent">
                                {{ number_format($volunteer->hours_contributed ?? 0, 1) }}h
                            </div>
                        </td>
                        <td class="px-8 py-8 text-right space-x-3">
                            <a href="{{ route('volunteers.show', $volunteer) }}" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600 shadow-lg transform hover:-translate-y-1 transition-all duration-200 font-medium">
                                <i class="fas fa-eye mr-2"></i>View
                            </a>
                            <a href="{{ route('volunteers.edit', $volunteer) }}" class="inline-flex items-center px-4 py-2 bg-indigo-500 text-white rounded-xl hover:bg-indigo-600 shadow-lg transform hover:-translate-y-1 transition-all duration-200 font-medium">
                                <i class="fas fa-edit mr-2"></i>Edit
                            </a>
                            <form method="POST" action="{{ route('volunteers.destroy', $volunteer) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')" class="inline-flex items-center px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 shadow-lg transform hover:-translate-y-1 transition-all duration-200 font-medium">
                                    <i class="fas fa-trash mr-2"></i>Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="animate-pulse">
                                <div class="mx-auto w-24 h-24 bg-gradient-to-br from-gray-200 to-gray-300 rounded-2xl flex items-center justify-center mb-6">
                                    <i class="fas fa-users-slash text-3xl text-gray-400"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-700 mb-4">No Volunteers Yet</h3>
                                <p class="text-gray-600 mb-8 max-w-md mx-auto">Get started by creating your first volunteer record.</p>
                                <a href="{{ route('volunteers.create') }}" class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-10 py-4 rounded-2xl font-bold shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 inline-flex items-center">
                                    <i class="fas fa-plus-circle mr-3 text-xl"></i>
                                    Create First Volunteer
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-12 text-center">
        {{ $volunteers->links() }}
    </div>
</div>
@endsection

