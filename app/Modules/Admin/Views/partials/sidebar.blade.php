<?php
// app/Modules/Admin/Views/partials/sidebar.blade.php
?>

<!-- Sidebar -->
<div id="adminSidebar" class="fixed top-0 left-0 w-72 h-screen bg-gradient-to-b from-primary via-slate-800 to-slate-900 text-white transform transition-all duration-300 ease-in-out z-50 shadow-2xl lg:translate-x-0 -translate-x-full">
    <!-- Sidebar Overlay for Mobile -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden opacity-0 invisible transition-all duration-300"></div>
    
    <!-- Brand Section -->
    <div class="flex items-center justify-center p-6 border-b border-white/10">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 bg-gradient-to-r from-secondary to-accent rounded-xl flex items-center justify-center shadow-lg animate-bounce-soft">
                <i class="fas fa-truck text-white text-xl"></i>
            </div>
            <div class="sidebar-brand-text transition-all duration-300">
                <h1 class="text-xl font-bold bg-gradient-to-r from-white to-gray-200 bg-clip-text text-transparent">
                    Getly Admin
                </h1>
                <p class="text-xs text-blue-200">Transport Management</p>
            </div>
        </div>
    </div>
    
    <!-- Navigation -->
    <nav class="flex-1 py-6 px-4 space-y-2 overflow-y-auto">
        <!-- Main Section -->
        <div class="mb-6">
            <h3 class="text-xs font-semibold text-blue-200 uppercase tracking-wider mb-3 px-3 sidebar-section-title">
                <i class="fas fa-home mr-2"></i>Main
            </h3>
            <div class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-primary to-secondary text-white shadow-lg' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Dashboard</span>
                    @if(request()->routeIs('admin.dashboard'))
                        <div class="ml-auto w-2 h-2 bg-secondary rounded-full animate-pulse"></div>
                    @endif
                </a>
                
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group {{ request()->routeIs('admin.analytics') ? 'bg-gradient-to-r from-primary to-secondary text-white shadow-lg' : '' }}">
                    <i class="fas fa-chart-line w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Analytics</span>
                </a>
            </div>
        </div>
        
        <!-- User Management Section -->
        <div class="mb-6">
            <h3 class="text-xs font-semibold text-blue-200 uppercase tracking-wider mb-3 px-3 sidebar-section-title">
                <i class="fas fa-users mr-2"></i>User Management
            </h3>
            <div class="space-y-1">
                <a href="{{ route('user.index') }}" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group {{ request()->routeIs('user.index') ? 'bg-gradient-to-r from-primary to-secondary text-white shadow-lg' : '' }}">
                    <i class="fas fa-users w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">All Users</span>
                </a>
                
                <a href="{{ route('user.create') }}" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group {{ request()->routeIs('user.create') ? 'bg-gradient-to-r from-primary to-secondary text-white shadow-lg' : '' }}">
                    <i class="fas fa-user-plus w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Add New User</span>
                </a>
                
                <a href="{{ route('user.export') }}" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group {{ request()->routeIs('user.export') ? 'bg-gradient-to-r from-primary to-secondary text-white shadow-lg' : '' }}">
                    <i class="fas fa-file-export w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Export Users</span>
                </a>
                
                <button onclick="syncFirebaseUsers()" 
                        class="sidebar-nav-link w-full flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group text-left">
                    <i class="fas fa-sync w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Sync Firebase Users</span>
                </button>
            </div>
        </div>
        
        <!-- Driver Management Section -->
        <div class="mb-6">
            <h3 class="text-xs font-semibold text-blue-200 uppercase tracking-wider mb-3 px-3 sidebar-section-title">
                <i class="fas fa-id-card mr-2"></i>Driver Management
            </h3>
            <div class="space-y-1">
                <a href="{{ route('driver.index') }}" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group {{ request()->routeIs('driver.index') ? 'bg-gradient-to-r from-primary to-secondary text-white shadow-lg' : '' }}">
                    <i class="fas fa-id-card w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">All Drivers</span>
                </a>
                
                <a href="{{ route('driver.create') }}" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group {{ request()->routeIs('driver.create') ? 'bg-gradient-to-r from-primary to-secondary text-white shadow-lg' : '' }}">
                    <i class="fas fa-user-plus w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Add New Driver</span>
                </a>
                
                <a href="{{ route('driver.export') }}" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group {{ request()->routeIs('driver.export') ? 'bg-gradient-to-r from-primary to-secondary text-white shadow-lg' : '' }}">
                    <i class="fas fa-file-export w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Export Drivers</span>
                </a>
                
                <button onclick="syncFirebaseDrivers()" 
                        class="sidebar-nav-link w-full flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group text-left">
                    <i class="fas fa-sync w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Sync Firebase Drivers</span>
                </button>
            </div>
        </div>
        
        <!-- Operations Section -->
        <div class="mb-6">
            <h3 class="text-xs font-semibold text-blue-200 uppercase tracking-wider mb-3 px-3 sidebar-section-title">
                <i class="fas fa-cogs mr-2"></i>Operations
            </h3>
            <div class="space-y-1">
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-ticket-alt w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Coupons</span>
                </a>
                
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-route w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">All Rides</span>
                </a>
                
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-map w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Zone</span>
                </a>
                
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-map-marked-alt w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Map View</span>
                </a>
            </div>
        </div>
        
        <!-- Customer Service Section -->
        <div class="mb-6">
            <h3 class="text-xs font-semibold text-blue-200 uppercase tracking-wider mb-3 px-3 sidebar-section-title">
                <i class="fas fa-headset mr-2"></i>Customer Service
            </h3>
            <div class="space-y-1">
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-exclamation-circle w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Complaints</span>
                </a>
                
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-life-ring w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">SOS</span>
                </a>
                
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-bell w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Notifications</span>
                </a>
            </div>
        </div>
        
        <!-- Logistics Section -->
        <div class="mb-6">
            <h3 class="text-xs font-semibold text-blue-200 uppercase tracking-wider mb-3 px-3 sidebar-section-title">
                <i class="fas fa-boxes mr-2"></i>Logistics
            </h3>
            <div class="space-y-1">
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-cube w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Parcel</span>
                    <i class="fas fa-chevron-right ml-auto text-xs opacity-50"></i>
                </a>
                
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-truck w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Vehicle Rental</span>
                    <i class="fas fa-chevron-right ml-auto text-xs opacity-50"></i>
                </a>
                
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-sliders-h w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Vehicle Setting</span>
                    <i class="fas fa-chevron-right ml-auto text-xs opacity-50"></i>
                </a>
            </div>
        </div>
        
        <!-- Marketing Section -->
        <div class="mb-6">
            <h3 class="text-xs font-semibold text-blue-200 uppercase tracking-wider mb-3 px-3 sidebar-section-title">
                <i class="fas fa-bullhorn mr-2"></i>Marketing
            </h3>
            <div class="space-y-1">
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-flag w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Banners</span>
                </a>
                
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-user-plus w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">On Boarding</span>
                </a>
            </div>
        </div>
        
        <!-- Content Management -->
        <div class="mb-6">
            <h3 class="text-xs font-semibold text-blue-200 uppercase tracking-wider mb-3 px-3 sidebar-section-title">
                <i class="fas fa-file-alt mr-2"></i>Content
            </h3>
            <div class="space-y-1">
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-file w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">CMS Pages</span>
                </a>
            </div>
        </div>
        
        <!-- Financial Section -->
        <div class="mb-6">
            <h3 class="text-xs font-semibold text-blue-200 uppercase tracking-wider mb-3 px-3 sidebar-section-title">
                <i class="fas fa-dollar-sign mr-2"></i>Financial
            </h3>
            <div class="space-y-1">
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-credit-card w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Payments</span>
                    <i class="fas fa-chevron-right ml-auto text-xs opacity-50"></i>
                </a>
                
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-chart-bar w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Reports</span>
                    <i class="fas fa-chevron-right ml-auto text-xs opacity-50"></i>
                </a>
            </div>
        </div>
        
        <!-- System Section -->
        <div class="mb-6">
            <h3 class="text-xs font-semibold text-blue-200 uppercase tracking-wider mb-3 px-3 sidebar-section-title">
                <i class="fas fa-server mr-2"></i>System
            </h3>
            <div class="space-y-1">
                <a href="{{ route('admin.system-info') }}" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group {{ request()->routeIs('admin.system-info') ? 'bg-gradient-to-r from-primary to-secondary text-white shadow-lg' : '' }}">
                    <i class="fas fa-info-circle w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">System Info</span>
                </a>
                
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-sliders-h w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Settings</span>
                </a>
                
                <a href="" 
                   class="sidebar-nav-link flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200 group">
                    <i class="fas fa-tools w-5 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                    <span class="sidebar-nav-text">Additional Tools</span>
                    <i class="fas fa-chevron-right ml-auto text-xs opacity-50"></i>
                </a>
            </div>
        </div>
    </nav>
    
    <!-- Sidebar Footer -->
    <div class="p-4 border-t border-white/10">
        <div class="flex items-center space-x-3 p-3 bg-white/5 rounded-xl hover:bg-white/10 transition-all duration-200 cursor-pointer group">
            <img src="{{ $user['photoUrl'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($user['displayName'] ?? 'Admin') . '&size=40&background=FFA500&color=ffffff' }}" 
                 alt="User" class="w-10 h-10 rounded-full border-2 border-secondary/50 group-hover:border-secondary transition-colors duration-200">
            <div class="flex-1 min-w-0 sidebar-user-info">
                <p class="text-sm font-semibold text-white truncate">{{ $user['displayName'] ?? 'Admin User' }}</p>
                <p class="text-xs text-blue-200 truncate">Administrator</p>
            </div>
            <div class="relative">
                <button class="text-white/50 group-hover:text-white transition-colors duration-200" onclick="toggleUserMenu()">
                    <i class="fas fa-chevron-right transform transition-transform duration-200" id="userMenuIcon"></i>
                </button>
                
                <!-- User Dropdown Menu -->
                <div id="userDropdownMenu" class="absolute bottom-full right-0 mb-2 w-48 bg-white rounded-xl shadow-2xl border border-gray-200 opacity-0 invisible transition-all duration-200 transform scale-95 origin-bottom-right">
                    <div class="p-2">
                        <a href="{{ route('profile') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg transition-all duration-200">
                            <i class="fas fa-user mr-3"></i>
                            Profile
                        </a>
                        <a href="" class="flex items-center px-4 py-3 text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg transition-all duration-200">
                            <i class="fas fa-cog mr-3"></i>
                            Settings
                        </a>
                        <div class="border-t border-gray-200 my-2"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition-all duration-200">
                                <i class="fas fa-sign-out-alt mr-3"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden form for Firebase sync -->
