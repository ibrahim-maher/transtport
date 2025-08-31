@extends('admin::layouts.admin')

@section('title', 'Driver Management')

@push('styles')
<style>
    .status-badge {
        animation: pulse 2s infinite;
    }
    
    .verification-badge {
        position: relative;
        overflow: hidden;
    }
    
    .verification-badge::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }
    
    .verification-badge.verified::before {
        animation: shimmer 2s infinite;
    }
    
    @keyframes shimmer {
        0% { left: -100%; }
        100% { left: 100%; }
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slide-in-left {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes slide-in-right {
        from { opacity: 0; transform: translateX(30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes bounce-soft {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    
    .animate-fade-in {
        animation: fade-in 0.6s ease-out;
    }
    
    .animate-slide-in-left {
        animation: slide-in-left 0.6s ease-out;
    }
    
    .animate-slide-in-right {
        animation: slide-in-right 0.6s ease-out;
    }
    
    .animate-bounce-soft {
        animation: bounce-soft 0.6s ease-out;
    }
    
    .hover-glow:hover {
        box-shadow: 0 10px 25px rgba(0, 123, 255, 0.15);
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }
    
    .dropdown-menu {
        transform: scale(0.95);
        opacity: 0;
        transition: all 0.1s ease;
    }
    
    .dropdown-menu.show {
        transform: scale(1);
        opacity: 1;
    }
    
    .loading-spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #3498db;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-right: 8px;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-primary to-accent p-6 rounded-xl shadow-xl text-white animate-fade-in">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between">
            <div class="mb-4 lg:mb-0">
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-car mr-3"></i>Drivers Management
                </h1>
                <p class="text-blue-100">Manage and monitor all registered drivers</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('driver.create') }}" 
                   class="bg-white text-primary px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-all duration-300 hover-glow">
                    <i class="fas fa-plus mr-2"></i>Add New Driver
                </a>
                <button onclick="openExportModal()" 
                        class="bg-secondary text-white px-6 py-3 rounded-lg font-semibold hover:bg-orange-600 transition-all duration-300">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
                <form action="{{ route('driver.sync-firebase') }}" method="POST" class="inline" id="syncFirebaseForm">
                    @csrf
                    <button type="submit" 
                            class="bg-green-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-600 transition-all duration-300"
                            id="syncFirebaseBtn">
                        <i class="fas fa-sync mr-2" id="syncIcon"></i>Sync Firebase
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative animate-slide-in-left" role="alert">
        <strong class="font-bold">Success!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
        <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative animate-slide-in-left" role="alert">
        <strong class="font-bold">Error!</strong>
        <span class="block sm:inline">{{ session('error') }}</span>
        <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    @endif

    @if(session('warning'))
    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg relative animate-slide-in-left" role="alert">
        <strong class="font-bold">Warning!</strong>
        <span class="block sm:inline">{{ session('warning') }}</span>
        <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    @endif

    <!-- Filters and Search -->
    <div class="bg-white p-6 rounded-xl shadow-lg animate-slide-in-left">
        <form method="GET" action="{{ route('driver.index') }}" class="space-y-4 lg:space-y-0 lg:flex lg:items-end lg:space-x-4" id="filterForm">
            <!-- Search -->
            <div class="flex-1">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search Drivers</label>
                <div class="relative">
                    <input type="text" 
                           name="search" 
                           id="search"
                           value="{{ $search ?? '' }}"
                           placeholder="Search by name, email, phone, license..."
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>

            <!-- Status Filter -->
            <div class="lg:w-48">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" id="status" class="w-full py-3 px-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary">
                    <option value="">All Status</option>
                    <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ ($status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="suspended" {{ ($status ?? '') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    <option value="online" {{ ($status ?? '') === 'online' ? 'selected' : '' }}>Online</option>
                    <option value="offline" {{ ($status ?? '') === 'offline' ? 'selected' : '' }}>Offline</option>
                </select>
            </div>

            <!-- Verification Filter -->
            <div class="lg:w-48">
                <label for="verification" class="block text-sm font-medium text-gray-700 mb-2">Verification</label>
                <select name="verification" id="verification" class="w-full py-3 px-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary">
                    <option value="">All Verification</option>
                    <option value="pending" {{ ($verification ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="verified" {{ ($verification ?? '') === 'verified' ? 'selected' : '' }}>Verified</option>
                    <option value="rejected" {{ ($verification ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex space-x-3">
                <button type="submit" class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                <a href="{{ route('driver.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition-colors">
                    <i class="fas fa-times mr-2"></i>Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 animate-slide-in-right">
        <div class="bg-white p-6 rounded-xl shadow-lg hover-glow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Drivers</p>
                    <p class="text-3xl font-bold text-primary">{{ $drivers->total() ?? 0 }}</p>
                </div>
                <div class="bg-primary/10 p-3 rounded-lg">
                    <i class="fas fa-users text-primary text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg hover-glow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Active Drivers</p>
                    <p class="text-3xl font-bold text-success">{{ $drivers->where('status', 'active')->count() ?? 0 }}</p>
                </div>
                <div class="bg-success/10 p-3 rounded-lg">
                    <i class="fas fa-car text-success text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg hover-glow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Verified Drivers</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $drivers->where('verification_status', 'verified')->count() ?? 0 }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-certificate text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg hover-glow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Online Drivers</p>
                    <p class="text-3xl font-bold text-secondary">{{ $drivers->where('availability_status', 'available')->count() ?? 0 }}</p>
                </div>
                <div class="bg-secondary/10 p-3 rounded-lg">
                    <i class="fas fa-signal text-secondary text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Drivers Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden animate-bounce-soft">
        <!-- Bulk Actions -->
        <div class="p-4 bg-gray-50 border-b border-gray-200">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between">
                <div class="flex items-center space-x-4 mb-4 lg:mb-0">
                    <label class="flex items-center">
                        <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-primary focus:ring-primary">
                        <span class="ml-2 text-sm font-medium text-gray-700">Select All</span>
                    </label>
                    <span id="selectedCount" class="text-sm text-gray-600">0 selected</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button onclick="bulkAction('activate')" 
                            class="bg-success text-white px-4 py-2 rounded-lg text-sm hover:bg-green-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" 
                            disabled id="bulkActivate">
                        <i class="fas fa-check mr-1"></i>Activate
                    </button>
                    <button onclick="bulkAction('deactivate')" 
                            class="bg-warning text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" 
                            disabled id="bulkDeactivate">
                        <i class="fas fa-pause mr-1"></i>Deactivate
                    </button>
                    <button onclick="bulkAction('suspend')" 
                            class="bg-danger text-white px-4 py-2 rounded-lg text-sm hover:bg-red-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" 
                            disabled id="bulkSuspend">
                        <i class="fas fa-ban mr-1"></i>Suspend
                    </button>
                    <button onclick="bulkAction('delete')" 
                            class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-900 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" 
                            disabled id="bulkDelete">
                        <i class="fas fa-trash mr-1"></i>Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="selectAllHeader" class="rounded border-gray-300 text-primary focus:ring-primary">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Driver</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Verification</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Performance</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($drivers ?? [] as $driver)
                    <tr class="hover:bg-gray-50 transition-colors duration-200" id="driver-row-{{ $driver->firebase_uid }}">
                        <td class="px-6 py-4">
                            <input type="checkbox" 
                                   class="driver-checkbox rounded border-gray-300 text-primary focus:ring-primary" 
                                   value="{{ $driver->firebase_uid }}">
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12">
                                    <img class="h-12 w-12 rounded-full object-cover border-2 border-gray-200" 
                                         src="{{ $driver->photo_url ?: 'https://ui-avatars.com/api/?name=' . urlencode($driver->name ?? 'Driver') . '&color=003366&background=FFA500' }}" 
                                         alt="{{ $driver->name ?? 'Driver' }}"
                                         onerror="this.src='https://ui-avatars.com/api/?name=Driver&color=003366&background=FFA500'">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-semibold text-gray-900">{{ $driver->name ?? 'N/A' }}</div>
                                    <div class="text-sm text-gray-500">ID: {{ $driver->id ?? 'N/A' }}</div>
                                    <div class="text-xs text-gray-400">{{ $driver->license_number ?? 'N/A' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $driver->email ?? 'N/A' }}</div>
                            <div class="text-sm text-gray-500">{{ $driver->phone ?? 'N/A' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ ($driver->vehicle_make ?? '') }} {{ ($driver->vehicle_model ?? '') }}
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ ($driver->vehicle_year ?? '') }} • {{ ucfirst($driver->vehicle_type ?? '') }}
                            </div>
                            <div class="text-xs text-gray-400">{{ $driver->vehicle_plate_number ?? 'N/A' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col space-y-1">
                                @php
                                    $statusColors = [
                                        'active' => 'bg-success text-white',
                                        'inactive' => 'bg-gray-500 text-white',
                                        'suspended' => 'bg-danger text-white'
                                    ];
                                    $availabilityColors = [
                                        'available' => 'bg-green-100 text-green-800',
                                        'busy' => 'bg-yellow-100 text-yellow-800',
                                        'offline' => 'bg-gray-100 text-gray-800'
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$driver->status ?? ''] ?? 'bg-gray-500 text-white' }}">
                                    {{ ucfirst($driver->status ?? 'Unknown') }}
                                </span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $availabilityColors[$driver->availability_status ?? ''] ?? 'bg-gray-100 text-gray-800' }}">
                                    @if(($driver->availability_status ?? '') === 'available')
                                        <i class="fas fa-circle text-green-400 mr-1 animate-pulse"></i>
                                    @endif
                                    {{ ucfirst(str_replace('_', ' ', $driver->availability_status ?? 'Unknown')) }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $verificationColors = [
                                    'verified' => 'bg-success text-white verified',
                                    'pending' => 'bg-warning text-white',
                                    'rejected' => 'bg-danger text-white'
                                ];
                            @endphp
                            <span class="verification-badge inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $verificationColors[$driver->verification_status ?? ''] ?? 'bg-gray-500 text-white' }}">
                                @if(($driver->verification_status ?? '') === 'verified')
                                    <i class="fas fa-certificate mr-1"></i>
                                @elseif(($driver->verification_status ?? '') === 'pending')
                                    <i class="fas fa-clock mr-1"></i>
                                @else
                                    <i class="fas fa-times mr-1"></i>
                                @endif
                                {{ ucfirst($driver->verification_status ?? 'Unknown') }}
                            </span>
                            @if($driver->verification_date ?? null)
                                <div class="text-xs text-gray-500 mt-1">{{ $driver->verification_date->format('M d, Y') }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="space-y-1">
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-star text-yellow-400 mr-1"></i>
                                    <span class="font-medium">{{ number_format($driver->rating ?? 0, 1) }}</span>
                                </div>
                                <div class="text-xs text-gray-500">{{ $driver->total_rides ?? 0 }} rides</div>
                                <div class="text-xs text-gray-500">${{ number_format($driver->total_earnings ?? 0, 2) }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ ($driver->join_date ?? $driver->created_at ?? now())->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('driver.show', $driver->firebase_uid) }}" 
                                   class="text-primary hover:text-blue-700 transition-colors" 
                                   title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('driver.edit', $driver->firebase_uid) }}" 
                                   class="text-secondary hover:text-orange-600 transition-colors" 
                                   title="Edit Driver">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <!-- Status Toggle Dropdown -->
                                <div class="relative dropdown">
                                    <button onclick="toggleDropdown('{{ $driver->firebase_uid }}')" 
                                            class="text-gray-500 hover:text-gray-700 transition-colors" 
                                            title="Actions">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div id="dropdown-{{ $driver->firebase_uid }}" 
                                         class="dropdown-menu absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-10 hidden">
                                        <div class="py-1">
                                            @if(($driver->status ?? '') !== 'active')
                                                <button onclick="toggleDriverStatus('{{ $driver->firebase_uid }}', 'activate')"
                                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                    <i class="fas fa-play text-success mr-2"></i>Activate
                                                </button>
                                            @endif
                                            
                                            @if(($driver->status ?? '') !== 'inactive')
                                                <button onclick="toggleDriverStatus('{{ $driver->firebase_uid }}', 'deactivate')"
                                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                    <i class="fas fa-pause text-warning mr-2"></i>Deactivate
                                                </button>
                                            @endif
                                            
                                            @if(($driver->status ?? '') !== 'suspended')
                                                <button onclick="toggleDriverStatus('{{ $driver->firebase_uid }}', 'suspend')"
                                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                    <i class="fas fa-ban text-danger mr-2"></i>Suspend
                                                </button>
                                            @endif
                                            
                                            @if(($driver->verification_status ?? '') === 'pending')
                                                <button onclick="toggleDriverStatus('{{ $driver->firebase_uid }}', 'verify')"
                                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                    <i class="fas fa-certificate text-success mr-2"></i>Verify
                                                </button>
                                                <button onclick="toggleDriverStatus('{{ $driver->firebase_uid }}', 'reject')"
                                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                    <i class="fas fa-times text-danger mr-2"></i>Reject
                                                </button>
                                            @endif
                                            
                                            <hr class="my-1">
                                            <button onclick="deleteDriver('{{ $driver->firebase_uid }}')"
                                                    class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                <i class="fas fa-trash mr-2"></i>Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-car-side text-gray-300 text-6xl mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No drivers found</h3>
                                <p class="text-gray-500 mb-4">Get started by adding your first driver</p>
                                <a href="{{ route('driver.create') }}" 
                                   class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-plus mr-2"></i>Add Driver
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(isset($drivers) && $drivers->hasPages())
        <div class="bg-white px-6 py-3 border-t border-gray-200">
            {{ $drivers->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Export Modal -->
<div id="exportModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full animate-bounce-soft">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Export Drivers</h3>
                    <button onclick="closeExportModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form action="{{ route('driver.export') }}" method="POST" id="exportForm">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Format</label>
                            <select name="format" class="w-full py-2 px-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary">
                                <option value="csv">CSV</option>
                                <option value="excel">Excel</option>
                                <option value="pdf">PDF</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Filter</label>
                            <select name="status" class="w-full py-2 px-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Verification Status</label>
                            <select name="verification_status" class="w-full py-2 px-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary">
                                <option value="">All Verification</option>
                                <option value="verified">Verified</option>
                                <option value="pending">Pending</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">From Date</label>
                                <input type="date" name="created_from" class="w-full py-2 px-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">To Date</label>
                                <input type="date" name="created_to" class="w-full py-2 px-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary">
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" 
                                onclick="closeExportModal()" 
                                class="px-4 py-2 text-gray-600 hover:text-gray-800">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors"
                                id="exportBtn">
                            <i class="fas fa-download mr-2"></i>Export
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 max-w-sm w-full mx-4">
        <div class="flex items-center justify-center mb-4">
            <div class="loading-spinner"></div>
            <span class="ml-3 text-gray-700">Processing...</span>
        </div>
        <p class="text-gray-600 text-center" id="loadingMessage">Please wait while we process your request.</p>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-md w-full animate-bounce-soft">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-400 text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900" id="confirmTitle">Confirm Action</h3>
                    </div>
                </div>
                <div class="mb-4">
                    <p class="text-gray-600" id="confirmMessage">Are you sure you want to perform this action?</p>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" 
                            onclick="closeConfirmModal()" 
                            class="px-4 py-2 text-gray-600 hover:text-gray-800 border border-gray-300 rounded-lg">
                        Cancel
                    </button>
                    <button type="button" 
                            onclick="confirmAction()" 
                            class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600 transition-colors"
                            id="confirmBtn">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all functionality
    initializeCheckboxes();
    initializeDropdowns();
    initializeForms();
    initializeRealTimeUpdates();
    
    console.log('Driver Management System initialized successfully');
});

// Global variables for confirmation modal
let pendingAction = null;
let pendingActionData = null;

// ============ CHECKBOX FUNCTIONALITY ============
function initializeCheckboxes() {
    const selectAll = document.getElementById('selectAll');
    const selectAllHeader = document.getElementById('selectAllHeader');
    const driverCheckboxes = document.querySelectorAll('.driver-checkbox');
    
    // Main select all functionality
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            driverCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            if (selectAllHeader) selectAllHeader.checked = this.checked;
            updateSelectedCount();
            toggleBulkActionButtons();
        });
    }
    
    // Header select all functionality
    if (selectAllHeader) {
        selectAllHeader.addEventListener('change', function() {
            driverCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            if (selectAll) selectAll.checked = this.checked;
            updateSelectedCount();
            toggleBulkActionButtons();
        });
    }
    
    // Individual checkbox functionality
    driverCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectAllState();
            updateSelectedCount();
            toggleBulkActionButtons();
        });
    });
}

function updateSelectAllState() {
    const driverCheckboxes = document.querySelectorAll('.driver-checkbox');
    const checkedBoxes = document.querySelectorAll('.driver-checkbox:checked');
    const selectAll = document.getElementById('selectAll');
    const selectAllHeader = document.getElementById('selectAllHeader');
    
    const allChecked = driverCheckboxes.length > 0 && checkedBoxes.length === driverCheckboxes.length;
    const someChecked = checkedBoxes.length > 0;
    
    if (selectAll) {
        selectAll.checked = allChecked;
        selectAll.indeterminate = someChecked && !allChecked;
    }
    
    if (selectAllHeader) {
        selectAllHeader.checked = allChecked;
        selectAllHeader.indeterminate = someChecked && !allChecked;
    }
}

function updateSelectedCount() {
    const checkedBoxes = document.querySelectorAll('.driver-checkbox:checked');
    const countElement = document.getElementById('selectedCount');
    if (countElement) {
        countElement.textContent = `${checkedBoxes.length} selected`;
    }
}

function toggleBulkActionButtons() {
    const checkedBoxes = document.querySelectorAll('.driver-checkbox:checked');
    const bulkButtons = ['bulkActivate', 'bulkDeactivate', 'bulkSuspend', 'bulkDelete'];
    
    bulkButtons.forEach(btnId => {
        const btn = document.getElementById(btnId);
        if (btn) {
            btn.disabled = checkedBoxes.length === 0;
        }
    });
}

// ============ DROPDOWN FUNCTIONALITY ============
function initializeDropdowns() {
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            closeAllDropdowns();
        }
    });
    
    // Escape key to close dropdowns
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAllDropdowns();
        }
    });
}

