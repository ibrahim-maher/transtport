@extends('admin::layouts.admin')

@section('title', 'User Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold text-primary">User Management</h1>
        <p class="text-gray-600 mt-1">Manage system users and Firebase accounts</p>
    </div>
    <div class="flex gap-3">
        <button onclick="syncFirebaseUsers()" 
                class="bg-warning text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition-colors" 
                id="syncBtn">
            <i class="fas fa-sync mr-2"></i>Sync Firebase
        </button>
        <a href="{{ route('user.create') }}" 
           class="bg-success text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors">
            <i class="fas fa-plus mr-2"></i>Add User
        </a>
        <a href="{{ route('admin.dashboard') }}" 
           class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
        </a>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
    </div>
@endif

<!-- Filters and Search -->
<div class="bg-white rounded-lg shadow-sm border p-6 mb-6">
    <form method="GET" action="{{ route('user.index') }}" class="flex flex-wrap gap-4">
        <div class="flex-1 min-w-64">
            <input type="text" name="search" value="{{ $search }}" 
                   placeholder="Search users by name, email, or phone..."
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
        </div>
        <div class="min-w-48">
            <select name="status" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary">
                <option value="">All Status</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                <option value="disabled" {{ $status === 'disabled' ? 'selected' : '' }}>Disabled</option>
                <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                <option value="verified" {{ $status === 'verified' ? 'selected' : '' }}>Email Verified</option>
                <option value="unverified" {{ $status === 'unverified' ? 'selected' : '' }}>Email Unverified</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-search mr-2"></i>Search
            </button>
            <a href="{{ route('user.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition-colors">
                <i class="fas fa-times mr-2"></i>Clear
            </a>
        </div>
    </form>
</div>

<!-- Bulk Actions -->
<div class="bg-white rounded-lg shadow-sm border mb-6" id="bulkActionsBar" style="display: none;">
    <div class="p-4 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-600">
                <span id="selectedCount">0</span> users selected
            </span>
            <div class="flex gap-2">
                <button onclick="bulkAction('disable')" class="bg-warning text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">
                    <i class="fas fa-ban mr-1"></i>Disable
                </button>
                <button onclick="bulkAction('enable')" class="bg-success text-white px-3 py-1 rounded text-sm hover:bg-green-600">
                    <i class="fas fa-check mr-1"></i>Enable
                </button>
                <button onclick="bulkAction('delete')" class="bg-danger text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                    <i class="fas fa-trash mr-1"></i>Delete
                </button>
            </div>
        </div>
        <button onclick="clearSelection()" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<!-- Users Table -->
<div class="bg-white rounded-lg shadow-sm border overflow-hidden">
    <div class="p-6 border-b">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold">
                <i class="fas fa-users mr-2 text-primary"></i>Users List
            </h2>
            <div class="flex gap-2">
                <button onclick="exportUsers('csv')" class="text-primary hover:bg-blue-50 px-3 py-1 rounded">
                    <i class="fas fa-file-csv mr-1"></i>CSV
                </button>
                <button onclick="exportUsers('excel')" class="text-primary hover:bg-blue-50 px-3 py-1 rounded">
                    <i class="fas fa-file-excel mr-1"></i>Excel
                </button>
            </div>
        </div>
    </div>
    
    @if($users->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left">
                        <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" 
                               class="rounded border-gray-300 text-primary focus:ring-primary">
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        User Info
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Role
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Created
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($users as $user)
                <tr data-user-id="{{ $user->firebase_uid }}" class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <input type="checkbox" class="user-checkbox rounded border-gray-300 text-primary focus:ring-primary" 
                               value="{{ $user->firebase_uid }}" onchange="updateBulkActions()">
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            @if($user->photo_url)
                                <img src="{{ $user->photo_url }}" alt="Avatar" 
                                     class="w-10 h-10 rounded-full mr-3">
                            @else
                                <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-content-center mr-3">
                                    <i class="fas fa-user text-gray-600"></i>
                                </div>
                            @endif
                            <div>
                                <div class="font-medium text-gray-900">{{ $user->name ?: 'No Name' }}</div>
                                <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                @if($user->phone)
                                    <div class="text-sm text-gray-500">{{ $user->phone }}</div>
                                @endif
                                <div class="text-xs text-gray-400">
                                    UID: {{ substr($user->firebase_uid, 0, 12) }}...
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col gap-1">
                            @if($user->email_verified)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>Verified
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Unverified
                                </span>
                            @endif
                            
                            @if($user->status === 'active')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Active
                                </span>
                            @elseif($user->status === 'disabled')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Disabled
                                </span>
                            @elseif($user->status === 'suspended')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                    Suspended
                                </span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ ucfirst($user->role ?: 'user') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        <div>{{ $user->created_at->format('M d, Y') }}</div>
                        <div class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('user.show', $user->firebase_uid) }}" 
                               class="text-primary hover:text-blue-700 p-1" title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('user.edit', $user->firebase_uid) }}" 
                               class="text-green-600 hover:text-green-800 p-1" title="Edit User">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($user->status === 'active')
                                <button onclick="toggleUserStatus('{{ $user->firebase_uid }}', 'disable')" 
                                        class="text-yellow-600 hover:text-yellow-800 p-1" title="Disable User">
                                    <i class="fas fa-ban"></i>
                                </button>
                            @else
                                <button onclick="toggleUserStatus('{{ $user->firebase_uid }}', 'enable')" 
                                        class="text-green-600 hover:text-green-800 p-1" title="Enable User">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                            @endif
                            <button onclick="deleteUser('{{ $user->firebase_uid }}', '{{ $user->email }}')" 
                                    class="text-red-600 hover:text-red-800 p-1" title="Delete User">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-3 border-t bg-gray-50">
        <div class="flex justify-between items-center">
            <div class="text-sm text-gray-700">
                Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} 
                of {{ $users->total() }} users
            </div>
            <div>
                {{ $users->withQueryString()->links() }}
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-12">
        <i class="fas fa-users text-4xl text-gray-400 mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No Users Found</h3>
        <p class="text-gray-500 mb-4">
            @if($search || $status)
                No users match your search criteria. Try adjusting your filters.
            @else
                Try syncing with Firebase to load users.
            @endif
        </p>
        @if(!$search && !$status)
            <button onclick="syncFirebaseUsers()" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                <i class="fas fa-sync mr-2"></i>Sync Firebase Users
            </button>
        @endif
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // User management functions
    let selectedUsers = new Set();

    async function syncFirebaseUsers() {
        if (!confirm('This will sync all Firebase users to the local database. Continue?')) {
            return;
        }
        
        const btn = document.getElementById('syncBtn');
        const originalText = btn.innerHTML;
        AdminApp.showLoading(btn);
        
        try {
            const response = await fetch('{{ route("user.sync") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                AdminApp.showNotification('Firebase users synced successfully! Refreshing page...', 'success');
                setTimeout(() => window.location.reload(), 2000);
            } else {
                AdminApp.showNotification('Failed to sync users: ' + result.message, 'danger');
            }
        } catch (error) {
            console.error('Sync error:', error);
            AdminApp.showNotification('Error syncing users', 'danger');
        } finally {
            AdminApp.hideLoading(btn, originalText);
        }
    }

    async function deleteUser(firebaseUid, email) {
        if (!confirm(`Are you sure you want to delete user "${email}"? This action cannot be undone.`)) {
            return;
        }
        
        try {
          const response = await fetch(`{{ url('user') }}/${firebaseUid}`, {
    method: 'DELETE',
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json'
    }
});

            
            const result = await response.json();
            
            if (result.success) {
                AdminApp.showNotification('User deleted successfully', 'success');
                // Remove row from table
                const row = document.querySelector(`tr[data-user-id="${firebaseUid}"]`);
                if (row) row.remove();
            } else {
                AdminApp.showNotification('Failed to delete user: ' + result.message, 'danger');
            }
        } catch (error) {
            console.error('Delete error:', error);
            AdminApp.showNotification('Error deleting user', 'danger');
        }
    }

    async function toggleUserStatus(firebaseUid, action) {
        const actionText = action === 'disable' ? 'disable' : 'enable';
        if (!confirm(`Are you sure you want to ${actionText} this user?`)) {
            return;
        }
        
        try {
const response = await fetch(`{{ url('user/toggle-status') }}/${firebaseUid}`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ action })
            });
            
            const result = await response.json();
            
            if (result.success) {
                AdminApp.showNotification(`User ${actionText}d successfully`, 'success');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                AdminApp.showNotification(`Failed to ${actionText} user: ` + result.message, 'danger');
            }
        } catch (error) {
            console.error('Toggle status error:', error);
            AdminApp.showNotification(`Error ${actionText}ing user`, 'danger');
        }
    }

    function toggleSelectAll() {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.user-checkbox');
        
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAll.checked;
            if (selectAll.checked) {
                selectedUsers.add(checkbox.value);
            } else {
                selectedUsers.delete(checkbox.value);
            }
        });
        
        updateBulkActions();
    }

    function updateBulkActions() {
        const checkboxes = document.querySelectorAll('.user-checkbox:checked');
        const bulkBar = document.getElementById('bulkActionsBar');
        const selectedCount = document.getElementById('selectedCount');
        
        selectedUsers.clear();
        checkboxes.forEach(checkbox => selectedUsers.add(checkbox.value));
        
        if (selectedUsers.size > 0) {
            bulkBar.style.display = 'block';
            selectedCount.textContent = selectedUsers.size;
        } else {
            bulkBar.style.display = 'none';
        }
        
        // Update select all checkbox
        const selectAll = document.getElementById('selectAll');
        const allCheckboxes = document.querySelectorAll('.user-checkbox');
        selectAll.checked = selectedUsers.size === allCheckboxes.length;
    }

    function clearSelection() {
        selectedUsers.clear();
        document.querySelectorAll('.user-checkbox').forEach(checkbox => checkbox.checked = false);
        document.getElementById('selectAll').checked = false;
        document.getElementById('bulkActionsBar').style.display = 'none';
    }

    async function bulkAction(action) {
        if (selectedUsers.size === 0) return;
        
        const actionText = action === 'delete' ? 'delete' : action;
        if (!confirm(`Are you sure you want to ${actionText} ${selectedUsers.size} selected users?`)) {
            return;
        }
        
        try {
            const response = await fetch('{{ route("user.bulk-action") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    action: action,
                    user_ids: Array.from(selectedUsers)
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                AdminApp.showNotification(result.message, 'success');
                setTimeout(() => window.location.reload(), 1500);
            } else {
                AdminApp.showNotification('Bulk action failed: ' + result.message, 'danger');
            }
        } catch (error) {
            console.error('Bulk action error:', error);
            AdminApp.showNotification('Error performing bulk action', 'danger');
        }
    }

    async function exportUsers(format) {
        try {
            const url = new URL('{{ route("user.export") }}');
            url.searchParams.append('format', format);
            
            // Add current filters
            const searchParams = new URLSearchParams(window.location.search);
            if (searchParams.get('search')) url.searchParams.append('search', searchParams.get('search'));
            if (searchParams.get('status')) url.searchParams.append('status', searchParams.get('status'));
            
            window.location.href = url.toString();
            
            AdminApp.showNotification('Export started. Download will begin shortly.', 'info');
            
        } catch (error) {
            console.error('Export error:', error);
            AdminApp.showNotification('Error exporting users', 'danger');
        }
    }
    
    console.log('User management page initialized');
</script>
@endpush