<form id="sync-users-form" action="{{ route('user.sync') }}" method="POST" class="hidden">
    @csrf
</form>

<script>
// Toggle user menu
function toggleUserMenu() {
    const menu = document.getElementById('userDropdownMenu');
    const icon = document.getElementById('userMenuIcon');
    
    if (menu.classList.contains('opacity-0')) {
        menu.classList.remove('opacity-0', 'invisible', 'scale-95');
        menu.classList.add('opacity-100', 'visible', 'scale-100');
        icon.classList.add('rotate-90');
    } else {
        menu.classList.add('opacity-0', 'invisible', 'scale-95');
        menu.classList.remove('opacity-100', 'visible', 'scale-100');
        icon.classList.remove('rotate-90');
    }
}

// Sync Firebase Users function
function syncFirebaseUsers() {
    if (confirm('Are you sure you want to sync Firebase users? This process may take some time.')) {
        document.getElementById('sync-users-form').submit();
    }
}

// Close user menu when clicking outside
document.addEventListener('click', function(e) {
    const menu = document.getElementById('userDropdownMenu');
    const userSection = e.target.closest('.sidebar-footer');
    
    if (!userSection && menu && !menu.classList.contains('opacity-0')) {
        menu.classList.add('opacity-0', 'invisible', 'scale-95');
        menu.classList.remove('opacity-100', 'visible', 'scale-100');
        document.getElementById('userMenuIcon').classList.remove('rotate-90');
    }
});
</script>