function toggleDropdown(driverId) {
    const dropdown = document.getElementById(`dropdown-${driverId}`);
    if (!dropdown) return;
    
    // Close other dropdowns first
    closeAllDropdowns();
    
    // Toggle current dropdown
    if (dropdown.classList.contains('hidden')) {
        dropdown.classList.remove('hidden');
        dropdown.classList.add('show');
        // Focus trap for accessibility
        const firstButton = dropdown.querySelector('button');
        if (firstButton) firstButton.focus();
    } else {
        dropdown.classList.add('hidden');
        dropdown.classList.remove('show');
    }
}

function closeAllDropdowns() {
    const dropdowns = document.querySelectorAll('.dropdown-menu');
    dropdowns.forEach(dropdown => {
        dropdown.classList.add('hidden');
        dropdown.classList.remove('show');
    });
}

// ============ FORM FUNCTIONALITY ============
function initializeForms() {
    // Firebase sync form
    const syncForm = document.getElementById('syncFirebaseForm');
    if (syncForm) {
        syncForm.addEventListener('submit', function(e) {
            const btn = document.getElementById('syncFirebaseBtn');
            const icon = document.getElementById('syncIcon');
            
            if (btn && icon) {
                btn.disabled = true;
                icon.classList.add('fa-spin');
                btn.innerHTML = '<i class="fas fa-sync fa-spin mr-2"></i>Syncing...';
            }
        });
    }
    
    // Export form
    const exportForm = document.getElementById('exportForm');
    if (exportForm) {
        exportForm.addEventListener('submit', function(e) {
            const btn = document.getElementById('exportBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<div class="loading-spinner"></div>Exporting...';
                showLoading('Generating export file...');
                
                // Re-enable button after 10 seconds as fallback
                setTimeout(() => {
                    hideLoading();
                    closeExportModal();
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-download mr-2"></i>Export';
                }, 10000);
            }
        });
    }
}

