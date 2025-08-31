<?php
// app/Modules/Admin/Views/partials/topnav.blade.php
?>

<!-- Top Navigation Bar -->
<header class="bg-white/95 backdrop-blur-md border-b border-gray-200 sticky top-0 z-40 shadow-sm">
    <div class="flex items-center justify-between px-6 py-4">
        <!-- Left Section -->
        <div class="flex items-center space-x-4">
            <button onclick="toggleSidebar()" 
                    class="lg:hidden p-2 text-primary hover:bg-primary/10 rounded-lg transition-all duration-200 hover:scale-105">
                <i class="fas fa-bars text-xl"></i>
            </button>
            
            <button onclick="toggleSidebar()" 
                    class="hidden lg:block p-2 text-primary hover:bg-primary/10 rounded-lg transition-all duration-200 hover:scale-105">
                <i class="fas fa-bars text-lg"></i>
            </button>
            
            <!-- Breadcrumb -->
            <nav class="hidden md:flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary">
                            <i class="fas fa-home mr-2"></i>
                            Dashboard
                        </a>
                    </li>
                    @if(!request()->routeIs('admin.dashboard'))
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-gray-400"></i>
                                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">
                                    @yield('page-title', 'Page')
                                </span>
                            </div>
                        </li>
                    @endif
                </ol>
            </nav>
        </div>
        
        <!-- Search Box -->
        <div class="hidden md:flex flex-1 max-w-md mx-8">
            <div class="relative w-full">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                <input type="text" 
                       id="globalSearch"
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition-all duration-200 bg-white/80 backdrop-blur-sm"
                       placeholder="Search for something...">
                
                <!-- Search Suggestions Dropdown -->
                <div id="searchSuggestions" class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-xl shadow-lg z-50 hidden">
                    <div class="p-2">
                        <div class="text-xs text-gray-500 uppercase tracking-wide mb-2 px-3">Quick Actions</div>
                        <a href="{{ route('user.create') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-user-plus mr-2"></i>
                            Add New User
                        </a>
                        <a href="{{ route('user.index') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-users mr-2"></i>
                            View All Users
                        </a>
                        <a href="{{ route('admin.system-info') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">
                            <i class="fas fa-info-circle mr-2"></i>
                            System Information
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Section -->
        <div class="flex items-center space-x-4">
            <!-- Mobile Search Toggle -->
            <button class="md:hidden p-2 text-primary hover:bg-primary/10 rounded-lg transition-all duration-200 hover:scale-105" onclick="toggleMobileSearch()">
                <i class="fas fa-search text-lg"></i>
            </button>
            
            <!-- Language Selector -->
            <div class="hidden sm:flex items-center space-x-2 text-primary hover:text-secondary cursor-pointer transition-colors duration-200 relative group">
                <i class="fas fa-globe"></i>
                <span class="font-medium">English</span>
                <i class="fas fa-chevron-down text-sm group-hover:rotate-180 transition-transform duration-200"></i>
                
                <!-- Language Dropdown -->
                <div class="absolute top-full right-0 mt-2 w-40 bg-white rounded-xl shadow-lg border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-right scale-95 group-hover:scale-100">
                    <div class="p-2">
                        <a href="#" class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 rounded-lg">
                            <span class="mr-2">🇺🇸</span>
                            English
                        </a>
                        <a href="#" class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 rounded-lg">
                            <span class="mr-2">🇸🇦</span>
                            العربية
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Notifications -->
            <div class="relative">
                <button class="relative p-2 text-primary hover:bg-primary/10 rounded-lg transition-all duration-200 hover:scale-105" onclick="toggleNotifications()">
                    <i class="fas fa-bell text-lg"></i>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center animate-pulse">3</span>
                </button>
                
                <!-- Notifications Dropdown -->
                <div id="notificationsDropdown" class="absolute top-full right-0 mt-2 w-80 bg-white rounded-xl shadow-2xl border border-gray-200 opacity-0 invisible transition-all duration-200 transform origin-top-right scale-95">
                    <div class="p-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">Notifications</h3>
                            <button class="text-sm text-primary hover:text-primary/80">Mark all as read</button>
                        </div>
                    </div>
                    
                    <div class="max-h-96 overflow-y-auto">
                        <!-- Sample notifications -->
                        <div class="p-4 border-b border-gray-100 hover:bg-gray-50 cursor-pointer">
                            <div class="flex items-start space-x-3">
                                <div class="w-2 h-2 bg-red-500 rounded-full mt-2 flex-shrink-0"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-900 font-medium">New user registration</p>
                                    <p class="text-xs text-gray-500 mt-1">John Doe has registered as a new user</p>
                                    <p class="text-xs text-gray-400 mt-1">2 minutes ago</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 border-b border-gray-100 hover:bg-gray-50 cursor-pointer">
                            <div class="flex items-start space-x-3">
                                <div class="w-2 h-2 bg-yellow-500 rounded-full mt-2 flex-shrink-0"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-900 font-medium">System maintenance scheduled</p>
                                    <p class="text-xs text-gray-500 mt-1">Maintenance window: Tonight 2:00 AM - 4:00 AM</p>
                                    <p class="text-xs text-gray-400 mt-1">1 hour ago</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 hover:bg-gray-50 cursor-pointer">
                            <div class="flex items-start space-x-3">
                                <div class="w-2 h-2 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-900 font-medium">Backup completed successfully</p>
                                    <p class="text-xs text-gray-500 mt-1">Daily backup has been completed</p>
                                    <p class="text-xs text-gray-400 mt-1">3 hours ago</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-3 border-t border-gray-200 text-center">
                        <a href="#" class="text-sm text-primary hover:text-primary/80 font-medium">View all notifications</a>
                    </div>
                </div>
            </div>
            
            <!-- User Dropdown -->
            <div class="relative group">
                <button class="flex items-center space-x-2 p-1 hover:bg-primary/10 rounded-xl transition-all duration-200 group-hover:scale-105">
                    <img src="{{ $user['photoUrl'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($user['displayName'] ?? 'Admin') . '&size=40&background=003366&color=ffffff' }}" 
                         alt="User" class="w-10 h-10 rounded-full border-2 border-transparent group-hover:border-secondary transition-all duration-200">
                    <div class="hidden sm:block text-left">
                        <p class="text-sm font-semibold text-gray-700">{{ $user['displayName'] ?? 'Admin User' }}</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                    <i class="fas fa-chevron-down text-primary text-sm group-hover:rotate-180 transition-transform duration-200"></i>
                </button>
                
                <!-- User Dropdown Menu -->
                <div class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-2xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-right scale-95 group-hover:scale-100">
                    <div class="p-4 border-b border-gray-200">
                        <div class="flex items-center space-x-3">
                            <img src="{{ $user['photoUrl'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($user['displayName'] ?? 'Admin') . '&size=50&background=003366&color=ffffff' }}" 
                                 alt="User" class="w-12 h-12 rounded-full">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $user['displayName'] ?? 'Admin User' }}</p>
                                <p class="text-sm text-gray-500">{{ $user['email'] ?? 'admin@example.com' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-2">
                        <a href="{{ route('profile') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg transition-all duration-200">
                            <i class="fas fa-user mr-3"></i>
                            My Profile
                        </a>
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg transition-all duration-200">
                            <i class="fas fa-cog mr-3"></i>
                            Account Settings
                        </a>
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg transition-all duration-200">
                            <i class="fas fa-question-circle mr-3"></i>
                            Help & Support
                        </a>
                        <div class="border-t border-gray-200 my-2"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition-all duration-200">
                                <i class="fas fa-sign-out-alt mr-3"></i>
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Mobile Search Bar (Hidden by default) -->
    <div id="mobileSearchBar" class="md:hidden px-6 pb-4 hidden">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-search text-gray-400"></i>
            </div>
            <input type="text" 
                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition-all duration-200"
                   placeholder="Search for something...">
        </div>
    </div>
</header>

<script>
// Toggle notifications dropdown
function toggleNotifications() {
    const dropdown = document.getElementById('notificationsDropdown');
    
    if (dropdown.classList.contains('opacity-0')) {
        dropdown.classList.remove('opacity-0', 'invisible', 'scale-95');
        dropdown.classList.add('opacity-100', 'visible', 'scale-100');
    } else {
        dropdown.classList.add('opacity-0', 'invisible', 'scale-95');
        dropdown.classList.remove('opacity-100', 'visible', 'scale-100');
    }
}

// Toggle mobile search
function toggleMobileSearch() {
    const searchBar = document.getElementById('mobileSearchBar');
    
    if (searchBar.classList.contains('hidden')) {
        searchBar.classList.remove('hidden');
        searchBar.querySelector('input').focus();
    } else {
        searchBar.classList.add('hidden');
    }
}

// Global search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('globalSearch');
    const searchSuggestions = document.getElementById('searchSuggestions');
    
    if (searchInput) {
        searchInput.addEventListener('focus', function() {
            searchSuggestions.classList.remove('hidden');
        });
        
        searchInput.addEventListener('blur', function() {
            // Delay hiding to allow clicking on suggestions
            setTimeout(() => {
                searchSuggestions.classList.add('hidden');
            }, 200);
        });
        
        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase();
            // Implement search logic here
            if (query.length > 0) {
                console.log('Searching for:', query);
                // You can add dynamic search results here
            }
        });
    }
});

// Close dropdowns when clicking outside
document.addEventListener('click', function(e) {
    const notificationsDropdown = document.getElementById('notificationsDropdown');
    const notificationsButton = e.target.closest('[onclick="toggleNotifications()"]');
    
    if (!notificationsButton && notificationsDropdown && !notificationsDropdown.classList.contains('opacity-0')) {
        notificationsDropdown.classList.add('opacity-0', 'invisible', 'scale-95');
        notificationsDropdown.classList.remove('opacity-100', 'visible', 'scale-100');
    }
});
</script>