@extends('admin::layouts.admin')

@section('title', 'Create New Driver')

@push('styles')
<style>
    .form-section {
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        border-left: 4px solid var(--primary-color);
        transition: all 0.3s ease;
    }
    
    .form-section:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    
    .input-group {
        position: relative;
    }
    
    .input-group input:focus + label,
    .input-group input:not(:placeholder-shown) + label {
        transform: translateY(-25px);
        font-size: 0.75rem;
        color: var(--primary-color);
    }
    
    .input-group label {
        position: absolute;
        top: 12px;
        left: 16px;
        transition: all 0.3s ease;
        pointer-events: none;
        color: #6b7280;
    }
    
    .floating-label {
        background: white;
        padding: 0 4px;
    }
    
    .error-expandable {
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .error-expandable:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .error-details {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out;
    }
    
    .error-details.expanded {
        max-height: 500px;
    }
    
    .vehicle-preview {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 12px;
        padding: 1rem;
        transform: perspective(1000px) rotateX(10deg);
        transition: all 0.3s ease;
    }
    
    .vehicle-preview:hover {
        transform: perspective(1000px) rotateX(0deg) scale(1.02);
    }
</style>
@endpush

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-primary to-accent p-6 rounded-xl shadow-xl text-white animate-fade-in">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    <i class="fas fa-user-plus mr-3"></i>Create New Driver
                </h1>
                <p class="text-blue-100">Add a new driver to your fleet</p>
            </div>
            <a href="{{ route('driver.index') }}" 
               class="bg-white/20 text-white px-6 py-3 rounded-lg font-semibold hover:bg-white/30 transition-all duration-300">
                <i class="fas fa-arrow-left mr-2"></i>Back to Drivers
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 animate-bounce-soft">
            <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-0.5 mr-3"></i>
                <div class="flex-1">
                    <p class="text-green-800 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 animate-shake">
            <div class="flex items-start">
                <i class="fas fa-exclamation-circle text-red-500 mt-0.5 mr-3"></i>
                <div class="flex-1">
                    <p class="text-red-800 font-medium">{{ session('error') }}</p>
                    @if(session('error_details'))
                        <div class="mt-2">
                            <div class="error-expandable text-sm text-red-600 hover:text-red-800" onclick="toggleErrorDetails()">
                                <span>Click to view technical details</span>
                                <i class="fas fa-chevron-down ml-2" id="errorToggleIcon"></i>
                            </div>
                            <div id="errorDetails" class="error-details">
                                <pre class="mt-2 p-3 bg-red-100 rounded text-xs overflow-auto max-h-40">{{ session('error_details') }}</pre>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 animate-shake">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle text-red-500 mt-0.5 mr-3"></i>
                <div class="flex-1">
                    <h4 class="text-red-800 font-medium mb-2">Please fix the following errors:</h4>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-red-700 text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Firebase Status Warning -->
    @php
        $firebaseEnabled = config('firebase.enabled', false);
        $credentialsPath = config('firebase.credentials_path');
        $credentialsExist = $credentialsPath && file_exists($credentialsPath);
    @endphp
    
    @if(!$firebaseEnabled || !$credentialsExist)
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle text-yellow-500 mt-0.5 mr-3"></i>
                <div class="flex-1">
                    <h4 class="text-yellow-800 font-medium mb-2">Firebase Configuration Warning</h4>
                    <p class="text-yellow-700 text-sm mb-2">
                        @if(!$firebaseEnabled)
                            Firebase is disabled. Drivers will be created with local UIDs only.
                        @elseif(!$credentialsExist)
                            Firebase credentials file is missing. Check your configuration.
                        @endif
                    </p>
                    <div class="text-xs text-yellow-600 space-y-1">
                        <div>Firebase Enabled: <span class="font-mono">{{ $firebaseEnabled ? 'true' : 'false' }}</span></div>
                        <div>Credentials Path: <span class="font-mono">{{ $credentialsPath ?: 'not set' }}</span></div>
                        <div>Credentials Exist: <span class="font-mono">{{ $credentialsExist ? 'true' : 'false' }}</span></div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Create Driver Form -->
    <form action="{{ route('driver.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="createDriverForm">
        @csrf
        
        <!-- Personal Information Section -->
        <div class="form-section p-6 rounded-xl shadow-lg animate-slide-in-right">
            <div class="flex items-center mb-6">
                <div class="bg-primary/10 p-3 rounded-lg mr-4">
                    <i class="fas fa-user text-primary text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Personal Information</h2>
                    <p class="text-gray-600">Basic driver details and contact information</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Full Name -->
                <div class="input-group">
                    <input type="text" 
                           name="name" 
                           id="name"
                           value="{{ old('name') }}"
                           placeholder=" "
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 @error('name') border-red-500 @enderror">
                    <label for="name" class="floating-label">Full Name *</label>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="input-group">
                    <input type="email" 
                           name="email" 
                           id="email"
                           value="{{ old('email') }}"
                           placeholder=" "
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 @error('email') border-red-500 @enderror">
                    <label for="email" class="floating-label">Email Address *</label>
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="input-group">
                    <input type="tel" 
                           name="phone" 
                           id="phone"
                           value="{{ old('phone') }}"
                           placeholder=" "
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 @error('phone') border-red-500 @enderror">
                    <label for="phone" class="floating-label">Phone Number</label>
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="input-group">
                    <input type="password" 
                           name="password" 
                           id="password"
                           placeholder=" "
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 @error('password') border-red-500 @enderror">
                    <label for="password" class="floating-label">Password *</label>
                    <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-3 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-eye" id="password-eye"></i>
                    </button>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Confirmation -->
                <div class="input-group lg:col-span-2">
                    <input type="password" 
                           name="password_confirmation" 
                           id="password_confirmation"
                           placeholder=" "
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300">
                    <label for="password_confirmation" class="floating-label">Confirm Password *</label>
                    <button type="button" onclick="togglePassword('password_confirmation')" class="absolute right-3 top-3 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-eye" id="password_confirmation-eye"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- License Information Section -->
        <div class="form-section p-6 rounded-xl shadow-lg">
            <div class="flex items-center mb-6">
                <div class="bg-secondary/10 p-3 rounded-lg mr-4">
                    <i class="fas fa-id-card text-secondary text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">License Information</h2>
                    <p class="text-gray-600">Driver's license details and verification</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- License Number -->
                <div class="input-group">
                    <input type="text" 
                           name="license_number" 
                           id="license_number"
                           value="{{ old('license_number') }}"
                           placeholder=" "
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 @error('license_number') border-red-500 @enderror">
                    <label for="license_number" class="floating-label">License Number *</label>
                    @error('license_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- License Expiry Date -->
                <div>
                    <label for="license_expiry_date" class="block text-sm font-medium text-gray-700 mb-2">License Expiry Date *</label>
                    <input type="date" 
                           name="license_expiry_date" 
                           id="license_expiry_date"
                           value="{{ old('license_expiry_date') }}"
                           required
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 @error('license_expiry_date') border-red-500 @enderror">
                    @error('license_expiry_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Vehicle Information Section -->
        <div class="form-section p-6 rounded-xl shadow-lg">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="bg-success/10 p-3 rounded-lg mr-4">
                        <i class="fas fa-car text-success text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Vehicle Information</h2>
                        <p class="text-gray-600">Details about the driver's vehicle</p>
                    </div>
                </div>
                <!-- Vehicle Preview Card -->
                <div class="vehicle-preview hidden lg:block w-64" id="vehiclePreview">
                    <div class="text-center">
                        <i class="fas fa-car text-4xl mb-2"></i>
                        <div class="font-semibold" id="previewText">Vehicle Preview</div>
                        <div class="text-sm opacity-75" id="previewDetails">Enter vehicle details</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                <!-- Vehicle Type -->
                <div>
                    <label for="vehicle_type" class="block text-sm font-medium text-gray-700 mb-2">Vehicle Type *</label>
                    <select name="vehicle_type" 
                            id="vehicle_type"
                            required
                            onchange="updateVehiclePreview()"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 @error('vehicle_type') border-red-500 @enderror">
                        <option value="">Select Vehicle Type</option>
                        <option value="sedan" {{ old('vehicle_type') === 'sedan' ? 'selected' : '' }}>Sedan</option>
                        <option value="suv" {{ old('vehicle_type') === 'suv' ? 'selected' : '' }}>SUV</option>
                        <option value="hatchback" {{ old('vehicle_type') === 'hatchback' ? 'selected' : '' }}>Hatchback</option>
                        <option value="truck" {{ old('vehicle_type') === 'truck' ? 'selected' : '' }}>Truck</option>
                        <option value="van" {{ old('vehicle_type') === 'van' ? 'selected' : '' }}>Van</option>
                        <option value="motorcycle" {{ old('vehicle_type') === 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                    </select>
                    @error('vehicle_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Vehicle Make -->
                <div class="input-group">
                    <input type="text" 
                           name="vehicle_make" 
                           id="vehicle_make"
                           value="{{ old('vehicle_make') }}"
                           placeholder=" "
                           required
                           onchange="updateVehiclePreview()"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 @error('vehicle_make') border-red-500 @enderror">
                    <label for="vehicle_make" class="floating-label">Vehicle Make *</label>
                    @error('vehicle_make')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Vehicle Model -->
                <div class="input-group">
                    <input type="text" 
                           name="vehicle_model" 
                           id="vehicle_model"
                           value="{{ old('vehicle_model') }}"
                           placeholder=" "
                           required
                           onchange="updateVehiclePreview()"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 @error('vehicle_model') border-red-500 @enderror">
                    <label for="vehicle_model" class="floating-label">Vehicle Model *</label>
                    @error('vehicle_model')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Vehicle Year -->
                <div>
                    <label for="vehicle_year" class="block text-sm font-medium text-gray-700 mb-2">Vehicle Year *</label>
                    <select name="vehicle_year" 
                            id="vehicle_year"
                            required
                            onchange="updateVehiclePreview()"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 @error('vehicle_year') border-red-500 @enderror">
                        <option value="">Select Year</option>
                        @for($year = date('Y') + 1; $year >= 2000; $year--)
                            <option value="{{ $year }}" {{ old('vehicle_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endfor
                    </select>
                    @error('vehicle_year')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Vehicle Color -->
                <div class="input-group">
                    <input type="text" 
                           name="vehicle_color" 
                           id="vehicle_color"
                           value="{{ old('vehicle_color') }}"
                           placeholder=" "
                           required
                           onchange="updateVehiclePreview()"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 @error('vehicle_color') border-red-500 @enderror">
                    <label for="vehicle_color" class="floating-label">Vehicle Color *</label>
                    @error('vehicle_color')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- License Plate -->
                <div class="input-group">
                    <input type="text" 
                           name="vehicle_plate_number" 
                           id="vehicle_plate_number"
                           value="{{ old('vehicle_plate_number') }}"
                           placeholder=" "
                           required
                           style="text-transform: uppercase;"
                           onchange="updateVehiclePreview()"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300 @error('vehicle_plate_number') border-red-500 @enderror">
                    <label for="vehicle_plate_number" class="floating-label">License Plate Number *</label>
                    @error('vehicle_plate_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Additional Information Section -->
        <div class="form-section p-6 rounded-xl shadow-lg">
            <div class="flex items-center mb-6">
                <div class="bg-purple-100 p-3 rounded-lg mr-4">
                    <i class="fas fa-info-circle text-purple-600 text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Additional Information</h2>
                    <p class="text-gray-600">Optional details and preferences</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6">
                <!-- Bio/Notes -->
                <div>
                    <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">Bio/Notes</label>
                    <textarea name="bio" 
                              id="bio"
                              rows="4"
                              placeholder="Enter any additional notes about the driver..."
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300">{{ old('bio') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="bg-white p-6 rounded-xl shadow-lg animate-bounce-soft">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between space-y-4 lg:space-y-0">
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-info-circle mr-2"></i>
                    All fields marked with <span class="text-red-500">*</span> are required
                </div>
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('driver.index') }}" 
                       class="bg-gray-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-600 transition-all duration-300 text-center">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                    <button type="button"
                            onclick="previewDriver()"
                            class="bg-secondary text-white px-8 py-3 rounded-lg font-semibold hover:bg-orange-600 transition-all duration-300">
                        <i class="fas fa-eye mr-2"></i>Preview
                    </button>
                    <button type="submit" 
                            id="submitBtn"
                            class="bg-primary text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-all duration-300 hover-glow">
                        <i class="fas fa-plus mr-2"></i>Create Driver
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Preview Modal -->
<div id="previewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full animate-bounce-soft">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Driver Preview</h3>
                <p class="text-gray-600">Review the driver information before creating</p>
            </div>
            <div class="p-6" id="previewContent">
                <!-- Preview content will be populated by JavaScript -->
            </div>
            <div class="p-6 border-t border-gray-200 flex justify-end space-x-3">
                <button type="button" 
                        onclick="closePreviewModal()" 
                        class="px-4 py-2 text-gray-600 hover:text-gray-800">
                    Close
                </button>
                <button type="button"
                        onclick="submitForm()"
                        class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-check mr-2"></i>Create Driver
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Error details toggle
function toggleErrorDetails() {
    const details = document.getElementById('errorDetails');
    const icon = document.getElementById('errorToggleIcon');
    
    if (details) {
        details.classList.toggle('expanded');
        if (icon) {
            if (details.classList.contains('expanded')) {
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            } else {
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        }
    }
}

// Password toggle functionality
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const eye = document.getElementById(fieldId + '-eye');
    
    if (field.type === 'password') {
        field.type = 'text';
        eye.classList.remove('fa-eye');
        eye.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        eye.classList.remove('fa-eye-slash');
        eye.classList.add('fa-eye');
    }
}

// Vehicle preview update
function updateVehiclePreview() {
    const make = document.getElementById('vehicle_make').value;
    const model = document.getElementById('vehicle_model').value;
    const year = document.getElementById('vehicle_year').value;
    const color = document.getElementById('vehicle_color').value;
    const type = document.getElementById('vehicle_type').value;
    const plate = document.getElementById('vehicle_plate_number').value;
    
    const previewText = document.getElementById('previewText');
    const previewDetails = document.getElementById('previewDetails');
    
    if (make || model) {
        previewText.textContent = `${year || ''} ${make} ${model}`.trim();
        previewDetails.textContent = `${color || 'Unknown color'} ${type || 'vehicle'} • ${plate || 'No plate'}`;
    } else {
        previewText.textContent = 'Vehicle Preview';
        previewDetails.textContent = 'Enter vehicle details';
    }
}

// Preview driver information
function previewDriver() {
    const formData = new FormData(document.getElementById('createDriverForm'));
    let previewHtml = `
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <h4 class="font-semibold text-gray-900 border-b pb-2">Personal Information</h4>
                    <div><span class="font-medium">Name:</span> ${formData.get('name') || 'Not specified'}</div>
                    <div><span class="font-medium">Email:</span> ${formData.get('email') || 'Not specified'}</div>
                    <div><span class="font-medium">Phone:</span> ${formData.get('phone') || 'Not specified'}</div>
                </div>
                <div class="space-y-4">
                    <h4 class="font-semibold text-gray-900 border-b pb-2">License Information</h4>
                    <div><span class="font-medium">License Number:</span> ${formData.get('license_number') || 'Not specified'}</div>
                    <div><span class="font-medium">Expiry Date:</span> ${formData.get('license_expiry_date') || 'Not specified'}</div>
                </div>
            </div>
            
            <div class="space-y-4">
                <h4 class="font-semibold text-gray-900 border-b pb-2">Vehicle Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="font-medium">Type:</span> ${formData.get('vehicle_type') ? formData.get('vehicle_type').charAt(0).toUpperCase() + formData.get('vehicle_type').slice(1) : 'Not specified'}</div>
                    <div><span class="font-medium">Make/Model:</span> ${formData.get('vehicle_make') || 'Not specified'} ${formData.get('vehicle_model') || ''}</div>
                    <div><span class="font-medium">Year:</span> ${formData.get('vehicle_year') || 'Not specified'}</div>
                    <div><span class="font-medium">Color:</span> ${formData.get('vehicle_color') || 'Not specified'}</div>
                    <div><span class="font-medium">Plate Number:</span> ${formData.get('vehicle_plate_number') || 'Not specified'}</div>
                </div>
            </div>
            
            ${formData.get('bio') ? `
            <div class="space-y-4">
                <h4 class="font-semibold text-gray-900 border-b pb-2">Additional Information</h4>
                <div><span class="font-medium">Bio/Notes:</span> ${formData.get('bio')}</div>
            </div>
            ` : ''}
        </div>
    `;
    
    document.getElementById('previewContent').innerHTML = previewHtml;
    document.getElementById('previewModal').classList.remove('hidden');
}

// Close preview modal
function closePreviewModal() {
    document.getElementById('previewModal').classList.add('hidden');
}

// Submit form
function submitForm() {
    document.getElementById('createDriverForm').submit();
}

// Enhanced form validation with better error handling
document.getElementById('createDriverForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    
    // Show loading state immediately
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creating Driver...';
    
    const password = document.getElementById('password').value;
    const passwordConfirmation = document.getElementById('password_confirmation').value;
    
    if (password !== passwordConfirmation) {
        e.preventDefault();
        alert('Passwords do not match. Please check and try again.');
        document.getElementById('password_confirmation').focus();
        resetSubmitButton();
        return false;
    }
    
    if (password.length < 8) {
        e.preventDefault();
        alert('Password must be at least 8 characters long.');
        document.getElementById('password').focus();
        resetSubmitButton();
        return false;
    }
    
    // Additional validation for required fields
    const requiredFields = ['name', 'email', 'license_number', 'license_expiry_date', 'vehicle_type', 'vehicle_make', 'vehicle_model', 'vehicle_year', 'vehicle_color', 'vehicle_plate_number'];
    for (let field of requiredFields) {
        const element = document.getElementById(field);
        if (!element.value.trim()) {
            e.preventDefault();
            alert(`Please fill in the ${field.replace('_', ' ')} field.`);
            element.focus();
            resetSubmitButton();
            return false;
        }
    }
    
    // Email validation
    const email = document.getElementById('email').value;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        e.preventDefault();
        alert('Please enter a valid email address.');
        document.getElementById('email').focus();
        resetSubmitButton();
        return false;
    }
    
    console.log('Form submitted with all validations passed');
});

function resetSubmitButton() {
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<i class="fas fa-plus mr-2"></i>Create Driver';
}

// Auto-uppercase license plate
document.getElementById('vehicle_plate_number').addEventListener('input', function(e) {
    e.target.value = e.target.value.toUpperCase();
    updateVehiclePreview();
});

// License expiry validation
document.getElementById('license_expiry_date').addEventListener('change', function(e) {
    const selectedDate = new Date(e.target.value);
    const today = new Date();
    
    if (selectedDate <= today) {
        alert('License expiry date must be in the future.');
        e.target.value = '';
    }
});

// Initialize vehicle preview on page load
document.addEventListener('DOMContentLoaded', function() {
    updateVehiclePreview();
});

// Real-time validation feedback
document.getElementById('password_confirmation').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmation = this.value;
    
    if (confirmation && password !== confirmation) {
        this.classList.add('border-red-500');
        this.classList.remove('border-gray-300');
    } else {
        this.classList.remove('border-red-500');
        this.classList.add('border-gray-300');
    }
});

document.getElementById('email').addEventListener('blur', function() {
    const email = this.value;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (email && !emailRegex.test(email)) {
        this.classList.add('border-red-500');
        this.classList.remove('border-gray-300');
    } else {
        this.classList.remove('border-red-500');
        this.classList.add('border-gray-300');
    }
});
</script>
@endpush 