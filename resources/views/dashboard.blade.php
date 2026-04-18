@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="text-center py-20 bg-gradient-to-r from-blue-500/20 to-purple-500/20 rounded-3xl shadow-2xl animate-slide-up">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-5xl md:text-6xl font-bold bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent mb-6">Volunteer Management Hub</h1>
        <p class="text-xl text-gray-700 mb-8 max-w-2xl mx-auto leading-relaxed">Track organizations, opportunities, volunteers, and generate insightful reports with advanced image upload and role management.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/organizations" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-8 py-4 rounded-2xl font-semibold shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 text-lg">
                <i class="fas fa-building mr-2"></i>Manage Organizations
            </a>
            <a href="/volunteers" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-8 py-4 rounded-2xl font-semibold shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 text-lg">
                <i class="fas fa-user-friends mr-2"></i>View Volunteers
            </a>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
    <div class="group bg-white/70 backdrop-blur-md rounded-2xl p-8 shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-white/50 animate-fade-in">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Organizations</p>
                <p class="text-4xl font-bold text-gray-900">{{ \App\Models\Organization::count() }}</p>
            </div>
            <div class="p-4 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl shadow-lg">
                <i class="fas fa-building text-2xl text-white"></i>
            </div>
        </div>
    </div>

    <div class="group bg-white/70 backdrop-blur-md rounded-2xl p-8 shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-white/50 animate-fade-in" style="animation-delay: 0.1s;">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Opportunities</p>
                <p class="text-4xl font-bold text-gray-900">{{ \App\Models\ServiceOpportunity::count() }}</p>
            </div>
            <div class="p-4 bg-gradient-to-r from-green-500 to-green-600 rounded-xl shadow-lg">
                <i class="fas fa-calendar-check text-2xl text-white"></i>
            </div>
        </div>
    </div>

    <div class="group bg-white/70 backdrop-blur-md rounded-2xl p-8 shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-white/50 animate-fade-in" style="animation-delay: 0.2s;">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Volunteers</p>
                <p class="text-4xl font-bold text-gray-900">{{ \App\Models\Volunteer::count() }}</p>
            </div>
            <div class="p-4 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl shadow-lg">
                <i class="fas fa-user-friends text-2xl text-white"></i>
            </div>
        </div>
    </div>

    <div class="group bg-white/70 backdrop-blur-md rounded-2xl p-8 shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 border border-white/50 animate-fade-in" style="animation-delay: 0.3s;">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Hours</p>
                <p class="text-4xl font-bold text-gray-900">{{ \App\Models\Volunteer::sum('hours_contributed') }}</p>
            </div>
            <div class="p-4 bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl shadow-lg">
                <i class="fas fa-clock text-2xl text-white"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Volunteers Table -->
<div class="bg-white/70 backdrop-blur-md rounded-3xl shadow-2xl overflow-hidden animate-slide-up">
    <div class="px-8 py-8 border-b border-gray-200">
        <div class="flex items-center">
            <i class="fas fa-list text-2xl text-gray-700 mr-3"></i>
            <h2 class="text-3xl font-bold text-gray-900">Recent Volunteers</h2>
        </div>
        <p class="text-gray-600 mt-1">Complex query with eager loading - users, opportunities, organizations</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                <tr>
                    <th class="px-8 py-5 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Volunteer</th>
                    <th class="px-8 py-5 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Opportunity</th>
                    <th class="px-8 py-5 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                    <th class="px-8 py-5 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Hours</th>
                    <th class="px-8 py-5 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse(\App\Models\Volunteer::with(['user', 'serviceOpportunity.organization'])->latest()->take(5)->get() as $vol)
                    @if($vol->user && $vol->serviceOpportunity)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-8 py-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-400 to-blue-500 rounded-full flex items-center justify-center shadow-lg">
                                <i class="fas fa-user text-white text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <div class="font-semibold text-gray-900">{{ $vol->user->name }}</div>
                                <div class="text-sm text-gray-500">{{ $vol->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6 font-medium text-gray-900 max-w-md">
                        {{ $vol->serviceOpportunity->title }}
                        <div class="text-sm text-gray-500 mt-1">{{ $vol->serviceOpportunity->organization->name }}</div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $vol->status == 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($vol->status) }}
                        </span>
                    </td>
                    <td class="px-8 py-6 font-bold text-2xl text-green-600">
                        {{ number_format($vol->hours_contributed ?? 0, 1) }}h
                    </td>
                    <td class="px-8 py-6 text-right">
                        <a href="{{ route('volunteers.show', $vol) }}" class="text-blue-600 hover:text-blue-900 font-medium mr-4">
                            <i class="fas fa-eye mr-1"></i>View
                        </a>
                        <a href="{{ route('volunteers.edit', $vol) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                    </td>
                </tr>
                    @endif
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-12 text-center">
                        <div class="text-gray-500">
                            <i class="fas fa-users text-4xl mb-4 opacity-50"></i>
                            <p class="text-lg">No volunteer records yet</p>
                            <a href="{{ route('volunteers.create') }}" class="mt-4 inline-block bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-2 rounded-xl font-semibold hover:shadow-lg transform hover:-translate-y-1 transition-all">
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

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-16 mb-20">
    <a href="/organizations/create" class="group bg-gradient-to-br from-indigo-500 to-purple-600 text-white p-10 rounded-2xl shadow-2xl hover:shadow-3xl transform hover:-translate-y-3 transition-all duration-500 text-center">
        <i class="fas fa-plus-circle text-4xl mb-4 group-hover:scale-110 transition-transform"></i>
        <h3 class="text-2xl font-bold mb-2">New Organization</h3>
        <p class="opacity-90">Add organization hosting volunteer opportunities</p>
    </a>
    <a href="/service-opportunities/create" class="group bg-gradient-to-br from-emerald-500 to-teal-600 text-white p-10 rounded-2xl shadow-2xl hover:shadow-3xl transform hover:-translate-y-3 transition-all duration-500 text-center">
        <i class="fas fa-calendar-plus text-4xl mb-4 group-hover:scale-110 transition-transform"></i>
        <h3 class="text-2xl font-bold mb-2">New Opportunity</h3>
        <p class="opacity-90">Create new service opportunity</p>
    </a>
    <a href="/volunteers/create" class="group bg-gradient-to-br from-orange-500 to-red-600 text-white p-10 rounded-2xl shadow-2xl hover:shadow-3xl transform hover:-translate-y-3 transition-all duration-500 text-center">
        <i class="fas fa-user-plus text-4xl mb-4 group-hover:scale-110 transition-transform"></i>
        <h3 class="text-2xl font-bold mb-2">New Volunteer</h3>
        <p class="opacity-90">Register new volunteer with image upload</p>
    </a>
</div>
@endsection