// ============ DRIVER ACTIONS ============
function toggleDriverStatus(firebaseUid, action) {
    const actionMessages = {
        'activate': 'activate this driver',
        'deactivate': 'deactivate this driver',
        'suspend': 'suspend this driver',
        'verify': 'verify this driver',
        'reject': 'reject this driver\'s verification'
    };
    
    const message = actionMessages[action] || 'perform this action';
    
    showConfirmModal(
        'Confirm Action',
        `Are you sure you want to ${message}?`,
        () => executeDriverStatusToggle(firebaseUid, action)
    );
}

function executeDriverStatusToggle(firebaseUid, action) {
    showLoading('Updating driver status...');
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/driver/drivers/${firebaseUid}/toggle-status`;
    
    // Add CSRF token
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    
    // Add action input
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = action;
    
    form.appendChild(csrfToken);
    form.appendChild(actionInput);
    document.body.appendChild(form);
    form.submit();
}

function deleteDriver(firebaseUid) {
    showConfirmModal(
        'Delete Driver',
        'Are you sure you want to delete this driver? This action cannot be undone and will permanently remove all driver data.',
        () => executeDriverDeletion(firebaseUid),
        'Delete',
        'bg-red-500 hover:bg-red-600'
    );
}

function executeDriverDeletion(firebaseUid) {
    showLoading('Deleting driver...');
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/driver/drivers/${firebaseUid}`;
    
    // Add CSRF token
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    
    // Add method override
    const methodInput = document.createElement('input');
    methodInput.type = 'hidden';
    methodInput.name = '_method';
    methodInput.value = 'DELETE';
    
    form.appendChild(csrfToken);
    form.appendChild(methodInput);
    document.body.appendChild(form);
    form.submit();
}

