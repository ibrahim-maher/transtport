@extends('admin::layouts.admin')

@section('title', 'Edit Driver')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold text-primary">Edit Driver</h1>
        <p class="text-gray-600 mt-1">Update driver information and vehicle details</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('driver.show', $driver['firebase_uid']) }}" 
           class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors">
            <i class="fas fa-times mr-2"></i>Cancel
        </a>
    </div>
</div>

<form action="{{ route('driver.update', $driver['firebase_uid']) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Profile & Status -->
        <div class="lg:col-span-1">
            <!-- Profile Photo -->
            <div class="bg-white rounded-lg shadow-sm border p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Profile Photo</h3>
                <div class="text-center">
                    @if($driver['photo_url'])
                        <img src="{{ $driver['photo_url'] }}" alt="Profile Photo" 
                             class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-gray-200">
                    @else
                        <div class="w-32 h-32 bg-gray-300 rounded-full mx-auto mb-4 flex items-center justify-center border-4 border-gray-200">
                            <i class="fas fa-user text-4xl text-gray-600"></i>
                        </div>
                    @endif
                    
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Upload New Photo</label>
                        <input type="file" 
                               name="photo" 
                               accept="image/*"
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                    </div>
                </div>
            </div>

            <!-- Status Settings -->
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h3 class="text-lg font-semibold mb-4">Status Settings</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Account Status</label>
                        <select name="status" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="active" {{ old('status', $driver['status']) == 'active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="inactive" {{ old('status', $driver['status']) == 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                            <option value="suspended" {{ old('status', $driver['status']) == 'suspended' ? 'selected' : '' }}>
                                Suspended
                            </option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Verification Status</label>
                        <select name="verification_status" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="pending" {{ old('verification_status', $driver['verification_status']) == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>
                            <option value="verified" {{ old('verification_status', $driver['verification_status']) == 'verified' ? 'selected' : '' }}>
                                Verified
                            </option>
                            <option value="rejected" {{ old('verification_status', $driver['verification_status']) == 'rejected' ? 'selected' : '' }}>
                                Rejected
                            </option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Availability</label>
                        <select name="availability_status" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="available" {{ old('availability_status', $driver['availability_status']) == 'available' ? 'selected' : '' }}>
                                Available
                            </option>
                            <option value="offline" {{ old('availability_status', $driver['availability_status']) == 'offline' ? 'selected' : '' }}>
                                Offline
                            </option>
                            <option value="busy" {{ old('availability_status', $driver['availability_status']) == 'busy' ? 'selected' : '' }}>
                                Busy
                            </option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Information Forms -->
        <div class="lg:col-span-2">
            <!-- Personal Information -->
            <div class="bg-white rounded-lg shadow-sm border p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">
                    <i class="fas fa-user mr-2 text-primary"></i>Personal Information
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               value="{{ old('name', $driver['name']) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('name') border-red-500 @enderror"
                               required>
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               name="email" 
                               value="{{ old('email', $driver['email']) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('email') border-red-500 @enderror"
                               required>
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" 
                               name="phone" 
                               value="{{ old('phone', $driver['phone']) }}"
                               placeholder="+1234567890"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                        <input type="text" 
                               name="location" 
                               value="{{ old('location', $driver['location']) }}"
                               placeholder="City, Country"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                </div>
                
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                    <textarea name="bio" 
                              rows="3"
                              placeholder="Brief description about the driver..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('bio', $driver['bio']) }}</textarea>
                </div>
            </div>

            <!-- License Information -->
            <div class="bg-white rounded-lg shadow-sm border p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">
                    <i class="fas fa-id-card mr-2 text-primary"></i>License Information
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            License Number <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="license_number" 
                               value="{{ old('license_number', $driver['license_number']) }}"
                               placeholder="DL123456789"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('license_number') border-red-500 @enderror"
                               required>
                        @error('license_number')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            License Expiry Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="license_expiry_date" 
                               value="{{ old('license_expiry_date', $driver['license_expiry_date']) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('license_expiry_date') border-red-500 @enderror"
                               required>
                        @error('license_expiry_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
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
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Vehicle Type <span class="text-red-500">*</span>
                        </label>
                        <select name="vehicle_type" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('vehicle_type') border-red-500 @enderror"
                                required>
                            <option value="">Select Type</option>
                            <option value="sedan" {{ old('vehicle_type', $driver['vehicle_info']['type']) == 'sedan' ? 'selected' : '' }}>Sedan</option>
                            <option value="suv" {{ old('vehicle_type', $driver['vehicle_info']['type']) == 'suv' ? 'selected' : '' }}>SUV</option>
                            <option value="hatchback" {{ old('vehicle_type', $driver['vehicle_info']['type']) == 'hatchback' ? 'selected' : '' }}>Hatchback</option>
                            <option value="truck" {{ old('vehicle_type', $driver['vehicle_info']['type']) == 'truck' ? 'selected' : '' }}>Truck</option>
                            <option value="van" {{ old('vehicle_type', $driver['vehicle_info']['type']) == 'van' ? 'selected' : '' }}>Van</option>
                            <option value="motorcycle" {{ old('vehicle_type', $driver['vehicle_info']['type']) == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                            <option value="car" {{ old('vehicle_type', $driver['vehicle_info']['type']) == 'car' ? 'selected' : '' }}>Car</option>
                        </select>
                        @error('vehicle_type')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Vehicle Make <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="vehicle_make" 
                               value="{{ old('vehicle_make', $driver['vehicle_info']['make']) }}"
                               placeholder="Toyota, Ford, etc."
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('vehicle_make') border-red-500 @enderror"
                               required>
                        @error('vehicle_make')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Vehicle Model <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="vehicle_model" 
                               value="{{ old('vehicle_model', $driver['vehicle_info']['model']) }}"
                               placeholder="Camry, F-150, etc."
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('vehicle_model') border-red-500 @enderror"
                               required>
                        @error('vehicle_model')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Vehicle Year <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="vehicle_year" 
                               value="{{ old('vehicle_year', $driver['vehicle_info']['year']) }}"
                               min="2000" 
                               max="{{ date('Y') + 1 }}"
                               placeholder="{{ date('Y') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('vehicle_year') border-red-500 @enderror"
                               required>
                        @error('vehicle_year')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Vehicle Color <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="vehicle_color" 
                               value="{{ old('vehicle_color', $driver['vehicle_info']['color']) }}"
                               placeholder="White, Black, Silver, etc."
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('vehicle_color') border-red-500 @enderror"
                               required>
                        @error('vehicle_color')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            License Plate <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="vehicle_plate_number" 
                               value="{{ old('vehicle_plate_number', $driver['vehicle_info']['plate_number']) }}"
                               placeholder="ABC-1234"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent @error('vehicle_plate_number') border-red-500 @enderror"
                               required>
                        @error('vehicle_plate_number')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end gap-3">
                <a href="{{ route('driver.show', $driver['firebase_uid']) }}" 
                   class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-save mr-2"></i>Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
