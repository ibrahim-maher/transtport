<?php
// ===========================================
// app/Modules/Driver/Controllers/DriverController.php
// ===========================================

namespace App\Modules\Driver\Controllers;

use Illuminate\Support\Facades\Cache; // Add this line

use App\Http\Controllers\Controller;
use App\Modules\Driver\Services\DriverManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DriverController extends Controller
{
    protected $driverManagementService;

    public function __construct(DriverManagementService $driverManagementService)
    {
        $this->driverManagementService = $driverManagementService;
        Log::debug('DriverController initialized for admin management');
    }

    /**
     * Display a listing of drivers (Admin only)
     */
    public function index(Request $request)
    {
        Log::debug('DriverController: Loading drivers list for admin');

        $perPage = $request->get('per_page', 15);
        $search = $request->get('search');
        $status = $request->get('status');
        $verification = $request->get('verification');

        $result = $this->driverManagementService->getDriverList($perPage, $search, $status, $verification);

        if (!$result['success']) {
            Log::error('DriverController: Failed to load drivers', ['message' => $result['message']]);
            return back()->with('error', $result['message']);
        }

        return view('driver::index', [
            'drivers' => $result['drivers'],
            'search' => $search,
            'status' => $status,
            'verification' => $verification
        ]);
    }


    /**
     * Show driver details (Admin only)
     * 
     */
    public function show(string $firebaseUid)
    {
        Log::debug('DriverController: Loading driver details', ['uid' => $firebaseUid]);

        try {
            $result = $this->driverManagementService->getDriverDetails($firebaseUid);

            if (!$result['success']) {
                return back()->with('error', $result['message']);
            }

            return view('driver::show', [
                'driver' => $result['driver'],
                'activities' => $result['activities'] ?? [],
                'stats' => $result['stats'] ?? []
            ]);
        } catch (\Exception $e) {
            Log::error('DriverController: Failed to load driver details', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to load driver details');
        }
    }

    /**
     * Show the form for creating a new driver (Admin only)
     */
    public function create()
    {
        Log::debug('DriverController: Loading create driver form');

        return view('driver::create');
    }

    public function toggleDriverStatus(Request $request, string $firebaseUid)
    {
        Log::debug('DriverController: Toggle driver status', [
            'uid' => $firebaseUid,
            'action' => $request->get('action')
        ]);

        try {
            $request->validate([
                'action' => 'required|in:activate,deactivate,suspend,verify,reject'
            ]);

            $result = $this->driverManagementService->toggleDriverStatus(
                $firebaseUid,
                $request->get('action')
            );

            if ($result['success']) {
                Log::info('DriverController: Driver status updated', [
                    'uid' => $firebaseUid,
                    'action' => $request->get('action')
                ]);

                return back()->with('success', $result['message']);
            }

            return back()->with('error', $result['message']);
        } catch (\Exception $e) {
            Log::error('DriverController: Failed to toggle driver status', [
                'uid' => $firebaseUid,
                'action' => $request->get('action'),
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to update driver status: ' . $e->getMessage());
        }
    }
    /**
     * Store a newly created driver (Admin only)
     */

    public function store(Request $request)
    {
        Log::info('DriverController: Starting driver creation process', [
            'email' => $request->email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        try {
            // Enhanced validation with detailed error messages
            $validator = \Validator::make($request->all(), [
                'email' => [
                    'required',
                    'email',
                    'unique:drivers,email',
                    'max:255'
                ],
                'name' => 'required|string|max:255',
                'password' => 'required|string|min:8|confirmed',
                'phone' => 'nullable|string|max:20',
                'license_number' => 'required|string|max:50',
                'license_expiry_date' => 'required|date|after:today',
                'vehicle_type' => 'required|in:sedan,suv,hatchback,truck,van,motorcycle',
                'vehicle_make' => 'required|string|max:50',
                'vehicle_model' => 'required|string|max:50',
                'vehicle_year' => [
                    'required',
                    'integer',
                    'min:2000',
                    'max:' . (date('Y') + 1)
                ],
                'vehicle_color' => 'required|string|max:30',
                'vehicle_plate_number' => [
                    'required',
                    'string',
                    'max:20',
                    'unique:drivers,vehicle_plate_number'
                ],
                'bio' => 'nullable|string|max:1000'
            ], [
                // Custom error messages
                'email.unique' => 'This email address is already registered with another driver.',
                'email.required' => 'Email address is required.',
                'email.email' => 'Please enter a valid email address.',
                'password.confirmed' => 'Password confirmation does not match.',
                'password.min' => 'Password must be at least 8 characters long.',
                'license_expiry_date.after' => 'License expiry date must be in the future.',
                'vehicle_plate_number.unique' => 'This license plate number is already registered with another vehicle.',
                'vehicle_year.min' => 'Vehicle year must be 2000 or later.',
                'vehicle_year.max' => 'Vehicle year cannot be more than next year.',
                'vehicle_year.integer' => 'Vehicle year must be a valid number.',
                'name.required' => 'Driver name is required.',
                'license_number.required' => 'License number is required.',
                'vehicle_type.required' => 'Vehicle type is required.',
                'vehicle_type.in' => 'Please select a valid vehicle type.',
                'vehicle_make.required' => 'Vehicle make is required.',
                'vehicle_model.required' => 'Vehicle model is required.',
                'vehicle_color.required' => 'Vehicle color is required.',
            ]);

            if ($validator->fails()) {
                Log::warning('DriverController: Validation failed', [
                    'email' => $request->email,
                    'errors' => $validator->errors()->toArray(),
                    'input_data' => $request->except(['password', 'password_confirmation']) // Don't log passwords
                ]);

                return back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Please fix the validation errors below.');
            }

            // Check for existing records more explicitly
            $existingEmailDriver = \App\Models\Driver::where('email', $request->email)->first();
            if ($existingEmailDriver) {
                Log::warning('DriverController: Email already exists', [
                    'email' => $request->email,
                    'existing_driver_id' => $existingEmailDriver->id
                ]);

                return back()
                    ->withInput()
                    ->withErrors(['email' => 'This email address is already registered with another driver.'])
                    ->with('error', 'A driver with this email already exists.');
            }

            $existingPlateDriver = \App\Models\Driver::where('vehicle_plate_number', strtoupper($request->vehicle_plate_number))->first();
            if ($existingPlateDriver) {
                Log::warning('DriverController: License plate already exists', [
                    'plate' => $request->vehicle_plate_number,
                    'existing_driver_id' => $existingPlateDriver->id
                ]);

                return back()
                    ->withInput()
                    ->withErrors(['vehicle_plate_number' => 'This license plate number is already registered with another vehicle.'])
                    ->with('error', 'A driver with this license plate already exists.');
            }

            // Additional validation checks
            $licenseExpiryDate = \Carbon\Carbon::parse($request->license_expiry_date);
            if ($licenseExpiryDate->isPast()) {
                return back()
                    ->withInput()
                    ->withErrors(['license_expiry_date' => 'License expiry date must be in the future.'])
                    ->with('error', 'License expiry date cannot be in the past.');
            }

            // Check Firebase configuration before proceeding
            $firebaseEnabled = config('firebase.enabled', false);
            $credentialsPath = config('firebase.credentials_path');

            Log::debug('DriverController: Firebase configuration check', [
                'firebase_enabled' => $firebaseEnabled,
                'credentials_path' => $credentialsPath,
                'credentials_exist' => $credentialsPath && file_exists(base_path($credentialsPath))
            ]);

            // Prepare clean data for driver creation
            $cleanDriverData = [
                'name' => trim($request->name),
                'email' => strtolower(trim($request->email)),
                'phone' => $request->phone ? trim($request->phone) : null,
                'password' => $request->password,
                'bio' => $request->bio ? trim($request->bio) : null,
                'license_number' => trim($request->license_number),
                'license_expiry_date' => $request->license_expiry_date,
                'vehicle_type' => $request->vehicle_type,
                'vehicle_make' => trim($request->vehicle_make),
                'vehicle_model' => trim($request->vehicle_model),
                'vehicle_year' => (int) $request->vehicle_year,
                'vehicle_color' => trim($request->vehicle_color),
                'vehicle_plate_number' => strtoupper(trim($request->vehicle_plate_number)),
            ];


            // Attempt to create the driver
            $result = $this->driverManagementService->createDriver($cleanDriverData);

            if ($result['success']) {
                Log::info('DriverController: Driver created successfully', [
                    'firebase_uid' => $result['driver']['firebase_uid'],
                    'local_id' => $result['driver']['id'],
                    'email' => $request->email
                ]);

                return redirect()->route('driver.show', $result['driver']['firebase_uid'])
                    ->with('success', $result['message']);
            } else {
                Log::error('DriverController: Driver creation failed', [
                    'email' => $request->email,
                    'error_message' => $result['message']
                ]);

                return back()
                    ->with('error', 'Failed to create driver: ' . $result['message'])
                    ->with('error_details', 'Check the logs for more technical details.')
                    ->withInput();
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('DriverController: Validation exception', [
                'email' => $request->email,
                'errors' => $e->errors()
            ]);

            return back()->withErrors($e)->withInput();
        } catch (\Exception $e) {
            Log::error('DriverController: Unexpected error during driver creation', [
                'email' => $request->email,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()
                ->with('error', 'An unexpected error occurred while creating the driver.')
                ->with('error_details', $e->getMessage() . ' in ' . basename($e->getFile()) . ' on line ' . $e->getLine())
                ->withInput();
        }
    }
    /**
     * 
     * Debug Firebase connection (Admin only)
     */
 /**
 * Debug Firebase connection (Admin only)
 */
public function debugFirebase()
{
    Log::debug('DriverController: Firebase debug requested');
    
    try {
        // Get Firebase service directly
        $firebaseService = app(\App\Services\Firebase\FirebaseService::class);
        
        // Basic Firebase status checks
        $firebaseStatus = [
            'config_enabled' => config('firebase.enabled', false),
            'credentials_path' => config('firebase.credentials_path'),
            'credentials_exists' => false,
            'service_enabled' => $firebaseService->isEnabled(),
            'errors' => []
        ];

        // Check credentials file
        $credentialsPath = $firebaseStatus['credentials_path'];
        if ($credentialsPath && file_exists($credentialsPath)) {
            $firebaseStatus['credentials_exists'] = true;
        } else {
            $firebaseStatus['errors'][] = 'Credentials file not found: ' . $credentialsPath;
        }

        // Test connection if enabled
        if ($firebaseService->isEnabled()) {
            try {
                $testResult = $firebaseService->testFirebaseSimple();
                if ($testResult['success']) {
                    $firebaseStatus['connection_test'] = 'successful';
                    $firebaseStatus['test_result'] = $testResult;
                } else {
                    $firebaseStatus['connection_test'] = 'failed';
                    $firebaseStatus['errors'][] = 'Connection test failed: ' . $testResult['message'];
                }
            } catch (\Exception $e) {
                $firebaseStatus['connection_test'] = 'error';
                $firebaseStatus['errors'][] = 'Connection test error: ' . $e->getMessage();
            }
        }
        
        // Additional environment checks
        $envChecks = [
            'FIREBASE_ENABLED' => env('FIREBASE_ENABLED'),
            'FIREBASE_CREDENTIALS_PATH' => env('FIREBASE_CREDENTIALS_PATH'),
            'FIREBASE_PROJECT_ID' => env('FIREBASE_PROJECT_ID'),
            'FIREBASE_DATABASE_URL' => env('FIREBASE_DATABASE_URL'),
        ];
        
        // PHP extension checks
        $extensionChecks = [
            'curl' => extension_loaded('curl'),
            'json' => extension_loaded('json'),
            'openssl' => extension_loaded('openssl'),
            'mbstring' => extension_loaded('mbstring'),
        ];
        
        // Combine all diagnostic info
        $diagnostics = [
            'firebase_status' => $firebaseStatus,
            'environment_variables' => $envChecks,
            'php_extensions' => $extensionChecks,
            'laravel_cache_enabled' => config('cache.default') !== 'array',
            'app_debug' => config('app.debug'),
            'timestamp' => now()->toDateTimeString(),
        ];
        
        // Return as JSON for easy reading
        return response()->json($diagnostics, 200, [], JSON_PRETTY_PRINT);
        
    } catch (\Exception $e) {
        Log::error('DriverController: Firebase debug failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'error' => 'Debug failed',
            'message' => $e->getMessage(),
            'file' => basename($e->getFile()),
            'line' => $e->getLine(),
            'timestamp' => now()->toDateTimeString()
        ], 500, [], JSON_PRETTY_PRINT);
    }
}
    /**
     * Export drivers data (Admin only)
     */
    public function export(Request $request)
    {
        Log::debug('DriverController: Exporting drivers data');

        try {
            $format = $request->get('format', 'csv'); // csv, excel, pdf
            $filters = $request->only(['status', 'verification_status', 'created_from', 'created_to']);

            $result = $this->driverManagementService->exportDrivers($format, $filters);

            if ($result['success']) {
                return response()->download($result['file_path'])->deleteFileAfterSend(true);
            }

            return back()->with('error', $result['message']);
        } catch (\Exception $e) {
            Log::error('DriverController: Failed to export drivers', [
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to export drivers');
        }
    }

    /**
     * Bulk actions on drivers (Admin only)
     */
    public function bulkAction(Request $request)
    {
        Log::debug('DriverController: Bulk action on drivers');

        try {
            $request->validate([
                'action' => 'required|in:activate,deactivate,suspend,delete',
                'driver_ids' => 'required|array|min:1',
                'driver_ids.*' => 'string'
            ]);

            $result = $this->driverManagementService->bulkAction(
                $request->get('action'),
                $request->get('driver_ids')
            );

            if ($result['success']) {
                Log::info('DriverController: Bulk action completed', [
                    'action' => $request->get('action'),
                    'count' => count($request->get('driver_ids')),
                    'success_count' => $result['success_count'] ?? 0,
                    'error_count' => $result['error_count'] ?? 0
                ]);
                return back()->with('success', $result['message']);
            }

            return back()->with('error', $result['message']);
        } catch (\Exception $e) {
            Log::error('DriverController: Bulk action failed', [
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Bulk action failed');
        }
    }

    /**
     * API endpoint to get driver details
     */
    public function apiShow(string $firebaseUid)
    {
        Log::debug('DriverController: API get driver details', ['uid' => $firebaseUid]);

        try {
            $result = $this->driverManagementService->getDriverDetails($firebaseUid);

            return response()->json($result, $result['success'] ? 200 : 400);
        } catch (\Exception $e) {
            Log::error('DriverController: API failed to get driver details', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get driver details'
            ], 500);
        }
    }

    /**
     * API endpoint for driver search
     */
    public function apiSearch(Request $request)
    {
        Log::debug('DriverController: API driver search');

        try {
            $query = $request->get('q', '');
            $limit = $request->get('limit', 10);

            $result = $this->driverManagementService->searchDrivers($query, $limit);

            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('DriverController: API search failed', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Search failed'
            ], 500);
        }
    }

    /**
     * Update driver location (API endpoint)
     */
    public function updateLocation(Request $request, string $firebaseUid)
    {
        Log::debug('DriverController: Updating driver location', ['uid' => $firebaseUid]);

        try {
            $request->validate([
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180'
            ]);

            $driver = \App\Models\Driver::where('firebase_uid', $firebaseUid)->first();

            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found'
                ], 404);
            }

            $driver->updateLocation(
                $request->get('latitude'),
                $request->get('longitude')
            );

            // Log activity
            \App\Models\DriverActivity::create([
                'driver_id' => $driver->id,
                'type' => 'location_updated',
                'description' => 'Driver location updated',
                'metadata' => [
                    'latitude' => $request->get('latitude'),
                    'longitude' => $request->get('longitude'),
                    'updated_via' => 'api'
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Location updated successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('DriverController: Failed to update location', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update location'
            ], 500);
        }
    }

    /**
     * Toggle driver availability (API endpoint)
     */
    public function toggleAvailability(Request $request, string $firebaseUid)
    {
        Log::debug('DriverController: Toggle driver availability', ['uid' => $firebaseUid]);

        try {
            $request->validate([
                'status' => 'required|in:available,offline,busy'
            ]);

            $driver = \App\Models\Driver::where('firebase_uid', $firebaseUid)->first();

            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found'
                ], 404);
            }

            $driver->availability_status = $request->get('status');
            $driver->save();

            // Log activity
            \App\Models\DriverActivity::create([
                'driver_id' => $driver->id,
                'type' => 'availability_changed',
                'description' => "Driver availability changed to: {$request->get('status')}",
                'metadata' => [
                    'old_status' => $driver->getOriginal('availability_status'),
                    'new_status' => $request->get('status'),
                    'changed_via' => 'api'
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Availability status updated successfully',
                'status' => $request->get('status')
            ]);
        } catch (\Exception $e) {
            Log::error('DriverController: Failed to toggle availability', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update availability'
            ], 500);
        }
    }

    /**
     * Get driver statistics (API endpoint)
     */
    public function getStats(string $firebaseUid)
    {
        Log::debug('DriverController: Getting driver statistics', ['uid' => $firebaseUid]);

        try {
            $driver = \App\Models\Driver::where('firebase_uid', $firebaseUid)->first();

            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found'
                ], 404);
            }

            $stats = $driver->getStats();

            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            Log::error('DriverController: Failed to get driver stats', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get statistics'
            ], 500);
        }
    }

    public function syncFirebaseDrivers(Request $request)
    {
        Log::debug('DriverController: Firebase sync requested');

        try {
            // Check if Firebase is enabled
            if (!$this->driverManagementService->getFirebaseService()->isEnabled()) {
                return back()->with('warning', 'Firebase sync is not enabled. Please check your Firebase configuration.');
            }

            // Call the sync method from the service
            $result = $this->driverManagementService->syncFirebaseDrivers();

            if ($result['success']) {
                $message = sprintf(
                    'Firebase sync completed successfully. Synced: %d drivers, Errors: %d',
                    $result['synced_count'] ?? 0,
                    $result['error_count'] ?? 0
                );

                Log::info('DriverController: Firebase sync completed', [
                    'synced_count' => $result['synced_count'] ?? 0,
                    'error_count' => $result['error_count'] ?? 0
                ]);

                return back()->with('success', $message);
            } else {
                Log::error('DriverController: Firebase sync failed', [
                    'message' => $result['message']
                ]);

                return back()->with('error', 'Firebase sync failed: ' . $result['message']);
            }
        } catch (\Exception $e) {
            Log::error('DriverController: Firebase sync exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'An error occurred during Firebase sync: ' . $e->getMessage());
        }
    }

    public function edit(string $firebaseUid)
    {
        Log::debug('DriverController: Loading edit driver form', ['uid' => $firebaseUid]);

        try {
            $result = $this->driverManagementService->getDriverDetails($firebaseUid);

            if (!$result['success']) {
                return back()->with('error', $result['message']);
            }

            return view('driver::edit', [
                'driver' => $result['driver']
            ]);
        } catch (\Exception $e) {
            Log::error('DriverController: Failed to load driver for editing', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to load driver for editing');
        }
    }

    /**
     * Update the specified driver (Admin only)
     */
    public function update(Request $request, string $firebaseUid)
    {
        Log::debug('DriverController: Updating driver', ['uid' => $firebaseUid]);

        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:20',
                'license_number' => 'required|string|max:50',
                'license_expiry_date' => 'required|date',
                'vehicle_type' => 'required|in:sedan,suv,hatchback,truck,van,motorcycle,car',
                'vehicle_make' => 'required|string|max:50',
                'vehicle_model' => 'required|string|max:50',
                'vehicle_year' => 'required|integer|min:2000|max:' . (date('Y') + 1),
                'vehicle_color' => 'required|string|max:30',
                'vehicle_plate_number' => 'required|string|max:20',
                'bio' => 'nullable|string|max:1000',
                'location' => 'nullable|string|max:255',
                'status' => 'nullable|in:active,inactive,suspended',
                'availability_status' => 'nullable|in:available,offline,busy',
                'verification_status' => 'nullable|in:pending,verified,rejected'
            ]);

            $result = $this->driverManagementService->updateDriver($firebaseUid, $request->all());

            if ($result['success']) {
                return redirect()->route('driver.show', $firebaseUid)
                    ->with('success', $result['message']);
            }

            return back()->with('error', $result['message'])->withInput();
        } catch (\Exception $e) {
            Log::error('DriverController: Failed to update driver', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to update driver')->withInput();
        }
    }

    /**
     * Remove the specified driver (Admin only)
     */
    public function destroy(string $firebaseUid)
    {
        Log::debug('DriverController: Deleting driver', ['uid' => $firebaseUid]);

        try {
            $result = $this->driverManagementService->deleteDriver($firebaseUid);

            if ($result['success']) {
                return redirect()->route('driver.index')
                    ->with('success', $result['message']);
            }

            return back()->with('error', $result['message']);
        } catch (\Exception $e) {
            Log::error('DriverController: Failed to delete driver', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to delete driver');
        }
    }
}
