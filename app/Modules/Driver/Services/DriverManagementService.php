<?php
namespace App\Modules\Driver\Services;

use App\Models\Driver;
use App\Models\DriverActivity;
use App\Models\DriverSettings;
use App\Models\DriverDocument;
use App\Models\Vehicle;
use App\Services\Firebase\FirebaseService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DriverManagementService
{
    protected $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
        Log::debug('DriverManagementService initialized');
    }

    /**
     * Get paginated driver list with filters
     */
    public function getDriverList(int $perPage = 15, ?string $search = null, ?string $status = null, ?string $verification = null): array
    {
        Log::debug('DriverManagementService: Getting driver list', [
            'per_page' => $perPage,
            'search' => $search,
            'status' => $status,
            'verification' => $verification
        ]);
        
        try {
            $query = Driver::with(['vehicle', 'settings']);
            
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('license_number', 'like', "%{$search}%")
                      ->orWhere('vehicle_plate_number', 'like', "%{$search}%");
                });
            }
            
            if ($status) {
                if ($status === 'online') {
                    $query->where('availability_status', 'available');
                } elseif ($status === 'offline') {
                    $query->whereIn('availability_status', ['offline', 'busy']);
                } else {
                    $query->where('status', $status);
                }
            }

            if ($verification) {
                $query->where('verification_status', $verification);
            }
            
            $drivers = $query->orderBy('created_at', 'desc')->paginate($perPage);
            
            return [
                'success' => true,
                'drivers' => $drivers
            ];
            
        } catch (\Exception $e) {
            Log::error('DriverManagementService: Failed to get driver list', [
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to load drivers: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Create new driver - delegates Firebase operations to FirebaseService
     */
    public function createDriver(array $driverData): array
    {
        Log::info('DriverManagementService: Starting driver creation', [
            'email' => $driverData['email'],
            'firebase_enabled' => $this->firebaseService->isEnabled()
        ]);
        
        try {
            DB::beginTransaction();
            
            $firebaseUid = null;
            $firebaseCreated = false;
            
            // Create Firebase user if enabled
            if ($this->firebaseService->isEnabled() && isset($driverData['password'])) {
                $firebaseResult = $this->firebaseService->createUser([
                    'email' => $driverData['email'],
                    'password' => $driverData['password'],
                    'name' => $driverData['name'],
                    'phone' => $driverData['phone'] ?? null,
                    'email_verified' => false
                ]);
                
                if ($firebaseResult['success']) {
                    $firebaseUid = $firebaseResult['uid'];
                    $firebaseCreated = true;
                    
                    // Set driver role via FirebaseService
                    $this->firebaseService->setCustomClaims($firebaseUid, [
                        'role' => 'driver',
                        'permissions' => ['read', 'write', 'drive'],
                        'account_type' => 'driver',
                        'verified' => false
                    ]);
                } else {
                    DB::rollBack();
                    return [
                        'success' => false,
                        'message' => 'Failed to create Firebase user: ' . $firebaseResult['message']
                    ];
                }
            } else {
                $firebaseUid = 'driver_' . uniqid() . '_' . time();
            }
            
            // Create local driver record
            $driver = Driver::create([
                'firebase_uid' => $firebaseUid,
                'name' => $driverData['name'],
                'email' => $driverData['email'],
                'phone' => $driverData['phone'] ?? null,
                'bio' => $driverData['bio'] ?? null,
                'license_number' => $driverData['license_number'] ?? null,
                'license_expiry_date' => $driverData['license_expiry_date'] ?? null,
                'vehicle_type' => $driverData['vehicle_type'] ?? null,
                'vehicle_make' => $driverData['vehicle_make'] ?? null,
                'vehicle_model' => $driverData['vehicle_model'] ?? null,
                'vehicle_year' => $driverData['vehicle_year'] ?? null,
                'vehicle_color' => $driverData['vehicle_color'] ?? null,
                'vehicle_plate_number' => $driverData['vehicle_plate_number'] ?? null,
                'verification_status' => 'pending',
                'status' => 'inactive',
                'availability_status' => 'offline',
                'join_date' => now(),
            ]);
            
            // Create driver settings
            DriverSettings::create([
                'driver_id' => $driver->id,
                'notifications_email' => true,
                'notifications_push' => true,
                'notifications_sms' => false,
                'auto_accept_rides' => false,
                'max_ride_distance' => 50,
                'language' => 'en',
                'currency' => 'USD',
                'distance_unit' => 'km',
                'navigation_app' => 'google_maps',
            ]);
            
            // Create vehicle record if provided
            if (isset($driverData['vehicle_make'])) {
                Vehicle::create([
                    'driver_id' => $driver->id,
                    'make' => $driverData['vehicle_make'],
                    'model' => $driverData['vehicle_model'],
                    'year' => $driverData['vehicle_year'],
                    'color' => $driverData['vehicle_color'],
                    'license_plate' => $driverData['vehicle_plate_number'],
                    'vehicle_type' => $driverData['vehicle_type'],
                    'status' => 'pending_verification',
                ]);
            }
            
            // Sync to Firestore via FirebaseService
            if ($firebaseCreated && $this->firebaseService->isEnabled()) {
                $this->syncDriverToFirestore($driver, $driverData, 'created');
            }
            
            // Log activity locally
            $this->logDriverActivity($driver->id, [
                'type' => 'account_created',
                'description' => 'Driver account created by admin',
                'metadata' => [
                    'created_by' => auth()->user()->email ?? 'admin',
                    'firebase_enabled' => $this->firebaseService->isEnabled(),
                    'firebase_created' => $firebaseCreated,
                    'creation_method' => 'admin_panel',
                    'firestore_synced' => $firebaseCreated && $this->firebaseService->isEnabled()
                ]
            ]);
            
            DB::commit();
            
            Log::info('DriverManagementService: Driver creation completed', [
                'firebase_uid' => $firebaseUid,
                'driver_id' => $driver->id,
                'firebase_created' => $firebaseCreated
            ]);
            
            return [
                'success' => true,
                'message' => 'Driver created successfully' . 
                    ($firebaseCreated ? ' with Firebase integration' : ' with local account only'),
                'driver' => [
                    'firebase_uid' => $firebaseUid,
                    'id' => $driver->id,
                    'firebase_created' => $firebaseCreated,
                    'firestore_synced' => $firebaseCreated && $this->firebaseService->isEnabled()
                ]
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('DriverManagementService: Driver creation failed', [
                'email' => $driverData['email'],
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to create driver: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update driver - delegates Firebase operations to FirebaseService
     */
    public function updateDriver(string $firebaseUid, array $driverData): array
    {
        Log::debug('DriverManagementService: Updating driver', ['uid' => $firebaseUid]);
        
        try {
            DB::beginTransaction();
            
            $driver = Driver::where('firebase_uid', $firebaseUid)->first();
            
            if (!$driver) {
                return [
                    'success' => false,
                    'message' => 'Driver not found'
                ];
            }
            
            // Update Firebase user via FirebaseService
            if ($this->firebaseService->isEnabled()) {
                $this->firebaseService->updateUser($firebaseUid, [
                    'name' => $driverData['name'] ?? $driver->name,
                    'email' => $driverData['email'] ?? $driver->email,
                    'phone' => $driverData['phone'] ?? $driver->phone,
                ]);
            }
            
            // Update local driver
            $driver->update(array_filter([
                'name' => $driverData['name'] ?? null,
                'email' => $driverData['email'] ?? null,
                'phone' => $driverData['phone'] ?? null,
                'bio' => $driverData['bio'] ?? null,
                'location' => $driverData['location'] ?? null,
                'license_number' => $driverData['license_number'] ?? null,
                'license_expiry_date' => $driverData['license_expiry_date'] ?? null,
                'vehicle_type' => $driverData['vehicle_type'] ?? null,
                'vehicle_make' => $driverData['vehicle_make'] ?? null,
                'vehicle_model' => $driverData['vehicle_model'] ?? null,
                'vehicle_year' => $driverData['vehicle_year'] ?? null,
                'vehicle_color' => $driverData['vehicle_color'] ?? null,
                'vehicle_plate_number' => $driverData['vehicle_plate_number'] ?? null,
                'status' => $driverData['status'] ?? null,
                'availability_status' => $driverData['availability_status'] ?? null,
                'verification_status' => $driverData['verification_status'] ?? null,
            ], function ($value) {
                return $value !== null;
            }));
            
            // Update vehicle if exists and data provided
            if ($driver->vehicle && (isset($driverData['vehicle_make']) || isset($driverData['vehicle_model']))) {
                $driver->vehicle->update(array_filter([
                    'make' => $driverData['vehicle_make'] ?? null,
                    'model' => $driverData['vehicle_model'] ?? null,
                    'year' => $driverData['vehicle_year'] ?? null,
                    'color' => $driverData['vehicle_color'] ?? null,
                    'license_plate' => $driverData['vehicle_plate_number'] ?? null,
                    'vehicle_type' => $driverData['vehicle_type'] ?? null,
                ], function ($value) {
                    return $value !== null;
                }));
            }
            
            // Sync to Firestore via FirebaseService
            if ($this->firebaseService->isEnabled()) {
                $this->syncDriverToFirestore($driver, $driverData, 'updated');
            }
            
            // Log activity
            $this->logDriverActivity($driver->id, [
                'type' => 'profile_updated',
                'description' => 'Driver profile updated by admin',
                'metadata' => [
                    'updated_fields' => array_keys(array_filter($driverData)),
                    'updated_by' => auth()->user()->email ?? 'admin',
                    'firestore_synced' => $this->firebaseService->isEnabled()
                ]
            ]);
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => 'Driver updated successfully' . 
                    ($this->firebaseService->isEnabled() ? ' with Firestore sync' : '')
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('DriverManagementService: Failed to update driver', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to update driver: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Toggle driver status - delegates Firebase operations to FirebaseService
     */
    public function toggleDriverStatus(string $firebaseUid, string $action): array
    {
        try {
            $driver = Driver::where('firebase_uid', $firebaseUid)->first();
            
            if (!$driver) {
                return [
                    'success' => false,
                    'message' => 'Driver not found'
                ];
            }
            
            $statusMapping = [
                'activate' => 'active',
                'deactivate' => 'inactive',
                'suspend' => 'suspended',
                'verify' => 'verified',
                'reject' => 'rejected'
            ];
            
            if (!array_key_exists($action, $statusMapping)) {
                return [
                    'success' => false,
                    'message' => 'Invalid action'
                ];
            }
            
            $newStatus = $statusMapping[$action];
            $oldStatus = $driver->status;
            
            // Update local driver status
            if (in_array($action, ['verify', 'reject'])) {
                $driver->verification_status = $newStatus;
                $driver->verification_date = now();
                
                if ($action === 'verify') {
                    $driver->status = 'active';
                    $driver->approved_at = now();
                } elseif ($action === 'reject') {
                    $driver->status = 'inactive';
                    $driver->rejected_at = now();
                }
            } else {
                $driver->status = $newStatus;
                
                if ($action === 'suspend') {
                    $driver->availability_status = 'offline';
                    $driver->suspended_at = now();
                }
            }
            
            $driver->save();
            
            // Update Firebase user status via FirebaseService
            if ($this->firebaseService->isEnabled()) {
                $disabled = in_array($newStatus, ['inactive', 'suspended', 'rejected']);
                $this->firebaseService->updateUser($firebaseUid, [
                    'disabled' => $disabled
                ]);
                
                // Sync to Firestore
                $this->syncDriverToFirestore($driver, [], 'status_changed');
            }
            
            // Log activity
            $this->logDriverActivity($driver->id, [
                'type' => 'status_changed',
                'description' => "Driver status changed to: {$newStatus}",
                'metadata' => [
                    'action' => $action,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'changed_by' => auth()->user()->email ?? 'admin',
                    'firestore_synced' => $this->firebaseService->isEnabled()
                ]
            ]);
            
            return [
                'success' => true,
                'message' => "Driver {$action}d successfully" . 
                    ($this->firebaseService->isEnabled() ? ' with Firestore sync' : '')
            ];
            
        } catch (\Exception $e) {
            Log::error('DriverManagementService: Failed to toggle driver status', [
                'uid' => $firebaseUid,
                'action' => $action,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to update driver status: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete driver - delegates Firebase cleanup to FirebaseService
     */
    public function deleteDriver(string $firebaseUid): array
    {
        try {
            DB::beginTransaction();
            
            $driver = Driver::where('firebase_uid', $firebaseUid)->first();
            
            if (!$driver) {
                return [
                    'success' => false,
                    'message' => 'Driver not found'
                ];
            }
            
            // Delete from Firebase via FirebaseService
            if ($this->firebaseService->isEnabled()) {
                // Log deletion activity before deleting
                $this->firebaseService->logActivity('driver', $firebaseUid, [
                    'type' => 'account_deleted',
                    'description' => 'Driver account deleted by admin',
                    'metadata' => [
                        'deleted_by' => auth()->user()->email ?? 'admin',
                        'local_driver_id' => $driver->id,
                        'driver_name' => $driver->name,
                        'driver_email' => $driver->email
                    ]
                ]);
                
                // Delete from Firestore collections
                $collections = ['drivers', 'vehicles', 'driver_settings'];
                foreach ($collections as $collection) {
                    $docId = $collection === 'vehicles' ? $firebaseUid . '_vehicle' 
                           : ($collection === 'driver_settings' ? $firebaseUid . '_settings' 
                           : $firebaseUid);
                    
                    $this->firebaseService->deleteFromCollection($collection, $docId);
                }
                
                // Delete Firebase Auth user
                $this->firebaseService->deleteUser($firebaseUid);
            }
            
            // Soft delete local driver
            $driver->delete();
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => 'Driver deleted successfully' . 
                    ($this->firebaseService->isEnabled() ? ' with Firebase cleanup' : '')
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('DriverManagementService: Failed to delete driver', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to delete driver: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get driver details with Firebase data via FirebaseService
     */
    public function getDriverDetails(string $firebaseUid): array
    {
        try {
            $driver = Driver::where('firebase_uid', $firebaseUid)
                ->with(['activities', 'settings', 'documents', 'vehicle', 'earnings'])
                ->first();
            
            if (!$driver) {
                return [
                    'success' => false,
                    'message' => 'Driver not found'
                ];
            }
            
            // Get Firebase data via FirebaseService
            $firebaseData = null;
            $firestoreData = null;
            if ($this->firebaseService->isEnabled()) {
                $firebaseResult = $this->firebaseService->getUser($firebaseUid);
                if ($firebaseResult['success']) {
                    $firebaseData = $firebaseResult['user'];
                }
                
                $firestoreResult = $this->firebaseService->getFromCollection('drivers', $firebaseUid);
                if ($firestoreResult['success']) {
                    $firestoreData = $firestoreResult['data'];
                }
            }
            
            // Build comprehensive driver data
            $driverData = [
                'id' => $driver->id,
                'firebase_uid' => $driver->firebase_uid,
                'name' => $driver->name,
                'email' => $driver->email,
                'phone' => $driver->phone,
                'bio' => $driver->bio,
                'location' => $driver->location,
                'photo_url' => $driver->photo_url,
                'license_number' => $driver->license_number,
                'license_expiry_date' => $driver->license_expiry_date,
                'vehicle_info' => [
                    'type' => $driver->vehicle_type,
                    'make' => $driver->vehicle_make,
                    'model' => $driver->vehicle_model,
                    'year' => $driver->vehicle_year,
                    'color' => $driver->vehicle_color,
                    'plate_number' => $driver->vehicle_plate_number,
                ],
                'verification_status' => $driver->verification_status,
                'verification_date' => $driver->verification_date,
                'status' => $driver->status,
                'availability_status' => $driver->availability_status,
                'rating' => $driver->rating,
                'total_rides' => $driver->total_rides,
                'total_earnings' => $driver->total_earnings,
                'current_location' => [
                    'latitude' => $driver->current_latitude,
                    'longitude' => $driver->current_longitude,
                    'last_update' => $driver->last_location_update,
                ],
                'join_date' => $driver->join_date,
                'created_at' => $driver->created_at,
                'updated_at' => $driver->updated_at,
                'firebase_data' => $firebaseData,
                'firestore_data' => $firestoreData,
            ];
            
            // Get activities and stats
            $activities = $driver->activities()
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get()
                ->map(function ($activity) {
                    return [
                        'type' => $activity->type,
                        'description' => $activity->description,
                        'created_at' => $activity->created_at->diffForHumans(),
                        'metadata' => $activity->metadata
                    ];
                });
                
            $stats = [
                'total_rides' => $driver->total_rides ?? 0,
                'total_earnings' => $driver->total_earnings ?? 0,
                'rating' => $driver->rating ?? 0,
                'completion_rate' => $this->calculateCompletionRate($driver),
                'documents_verified' => count($driver->documents_verified ?? []),
                'documents_pending' => $driver->documents()->where('verification_status', 'pending')->count(),
                'last_activity' => $driver->activities()->latest()->first()?->created_at?->diffForHumans(),
                'account_age' => $driver->created_at->diffForHumans(),
                'firestore_synced' => $firestoreData !== null,
            ];
            
            return [
                'success' => true,
                'driver' => $driverData,
                'activities' => $activities,
                'stats' => $stats
            ];
            
        } catch (\Exception $e) {
            Log::error('DriverManagementService: Failed to get driver details', [
                'uid' => $firebaseUid,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to get driver details: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Search drivers
     */
    public function searchDrivers(string $query, int $limit = 10): array
    {
        try {
            $drivers = Driver::with(['vehicle', 'settings'])
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('email', 'like', "%{$query}%")
                      ->orWhere('phone', 'like', "%{$query}%")
                      ->orWhere('license_number', 'like', "%{$query}%")
                      ->orWhere('vehicle_plate_number', 'like', "%{$query}%");
                })
                ->limit($limit)
                ->get();
            
            return [
                'success' => true,
                'drivers' => $drivers,
                'count' => $drivers->count()
            ];
            
        } catch (\Exception $e) {
            Log::error('DriverManagementService: Failed to search drivers', [
                'query' => $query,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to search drivers: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get drivers in area using geospatial query
     */
    public function getDriversInArea(float $latitude, float $longitude, int $radius = 10): array
    {
        try {
            $drivers = Driver::selectRaw("
                    *,
                    (6371 * acos(cos(radians(?)) * cos(radians(current_latitude)) * 
                    cos(radians(current_longitude) - radians(?)) + 
                    sin(radians(?)) * sin(radians(current_latitude)))) AS distance
                ", [$latitude, $longitude, $latitude])
                ->whereNotNull('current_latitude')
                ->whereNotNull('current_longitude')
                ->havingRaw('distance <= ?', [$radius])
                ->where('availability_status', 'available')
                ->where('status', 'active')
                ->orderBy('distance')
                ->with(['vehicle', 'settings'])
                ->get();
            
            return [
                'success' => true,
                'drivers' => $drivers,
                'count' => $drivers->count(),
                'search_radius' => $radius
            ];
            
        } catch (\Exception $e) {
            Log::error('DriverManagementService: Failed to get drivers in area', [
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to get drivers in area: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Export drivers to CSV (simplified)
     */
    public function exportDrivers(string $format, array $filters = []): array
    {
        try {
            $query = Driver::with(['vehicle', 'settings']);
            
            // Apply filters
            if (isset($filters['status'])) {
                $query->where('status', $filters['status']);
            }
            if (isset($filters['verification_status'])) {
                $query->where('verification_status', $filters['verification_status']);
            }
            if (isset($filters['created_from'])) {
                $query->where('created_at', '>=', $filters['created_from']);
            }
            if (isset($filters['created_to'])) {
                $query->where('created_at', '<=', $filters['created_to']);
            }
            
            $drivers = $query->get();
            $timestamp = now()->format('Y-m-d_H-i-s');
            $filename = "drivers_export_{$timestamp}";
            
            return $this->exportToCsv($drivers, $filename);
            
        } catch (\Exception $e) {
            Log::error('DriverManagementService: Failed to export drivers', [
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to export drivers: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Bulk actions on drivers
     */
    public function bulkAction(string $action, array $driverIds): array
    {
        try {
            DB::beginTransaction();
            
            $successCount = 0;
            $errorCount = 0;
            $errors = [];
            
            foreach ($driverIds as $firebaseUid) {
                try {
                    switch ($action) {
                        case 'activate':
                            $result = $this->toggleDriverStatus($firebaseUid, 'activate');
                            break;
                        case 'deactivate':
                            $result = $this->toggleDriverStatus($firebaseUid, 'deactivate');
                            break;
                        case 'suspend':
                            $result = $this->toggleDriverStatus($firebaseUid, 'suspend');
                            break;
                        case 'delete':
                            $result = $this->deleteDriver($firebaseUid);
                            break;
                        default:
                            throw new \Exception('Invalid bulk action');
                    }
                    
                    if ($result['success']) {
                        $successCount++;
                    } else {
                        $errorCount++;
                        $errors[] = "Driver {$firebaseUid}: " . $result['message'];
                    }
                    
                } catch (\Exception $e) {
                    $errorCount++;
                    $errors[] = "Driver {$firebaseUid}: " . $e->getMessage();
                }
            }
            
            DB::commit();
            
            return [
                'success' => $errorCount === 0,
                'message' => "Bulk action completed. Success: {$successCount}, Errors: {$errorCount}",
                'success_count' => $successCount,
                'error_count' => $errorCount,
                'errors' => $errors
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'message' => 'Bulk action failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Verify driver document
     */
    public function verifyDocument(int $documentId, bool $approved, ?string $reason = null): array
    {
        try {
            $document = DriverDocument::find($documentId);
            
            if (!$document) {
                return [
                    'success' => false,
                    'message' => 'Document not found'
                ];
            }
            
            $document->verification_status = $approved ? 'verified' : 'rejected';
            $document->verification_date = now();
            $document->verified_by = auth()->user()->email ?? 'admin';
            
            if ($reason) {
                $document->rejection_reason = $reason;
            }
            
            $document->save();
            
            // Update driver's overall verification status
            $driver = $document->driver;
            $this->updateDriverVerificationStatus($driver);
            
            // Log activity locally and via FirebaseService
            $this->logDriverActivity($driver->id, [
                'type' => 'document_verified',
                'description' => $approved ? 'Document verified' : 'Document rejected',
                'metadata' => [
                    'document_id' => $documentId,
                    'document_type' => $document->document_type,
                    'verified_by' => auth()->user()->email ?? 'admin',
                    'reason' => $reason
                ]
            ]);
            
            // Log to Firestore via FirebaseService
            if ($this->firebaseService->isEnabled()) {
                $this->firebaseService->logActivity('driver', $driver->firebase_uid, [
                    'type' => 'document_verified',
                    'description' => $approved ? 'Document verified' : 'Document rejected',
                    'metadata' => [
                        'document_id' => $documentId,
                        'document_type' => $document->document_type,
                        'verified_by' => auth()->user()->email ?? 'admin',
                        'reason' => $reason
                    ]
                ]);
            }
            
            return [
                'success' => true,
                'message' => $approved ? 'Document verified successfully' : 'Document rejected'
            ];
            
        } catch (\Exception $e) {
            Log::error('DriverManagementService: Failed to verify document', [
                'document_id' => $documentId,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to verify document: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Sync Firebase drivers from Firestore - delegates to FirebaseService
     */
    public function syncFirebaseDrivers(): array
    {
        if (!$this->firebaseService->isEnabled()) {
            return [
                'success' => false,
                'message' => 'Firebase sync disabled'
            ];
        }
        
        try {
            $syncedCount = 0;
            $errorCount = 0;
            $pageToken = null;
            
            do {
                $result = $this->firebaseService->listUsers(1000, $pageToken);
                
                if (!$result['success']) {
                    break;
                }
                
                foreach ($result['users'] as $firebaseUser) {
                    try {
                        // Check if user has driver role
                        $customClaims = $firebaseUser['custom_claims'] ?? [];
                        if (($customClaims['role'] ?? '') !== 'driver') {
                            continue;
                        }
                        
                        $firebaseUid = $firebaseUser['uid'];
                        
                        // Get driver data from Firestore via FirebaseService
                        $firestoreResult = $this->firebaseService->getFromCollection('drivers', $firebaseUid);
                        $firestoreData = $firestoreResult['success'] ? $firestoreResult['data'] : [];
                        
                        // Check if driver exists locally
                        $driver = Driver::where('firebase_uid', $firebaseUid)->first();
                        
                        if (!$driver) {
                            // Create new driver with Firestore data
                            $this->createDriverFromFirebase($firebaseUser, $firestoreData);
                            $syncedCount++;
                        } else {
                            // Update existing driver with Firestore data
                            $this->updateDriverFromFirebase($driver, $firestoreData);
                            $syncedCount++;
                        }
                        
                    } catch (\Exception $e) {
                        $errorCount++;
                        Log::error('Failed to sync Firebase driver', [
                            'uid' => $firebaseUser['uid'],
                            'error' => $e->getMessage()
                        ]);
                    }
                }
                
                $pageToken = $result['page_token'];
                
            } while ($result['has_next_page']);
            
            return [
                'success' => true,
                'message' => "Firebase sync completed. Synced: {$syncedCount}, Errors: {$errorCount}",
                'synced_count' => $syncedCount,
                'error_count' => $errorCount
            ];
            
        } catch (\Exception $e) {
            Log::error('DriverManagementService: Firebase sync failed', [
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Firebase sync failed: ' . $e->getMessage()
            ];
        }
    }

    // ==================== PRIVATE HELPER METHODS ====================

    /**
     * Sync driver data to Firestore via FirebaseService
     */
    private function syncDriverToFirestore(Driver $driver, array $additionalData = [], string $eventType = 'updated'): void
    {
        try {
            // Prepare structured data for Firestore
            $driverData = array_merge([
                'firebase_uid' => $driver->firebase_uid,
                'local_id' => $driver->id,
                'name' => $driver->name,
                'email' => $driver->email,
                'phone' => $driver->phone,
                'bio' => $driver->bio,
                'license_number' => $driver->license_number,
                'license_expiry_date' => $driver->license_expiry_date,
                'vehicle_type' => $driver->vehicle_type,
                'vehicle_make' => $driver->vehicle_make,
                'vehicle_model' => $driver->vehicle_model,
                'vehicle_year' => $driver->vehicle_year,
                'vehicle_color' => $driver->vehicle_color,
                'vehicle_plate_number' => $driver->vehicle_plate_number,
                'verification_status' => $driver->verification_status,
                'status' => $driver->status,
                'availability_status' => $driver->availability_status,
                'rating' => $driver->rating,
                'total_rides' => $driver->total_rides,
                'total_earnings' => $driver->total_earnings,
                'current_latitude' => $driver->current_latitude,
                'current_longitude' => $driver->current_longitude,
                'join_date' => $driver->join_date?->toISOString(),
                'created_at' => $driver->created_at->toISOString(),
                'updated_at' => now()->toISOString(),
                'updated_by' => auth()->user()->email ?? 'system',
                'source' => 'admin_panel'
            ], $additionalData);

            // Use FirebaseService to save structured entity data
            $this->firebaseService->saveEntityData('driver', $driver->firebase_uid, $driverData);
            
            // Save vehicle data if exists
            if ($driver->vehicle || isset($additionalData['vehicle_make'])) {
                $vehicleData = [
                    'driver_id' => $driver->firebase_uid,
                    'make' => $additionalData['vehicle_make'] ?? $driver->vehicle_make,
                    'model' => $additionalData['vehicle_model'] ?? $driver->vehicle_model,
                    'year' => $additionalData['vehicle_year'] ?? $driver->vehicle_year,
                    'color' => $additionalData['vehicle_color'] ?? $driver->vehicle_color,
                    'license_plate' => $additionalData['vehicle_plate_number'] ?? $driver->vehicle_plate_number,
                    'type' => $additionalData['vehicle_type'] ?? $driver->vehicle_type,
                ];
                
                $this->firebaseService->saveToCollection('vehicles', $driver->firebase_uid . '_vehicle', $vehicleData);
            }
            
            // Save settings if needed
            if ($driver->settings || $eventType === 'created') {
                $settings = $driver->settings ?? new \stdClass();
                $settingsData = [
                    'driver_id' => $driver->firebase_uid,
                    'notifications_email' => $settings->notifications_email ?? true,
                    'notifications_push' => $settings->notifications_push ?? true,
                    'notifications_sms' => $settings->notifications_sms ?? false,
                    'auto_accept_rides' => $settings->auto_accept_rides ?? false,
                    'max_ride_distance' => $settings->max_ride_distance ?? 50,
                    'language' => $settings->language ?? 'en',
                    'currency' => $settings->currency ?? 'USD',
                    'distance_unit' => $settings->distance_unit ?? 'km',
                    'navigation_app' => $settings->navigation_app ?? 'google_maps',
                ];
                
                $this->firebaseService->saveToCollection('driver_settings', $driver->firebase_uid . '_settings', $settingsData);
            }
            
            // Log the sync activity to Firestore
            $this->firebaseService->logActivity('driver', $driver->firebase_uid, [
                'type' => 'data_synced',
                'description' => "Driver data synced to Firestore ({$eventType})",
                'metadata' => [
                    'event_type' => $eventType,
                    'synced_by' => auth()->user()->email ?? 'system',
                    'local_driver_id' => $driver->id,
                    'sync_timestamp' => now()->toISOString()
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to sync driver to Firestore', [
                'driver_id' => $driver->id,
                'firebase_uid' => $driver->firebase_uid,
                'event_type' => $eventType,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Log driver activity locally and optionally to Firestore
     */
    private function logDriverActivity(int $driverId, array $activityData): void
    {
        try {
            // Log locally
            DriverActivity::create([
                'driver_id' => $driverId,
                'type' => $activityData['type'],
                'description' => $activityData['description'],
                'metadata' => $activityData['metadata'] ?? []
            ]);
            
            // Log to Firestore if enabled
            if ($this->firebaseService->isEnabled()) {
                $driver = Driver::find($driverId);
                if ($driver && $driver->firebase_uid) {
                    $this->firebaseService->logActivity('driver', $driver->firebase_uid, array_merge($activityData, [
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent()
                    ]));
                }
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to log driver activity', [
                'driver_id' => $driverId,
                'activity_type' => $activityData['type'] ?? 'unknown',
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Create driver from Firebase sync data
     */
    private function createDriverFromFirebase(array $firebaseUser, array $firestoreData): void
    {
        // Get vehicle data if available
        $vehicleResult = $this->firebaseService->getFromCollection('vehicles', $firebaseUser['uid'] . '_vehicle');
        $vehicleData = $vehicleResult['success'] ? $vehicleResult['data'] : [];

        $driverData = [
            'firebase_uid' => $firebaseUser['uid'],
            'name' => $firestoreData['personal_info']['name'] ?? $firebaseUser['display_name'] ?? 'Unknown Driver',
            'email' => $firestoreData['personal_info']['email'] ?? $firebaseUser['email'],
            'phone' => $firestoreData['personal_info']['phone'] ?? $firebaseUser['phone_number'],
            'bio' => $firestoreData['personal_info']['bio'] ?? null,
            'photo_url' => $firestoreData['personal_info']['photo_url'] ?? $firebaseUser['photo_url'],
            'license_number' => $firestoreData['license_info']['license_number'] ?? null,
            'license_expiry_date' => $firestoreData['license_info']['license_expiry_date'] ?? null,
            'verification_status' => $firestoreData['verification']['status'] ?? 'pending',
            'verification_date' => $firestoreData['verification']['date'] ?? null,
            'status' => $firestoreData['status']['account_status'] ?? ($firebaseUser['disabled'] ? 'inactive' : 'active'),
            'availability_status' => $firestoreData['status']['availability_status'] ?? 'offline',
            'rating' => $firestoreData['performance']['rating'] ?? 0,
            'total_rides' => $firestoreData['performance']['total_rides'] ?? 0,
            'total_earnings' => $firestoreData['performance']['total_earnings'] ?? 0,
            'current_latitude' => $firestoreData['location_info']['current_latitude'] ?? null,
            'current_longitude' => $firestoreData['location_info']['current_longitude'] ?? null,
            'join_date' => $firestoreData['dates']['join_date'] ?? $firebaseUser['created_at'],
            'email_verified' => $firebaseUser['email_verified'],
            'vehicle_type' => $vehicleData['vehicle_info']['type'] ?? null,
            'vehicle_make' => $vehicleData['vehicle_info']['make'] ?? null,
            'vehicle_model' => $vehicleData['vehicle_info']['model'] ?? null,
            'vehicle_year' => $vehicleData['vehicle_info']['year'] ?? null,
            'vehicle_color' => $vehicleData['vehicle_info']['color'] ?? null,
            'vehicle_plate_number' => $vehicleData['vehicle_info']['license_plate'] ?? null,
        ];

        Driver::create($driverData);
    }

    /**
     * Update existing driver with Firebase sync data
     */
    private function updateDriverFromFirebase(Driver $driver, array $firestoreData): void
    {
        $updateData = [];

        if (isset($firestoreData['personal_info']['name'])) {
            $updateData['name'] = $firestoreData['personal_info']['name'];
        }
        if (isset($firestoreData['verification']['status'])) {
            $updateData['verification_status'] = $firestoreData['verification']['status'];
        }
        if (isset($firestoreData['status']['account_status'])) {
            $updateData['status'] = $firestoreData['status']['account_status'];
        }
        if (isset($firestoreData['status']['availability_status'])) {
            $updateData['availability_status'] = $firestoreData['status']['availability_status'];
        }
        if (isset($firestoreData['performance']['rating'])) {
            $updateData['rating'] = $firestoreData['performance']['rating'];
        }
        if (isset($firestoreData['performance']['total_rides'])) {
            $updateData['total_rides'] = $firestoreData['performance']['total_rides'];
        }
        if (isset($firestoreData['performance']['total_earnings'])) {
            $updateData['total_earnings'] = $firestoreData['performance']['total_earnings'];
        }

        if (!empty($updateData)) {
            $driver->update($updateData);
        }
    }

    /**
     * Calculate driver completion rate
     */
    private function calculateCompletionRate(Driver $driver): float
    {
        $totalRides = $driver->rides()->count();
        if ($totalRides === 0) return 0;

        $completedRides = $driver->rides()
            ->where('status', 'completed')
            ->count();

        return round(($completedRides / $totalRides) * 100, 2);
    }

    /**
     * Update driver's overall verification status based on documents
     */
    private function updateDriverVerificationStatus(Driver $driver): void
    {
        $totalDocuments = $driver->documents()->count();
        $verifiedDocuments = $driver->documents()->where('verification_status', 'verified')->count();
        $rejectedDocuments = $driver->documents()->where('verification_status', 'rejected')->count();

        if ($totalDocuments === 0) {
            $driver->verification_status = 'pending';
        } elseif ($rejectedDocuments > 0) {
            $driver->verification_status = 'rejected';
        } elseif ($verifiedDocuments === $totalDocuments) {
            $driver->verification_status = 'verified';
        } else {
            $driver->verification_status = 'pending';
        }

        $driver->save();
    }

    /**
     * Export drivers to CSV
     */
    private function exportToCsv($drivers, $filename): array
    {
        $filePath = storage_path("app/exports/{$filename}.csv");

        // Ensure directory exists
        if (!file_exists(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }

        $handle = fopen($filePath, 'w');

        // CSV headers
        $headers = [
            'ID', 'Firebase UID', 'Name', 'Email', 'Phone', 'License Number',
            'License Expiry', 'Vehicle Type', 'Vehicle Make', 'Vehicle Model',
            'Vehicle Year', 'Vehicle Color', 'License Plate', 'Status',
            'Verification Status', 'Availability Status', 'Rating',
            'Total Rides', 'Total Earnings', 'Join Date', 'Created At'
        ];

        fputcsv($handle, $headers);

        // Data rows
        foreach ($drivers as $driver) {
            $row = [
                $driver->id,
                $driver->firebase_uid,
                $driver->name,
                $driver->email,
                $driver->phone,
                $driver->license_number,
                $driver->license_expiry_date,
                $driver->vehicle_type,
                $driver->vehicle_make,
                $driver->vehicle_model,
                $driver->vehicle_year,
                $driver->vehicle_color,
                $driver->vehicle_plate_number,
                $driver->status,
                $driver->verification_status,
                $driver->availability_status,
                $driver->rating,
                $driver->total_rides,
                $driver->total_earnings,
                $driver->join_date,
                $driver->created_at
            ];

            fputcsv($handle, $row);
        }

        fclose($handle);

        return [
            'success' => true,
            'file_path' => $filePath,
            'filename' => $filename . '.csv'
        ];
    }

    /**
     * Get Firebase service instance
     */
    public function getFirebaseService(): FirebaseService
    {
        return $this->firebaseService;
    }
}