// ============ BULK ACTIONS ============
function bulkAction(action) {
    const checkedBoxes = document.querySelectorAll('.driver-checkbox:checked');
    
    if (checkedBoxes.length === 0) {
        showNotification('Please select at least one driver.', 'warning');
        return;
    }
    
    const actionMessages = {
        'activate': 'activate',
        'deactivate': 'deactivate', 
        'suspend': 'suspend',
        'delete': 'delete'
    };
    
    const actionVerb = actionMessages[action] || action;
    const message = action === 'delete' 
        ? `Are you sure you want to ${actionVerb} ${checkedBoxes.length} selected driver(s)? This action cannot be undone.`
        : `Are you sure you want to ${actionVerb} ${checkedBoxes.length} selected driver(s)?`;
    
    showConfirmModal(
        `Bulk ${actionVerb.charAt(0).toUpperCase() + actionVerb.slice(1)}`,
        message,
        () => executeBulkAction(action, checkedBoxes),
        action === 'delete' ? 'Delete All' : 'Confirm',
        action === 'delete' ? 'bg-red-500 hover:bg-red-600' : 'bg-primary hover:bg-blue-700'
    );
}

function executeBulkAction(action, checkedBoxes) {
    showLoading(`Processing ${action} for ${checkedBoxes.length} drivers...`);
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/driver/drivers/bulk-action';
    
    // Add CSRF token
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    
    // Add action input
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = action;
    
    form.appendChild(csrfToken);
    form.appendChild(actionInput);
    
    // Add selected driver IDs
    checkedBoxes.forEach(checkbox => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'driver_ids[]';
        input.value = checkbox.value;
        form.appendChild(input);
    });
    
    document.body.appendChild(form);
    form.submit();
}

