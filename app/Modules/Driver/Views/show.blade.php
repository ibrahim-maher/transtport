@extends('admin::layouts.admin')

@section('title', 'Driver Details')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold text-primary">Driver Details</h1>
        <p class="text-gray-600 mt-1">View complete driver information</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('driver.edit', $driver['firebase_uid']) }}" 
           class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
            <i class="fas fa-edit mr-2"></i>Edit Driver
        </a>
        <a href="{{ route('driver.index') }}" 
           class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Drivers
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Driver Profile Card -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <div class="text-center">
                @if($driver['photo_url'])
                    <img src="{{ $driver['photo_url'] }}" alt="Profile Photo" 
                         class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-gray-200">
                @else
                    <div class="w-32 h-32 bg-gray-300 rounded-full mx-auto mb-4 flex items-center justify-center border-4 border-gray-200">
                        <i class="fas fa-user text-4xl text-gray-600"></i>
                    </div>
                @endif
                
                <h2 class="text-2xl font-bold text-gray-900 mb-1">{{ $driver['name'] ?: 'No Name' }}</h2>
                <p class="text-gray-600 mb-4">{{ $driver['email'] }}</p>
                
                <div class="flex justify-center gap-2 mb-4">
                    @if($driver['verification_status'] === 'verified')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Verified
                        </span>
                    @elseif($driver['verification_status'] === 'pending')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            <i class="fas fa-clock mr-1"></i>Pending
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <i class="fas fa-times-circle mr-1"></i>Rejected
                        </span>
                    @endif
                    
                    @if($driver['status'] === 'active')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Active
                        </span>
                    @elseif($driver['status'] === 'inactive')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            Inactive
                        </span>
                    @elseif($driver['status'] === 'suspended')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                            Suspended
                        </span>
                    @endif
                </div>
                
                <!-- Rating Display -->
                <div class="mb-4">
                    <div class="text-yellow-400 text-xl mb-1">
                        @php $rating = $driver['rating'] ?? 0; @endphp
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= floor($rating))
                                <i class="fas fa-star"></i>
                            @elseif($i - 0.5 <= $rating)
                                <i class="fas fa-star-half-alt"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                    </div>
                    <p class="text-sm text-gray-600">{{ number_format($rating, 1) }} Rating</p>
                </div>
                
                <div class="text-sm text-gray-600 space-y-1">
                    <p><strong>Driver ID:</strong> {{ substr($driver['firebase_uid'], 0, 12) }}...</p>
                    <p><strong>Joined:</strong> {{ \Carbon\Carbon::parse($driver['created_at'])->format('M d, Y') }}</p>
                    @if(isset($stats['account_age']))
                        <p><strong>Account age:</strong> {{ $stats['account_age'] }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 gap-4 mt-6">
            <div class="bg-white rounded-lg shadow-sm border p-4 text-center">
                <div class="text-2xl font-bold text-primary">{{ number_format($driver['total_rides'] ?? 0) }}</div>
                <div class="text-xs text-gray-600">Total Rides</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border p-4 text-center">
                <div class="text-2xl font-bold text-green-600">${{ number_format($driver['total_earnings'] ?? 0, 0) }}</div>
                <div class="text-xs text-gray-600">Total Earnings</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-sm border p-6 mt-6">
            <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
            <div class="space-y-2">
                @if($driver['status'] === 'active')
                    <form action="{{ route('driver.toggle-status', $driver['firebase_uid']) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="deactivate">
                        <button type="submit" 
                                class="w-full bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition-colors">
                            <i class="fas fa-pause mr-2"></i>Deactivate Driver
                        </button>
                    </form>
                @else
                    <form action="{{ route('driver.toggle-status', $driver['firebase_uid']) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="activate">
                        <button type="submit" 
                                class="w-full bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors">
                            <i class="fas fa-play mr-2"></i>Activate Driver
                        </button>
                    </form>
                @endif
                
                @if($driver['verification_status'] === 'pending')
                    <form action="{{ route('driver.toggle-status', $driver['firebase_uid']) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="verify">
                        <button type="submit" 
                                class="w-full bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors">
                            <i class="fas fa-check mr-2"></i>Verify Driver
                        </button>
                    </form>
                @endif
                
                <form action="{{ route('driver.destroy', $driver['firebase_uid']) }}" 
                      method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this driver?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors">
                        <i class="fas fa-trash mr-2"></i>Delete Driver
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Driver Information -->
    <div class="lg:col-span-2">
        <!-- Personal Information -->
        <div class="bg-white rounded-lg shadow-sm border p-6 mb-6">
            <h3 class="text-lg font-semibold mb-4">
                <i class="fas fa-user mr-2 text-primary"></i>Personal Details
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">{{ $driver['name'] }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">
                        <a href="mailto:{{ $driver['email'] }}" class="text-blue-600 hover:underline">
                            <i class="fas fa-envelope mr-1"></i>{{ $driver['email'] }}
                        </a>
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">
                        @if($driver['phone'])
                            <a href="tel:{{ $driver['phone'] }}" class="text-green-600 hover:underline">
                                <i class="fas fa-phone mr-1"></i>{{ $driver['phone'] }}
                            </a>
                        @else
                            Not provided
                        @endif
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">
                        @if($driver['location'])
                            <i class="fas fa-map-marker-alt mr-1 text-red-500"></i>{{ $driver['location'] }}
                        @else
                            Not specified
                        @endif
                    </p>
                </div>
            </div>
            
            @if($driver['bio'])
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                <p class="text-sm bg-gray-50 px-3 py-2 rounded border">{{ $driver['bio'] }}</p>
            </div>
            @endif
        </div>

        <!-- License Information -->
        <div class="bg-white rounded-lg shadow-sm border p-6 mb-6">
            <h3 class="text-lg font-semibold mb-4">
                <i class="fas fa-id-card mr-2 text-primary"></i>License Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">License Number</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border font-mono">
                        {{ $driver['license_number'] ?? 'Not specified' }}
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">License Expiry Date</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">
                        @if($driver['license_expiry_date'])
                            {{ \Carbon\Carbon::parse($driver['license_expiry_date'])->format('M d, Y') }}
                            @if(strtotime($driver['license_expiry_date']) < time())
                                <span class="ml-2 text-xs bg-red-100 text-red-800 px-2 py-1 rounded">Expired</span>
                            @elseif(strtotime($driver['license_expiry_date']) - time() <= (30 * 24 * 60 * 60))
                                <span class="ml-2 text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Expiring Soon</span>
                            @endif
                        @else
                            Not specified
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Vehicle Information -->
        <div class="bg-white rounded-lg shadow-sm border p-6 mb-6">
            <h3 class="text-lg font-semibold mb-4">
                <i class="fas fa-car mr-2 text-primary"></i>Vehicle Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Vehicle Type</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">
                        <i class="fas fa-{{ $driver['vehicle_info']['type'] === 'truck' ? 'truck' : ($driver['vehicle_info']['type'] === 'motorcycle' ? 'motorcycle' : 'car') }} mr-1"></i>
                        {{ ucfirst($driver['vehicle_info']['type'] ?? 'Not specified') }}
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Make & Model</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">
                        {{ $driver['vehicle_info']['make'] ?? '' }} {{ $driver['vehicle_info']['model'] ?? '' }}
                        @if(!$driver['vehicle_info']['make'] && !$driver['vehicle_info']['model'])
                            Not specified
                        @endif
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Year</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">
                        {{ $driver['vehicle_info']['year'] ?? 'Not specified' }}
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Color</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">
                        {{ ucfirst($driver['vehicle_info']['color'] ?? 'Not specified') }}
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">License Plate</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border font-mono">
                        {{ $driver['vehicle_info']['plate_number'] ?? 'No plate' }}
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Availability</label>
                    <p class="text-sm bg-gray-50 px-3 py-2 rounded border">
                        @if($driver['availability_status'] === 'available')
                            <span class="text-green-600"><i class="fas fa-circle text-xs mr-1"></i>Available</span>
                        @elseif($driver['availability_status'] === 'busy')
                            <span class="text-yellow-600"><i class="fas fa-circle text-xs mr-1"></i>Busy</span>
                        @else
                            <span class="text-gray-600"><i class="fas fa-circle text-xs mr-1"></i>Offline</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        @if(isset($activities) && count($activities) > 0)
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-semibold mb-4">
                <i class="fas fa-history mr-2 text-primary"></i>Recent Activities
            </h3>
            <div class="space-y-3">
                @foreach($activities as $activity)
                <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-primary/10">
                            <i class="fas fa-{{ $activity['type'] === 'status_changed' ? 'toggle-on' : ($activity['type'] === 'profile_updated' ? 'user-edit' : 'info-circle') }} text-primary text-sm"></i>
                        </span>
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
    console.log('Driver details page initialized');
</script>
@endpush