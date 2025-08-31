
@extends('admin::layouts.admin')

@section('title', 'User Details')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold text-primary">User Details</h1>
        <p class="text-gray-600 mt-1">View complete user information</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('user.edit', $user['firebase_uid']) }}" 
           class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
            <i class="fas fa-edit mr-2"></i>Edit User
        </a>
        <a href="{{ route('user.index') }}" 
           class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Users
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- User Profile Card -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="text-center">
                @if($user['photo_url'])
                    <img src="{{ $user['photo_url'] }}" alt="Profile Photo" 
                         class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-gray-200">
                @else
                    <div class="w-32 h-32 bg-gray-300 rounded-full mx-auto mb-4 flex items-center justify-center border-4 border-gray-200">
                        <i class="fas fa-user text-4xl text-gray-600"></i>
                    </div>
                @endif
                
                <h2 class="text-2xl font-bold text-gray-900 mb-1">{{ $user['name'] ?: 'No Name' }}</h2>
                <p class="text-gray-600 mb-4">{{ $user['email'] }}</p>
                
                <div class="flex justify-center gap-2 mb-4">
                    @if($user['email_verified'])
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Verified
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            <i class="fas fa-exclamation-triangle mr-1"></i>Unverified
                        </span>
                    @endif
                    
                    @if($user['status'] === 'active')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Active
                        </span>
                    @elseif($user['status'] === 'disabled')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            Disabled
                        </span>
                    @elseif($user['status'] === 'suspended')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                            Suspended
                        </span>
                    @endif
                </div>
                
                <div class="text-sm text-gray-600 space-y-1">
                    <p><strong>Role:</strong> {{ ucfirst($user['role'] ?: 'user') }}</p>
                    <p><strong>Member since:</strong> {{ \Carbon\Carbon::parse($user['created_at'])->format('M d, Y') }}</p>
                    @if($stats['account_age'])
                        <p><strong>Account age:</strong> {{ $stats['account_age'] }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-sm border p-6 mt-6">
            <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
            <div class="space-y-2">
                @if($user['status'] === 'active')
                    <button onclick="toggleUserStatus('{{ $user['firebase_uid'] }}', 'disable')" 
                            class="w-full bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition-colors">
                        <i class="fas fa-ban mr-2"></i>Disable User
                    </button>
                @else
                    <button onclick="toggleUserStatus('{{ $user['firebase_uid'] }}', 'enable')" 
                            class="w-full bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors">
                        <i class="fas fa-check-circle mr-2"></i>Enable User
                    </button>
                @endif
                
                <button onclick="deleteUser('{{ $user['firebase_uid'] }}', '{{ $user['email'] }}')" 
                        class="w-full bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors">
                    <i class="fas fa-trash mr-2"></i>Delete User
                </button>
            </div>
        </div>
    </div>

    <!-- User Information -->
    <div class="lg:col-span-2">
        <!-- Basic Information -->
        <div class="bg-white rounded-lg shadow-sm border p-6 mb-6">
            <h3 class="text-lg font-semibold mb-4">
                <i class="fas fa-info-circle mr-2 text-primary"></i>Basic Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Firebase UID</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border font-mono">{{ $user['firebase_uid'] }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">{{ $user['phone'] ?: 'Not provided' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">{{ $user['location'] ?: 'Not provided' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">
                        @if($user['website'])
                            <a href="{{ $user['website'] }}" target="_blank" class="text-blue-600 hover:underline">
                                {{ $user['website'] }}
                            </a>
                        @else
                            Not provided
                        @endif
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Birth Date</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">{{ $user['birth_date'] ?: 'Not provided' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Provider</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">{{ ucfirst($user['provider'] ?: 'firebase') }}</p>
                </div>
            </div>
            
            @if($user['bio'])
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                <p class="text-sm bg-gray-50 px-3 py-2 rounded border">{{ $user['bio'] }}</p>
            </div>
            @endif
        </div>

  

        <!-- User Activities -->
        @if(count($activities) > 0)
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-semibold mb-4">
                <i class="fas fa-history mr-2 text-primary"></i>Recent Activities
            </h3>
            <div class="space-y-3">
                @foreach($activities as $activity)
                <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                    <div class="flex-shrink-0">
                        <i class="fas fa-{{ $activity['type'] === 'login' ? 'sign-in-alt' : ($activity['type'] === 'profile_updated' ? 'user-edit' : 'info-circle') }} text-primary"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $activity['description'] }}</p>
                        <p class="text-xs text-gray-500">{{ $activity['created_at'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
   async function toggleUserStatus(firebaseUid, action) {
    const actionText = action === 'disable' ? 'disable' : 'enable';
    if (!confirm(`Are you sure you want to ${actionText} this user?`)) {
        return;
    }
    
    try {
        const response = await fetch(`{{ url('user') }}/${firebaseUid}/toggle-status`, {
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
            window.location.href = '{{ route("user.index") }}';
        } else {
            AdminApp.showNotification('Failed to delete user: ' + result.message, 'danger');
        }
    } catch (error) {
        console.error('Delete error:', error);
        AdminApp.showNotification('Error deleting user', 'danger');
    }
}


    console.log('User details page initialized');
</script>
@endpush