// ============ MODAL FUNCTIONALITY ============
function openExportModal() {
    const modal = document.getElementById('exportModal');
    if (modal) {
        modal.classList.remove('hidden');
        // Focus first input for accessibility
        const firstInput = modal.querySelector('select, input');
        if (firstInput) firstInput.focus();
    }
}

function closeExportModal() {
    const modal = document.getElementById('exportModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

function showConfirmModal(title, message, confirmCallback, confirmText = 'Confirm', confirmClass = 'bg-red-500 hover:bg-red-600') {
    const modal = document.getElementById('confirmModal');
    const titleElement = document.getElementById('confirmTitle');
    const messageElement = document.getElementById('confirmMessage');
    const confirmBtn = document.getElementById('confirmBtn');
    
    if (modal && titleElement && messageElement && confirmBtn) {
        titleElement.textContent = title;
        messageElement.textContent = message;
        confirmBtn.textContent = confirmText;
        confirmBtn.className = `text-white px-6 py-2 rounded-lg transition-colors ${confirmClass}`;
        
        pendingAction = confirmCallback;
        modal.classList.remove('hidden');
        confirmBtn.focus();
    }
}

function closeConfirmModal() {
    const modal = document.getElementById('confirmModal');
    if (modal) {
        modal.classList.add('hidden');
        pendingAction = null;
        pendingActionData = null;
    }
}

function confirmAction() {
    if (pendingAction && typeof pendingAction === 'function') {
        pendingAction();
    }
    closeConfirmModal();
}

function showLoading(message = 'Processing...') {
    const overlay = document.getElementById('loadingOverlay');
    const messageElement = document.getElementById('loadingMessage');
    
    if (overlay) {
        if (messageElement) messageElement.textContent = message;
        overlay.classList.remove('hidden');
    }
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.classList.add('hidden');
    }
}

// ============ NOTIFICATIONS ============
function showNotification(message, type = 'info', duration = 5000) {
    const colors = {
        'success': 'bg-green-100 border-green-400 text-green-700',
        'error': 'bg-red-100 border-red-400 text-red-700',
        'warning': 'bg-yellow-100 border-yellow-400 text-yellow-700',
        'info': 'bg-blue-100 border-blue-400 text-blue-700'
    };
    
    const icons = {
        'success': 'fas fa-check-circle',
        'error': 'fas fa-times-circle',
        'warning': 'fas fa-exclamation-triangle',
        'info': 'fas fa-info-circle'
    };
    
    const notification = document.createElement('div');
    notification.className = `${colors[type]} border px-4 py-3 rounded-lg relative animate-slide-in-left mb-4`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="${icons[type]} mr-2"></i>
            <span>${message}</span>
            <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    // Insert at top of content
    const content = document.querySelector('.space-y-6');
    if (content) {
        content.insertBefore(notification, content.firstChild);
        
        // Auto remove after duration
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, duration);
    }
}

