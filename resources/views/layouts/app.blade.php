<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Volunteer System') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    <!-- Enhanced Navbar -->
    <nav class="bg-white/80 backdrop-blur-md shadow-lg border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-4">
                    <div class="p-2 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl shadow-lg">
                        <i class="fas fa-users text-white text-xl"></i>
                    </div>
                    <a href="/" class="text-2xl font-bold bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent hover:scale-105 transition-all duration-300">VolunteerHub</a>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-tachometer-alt text-gray-600"></i>
                            <a href="/dashboard" class="font-medium text-gray-700 hover:text-blue-600 px-3 py-2 rounded-lg transition-all duration-200 hover:bg-blue-50">Dashboard</a>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-chart-bar text-gray-600"></i>
                            <a href="/reports" class="font-medium text-gray-700 hover:text-purple-600 px-3 py-2 rounded-lg transition-all duration-200 hover:bg-purple-50">Reports</a>
                        </div>
                        <div class="w-px h-6 bg-gray-200"></div>
                        <form method="POST" action="/logout" class="inline">
                            @csrf
                            <button type="submit" class="flex items-center space-x-2 font-medium text-red-600 hover:text-red-700 px-3 py-2 rounded-lg transition-all duration-200 hover:bg-red-50">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                        <div class="text-xs text-gray-500 ml-2">Hi, {{ Auth::user()->name }}</div>
                    @else
                        <a href="/login" class="font-medium text-blue-600 hover:text-blue-700 px-4 py-2 rounded-lg transition-all duration-200 hover:bg-blue-50 border border-blue-200">Login</a>
                        <a href="/register" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white font-medium px-6 py-2 rounded-xl shadow-lg hover:from-blue-600 hover:to-blue-700 transform hover:scale-105 transition-all duration-200">Get Started</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-900 to-gray-800 text-white py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">VolunteerHub</h3>
                    <p class="text-gray-300">Connecting volunteers with meaningful community service opportunities.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="/dashboard" class="text-gray-300 hover:text-white transition-colors">Dashboard</a></li>
                        <li><a href="/organizations" class="text-gray-300 hover:text-white transition-colors">Organizations</a></li>
                        <li><a href="/volunteers" class="text-gray-300 hover:text-white transition-colors">Volunteers</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Features</h4>
                    <ul class="space-y-2">
                        <li><i class="fas fa-check-circle text-green-400 mr-2"></i>Image Uploads</li>
                        <li><i class="fas fa-check-circle text-green-400 mr-2"></i>PDF Reports</li>
                        <li><i class="fas fa-check-circle text-green-400 mr-2"></i>Role Management</li>
                        <li><i class="fas fa-check-circle text-green-400 mr-2"></i>Email Notifications</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2026 VolunteerHub. IPT Capstone Project. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