// ============ REAL-TIME UPDATES ============
function initializeRealTimeUpdates() {
    // Auto-refresh functionality (optional)
    let autoRefreshInterval;
    
    function startAutoRefresh(interval = 30000) {
        if (autoRefreshInterval) clearInterval(autoRefreshInterval);
        
        autoRefreshInterval = setInterval(() => {
            // Only refresh if no modals are open and no checkboxes are selected
            const modalsOpen = !document.getElementById('exportModal').classList.contains('hidden') ||
                              !document.getElementById('confirmModal').classList.contains('hidden') ||
                              !document.getElementById('loadingOverlay').classList.contains('hidden');
            
            const hasSelections = document.querySelectorAll('.driver-checkbox:checked').length > 0;
            
            if (!modalsOpen && !hasSelections) {
                refreshDriverStats();
            }
        }, interval);
    }
    
    function stopAutoRefresh() {
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
            autoRefreshInterval = null;
        }
    }
    
    // Uncomment to enable auto-refresh
    // startAutoRefresh();
    
    // Stop auto-refresh when page is hidden
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stopAutoRefresh();
        } else {
            // startAutoRefresh();
        }
    });
}

function refreshDriverStats() {
    // This would make an AJAX call to refresh just the stats
    // Implementation depends on your backend API
    fetch('/driver/api/stats')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateStatsCards(data.stats);
            }
        })
        .catch(error => {
            console.warn('Failed to refresh stats:', error);
        });
}

function updateStatsCards(stats) {
    // Update stat cards with new data
    const statElements = {
        total: document.querySelector('.text-primary'),
        active: document.querySelector('.text-success'),
        verified: document.querySelector('.text-blue-600'),
        online: document.querySelector('.text-secondary')
    };
    
    if (stats.total !== undefined && statElements.total) {
        statElements.total.textContent = stats.total;
    }
    if (stats.active !== undefined && statElements.active) {
        statElements.active.textContent = stats.active;
    }
    if (stats.verified !== undefined && statElements.verified) {
        statElements.verified.textContent = stats.verified;
    }
    if (stats.online !== undefined && statElements.online) {
        statElements.online.textContent = stats.online;
    }
}

// ============ EVENT LISTENERS ============

// Close modals on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAllDropdowns();
        closeExportModal();
        closeConfirmModal();
    }
});

// Close modals when clicking outside
document.getElementById('exportModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeExportModal();
    }
});

document.getElementById('confirmModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeConfirmModal();
    }
});

// Handle form submissions with proper loading states
document.addEventListener('submit', function(e) {
    const form = e.target;
    
    // Don't show loading for GET forms (filters/search)
    if (form.method.toLowerCase() === 'get') return;
    
    // Show loading for other forms
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn && !form.id) { // Skip if form already has custom handling
        submitBtn.disabled = true;
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<div class="loading-spinner"></div>Processing...';
        
        // Restore button after 10 seconds as fallback
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }, 10000);
    }
});

// Performance optimization: Debounce search input
const searchInput = document.getElementById('search');
if (searchInput) {
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            // Auto-submit search after 500ms of no typing
            // Uncomment if you want auto-search
            // document.getElementById('filterForm').submit();
        }, 500);
    });
}

// Accessibility improvements
document.addEventListener('keydown', function(e) {
    // Enter key on dropdown buttons
    if (e.key === 'Enter' && e.target.closest('.dropdown button')) {
        e.target.click();
    }
    
    // Arrow key navigation in dropdowns
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        const dropdown = e.target.closest('.dropdown-menu');
        if (dropdown && !dropdown.classList.contains('hidden')) {
            e.preventDefault();
            const buttons = dropdown.querySelectorAll('button');
            const currentIndex = Array.from(buttons).indexOf(e.target);
            let nextIndex;
            
            if (e.key === 'ArrowDown') {
                nextIndex = currentIndex < buttons.length - 1 ? currentIndex + 1 : 0;
            } else {
                nextIndex = currentIndex > 0 ? currentIndex - 1 : buttons.length - 1;
            }
            
            buttons[nextIndex]?.focus();
        }
    }
});

console.log('✅ Driver Management System fully loaded and operational');
</script>
@endpush