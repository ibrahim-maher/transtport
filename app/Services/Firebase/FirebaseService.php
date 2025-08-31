<?php

namespace App\Services\Firebase;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Auth;
use Kreait\Firebase\Database;
use Kreait\Firebase\Storage;
use Kreait\Firebase\Firestore;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Google\Cloud\Firestore\FirestoreClient;

class FirebaseService
{
    protected $firebase;
    protected $auth;
    protected $database;
    protected $storage;
    protected $firestore;
    protected $firestoreClient;
    protected $isEnabled;
    protected $credentialsArray;

  
// 1. EMERGENCY FIX: Add this to your FirebaseService constructor to prevent crashes
public function __construct()
{
    try {
        $this->isEnabled = config('firebase.enabled', false);
        
        // Add memory and time limit protection
        if ($this->isEnabled) {
            ini_set('memory_limit', '512M'); // Increase if needed
            set_time_limit(60); // Prevent infinite hangs
            
            $this->initializeFirebase();
        }
        
        Log::debug('FirebaseService initialized safely', ['enabled' => $this->isEnabled]);
        
    } catch (\Throwable $e) {
        // Catch ALL errors including fatal errors
        Log::critical('FirebaseService initialization failed - disabling Firebase', [
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]);
        
        $this->isEnabled = false;
        $this->auth = null;
        $this->database = null;
        $this->storage = null;
        $this->firestore = null;
        $this->firestoreClient = null;
    }
}

// 2. SAFER INITIALIZATION: Replace your initializeFirebase method
private function initializeFirebase(): void
{
    try {
        $projectId = config('firebase.project_id');
        $databaseUrl = config('firebase.database_url');
        $storageBucket = config('firebase.storage_bucket');

        if (!$projectId) {
            throw new \Exception('Firebase project ID not configured');
        }

        // Validate all credentials exist before proceeding
        $this->credentialsArray = [
            'type' => config('firebase.credentials.type'),
            'project_id' => config('firebase.credentials.project_id'),
            'private_key_id' => config('firebase.credentials.private_key_id'),
            'private_key' => str_replace('\\n', "\n", config('firebase.credentials.private_key')),
            'client_email' => config('firebase.credentials.client_email'),
            'client_id' => config('firebase.credentials.client_id'),
            'auth_uri' => 'https://accounts.google.com/o/oauth2/auth',
            'token_uri' => 'https://oauth2.googleapis.com/token',
            'auth_provider_x509_cert_url' => 'https://www.googleapis.com/oauth2/v1/certs',
            'client_x509_cert_url' => "https://www.googleapis.com/robot/v1/metadata/x509/" . urlencode(config('firebase.credentials.client_email')),
            'universe_domain' => 'googleapis.com'
        ];

        // Validate required credentials more strictly
        $requiredFields = ['type', 'project_id', 'private_key_id', 'private_key', 'client_email', 'client_id'];
        foreach ($requiredFields as $field) {
            if (empty($this->credentialsArray[$field])) {
                throw new \Exception("Missing or empty Firebase credential: {$field}");
            }
        }

        // Check if private key is properly formatted
        if (strpos($this->credentialsArray['private_key'], '-----BEGIN PRIVATE KEY-----') === false) {
            throw new \Exception('Invalid private key format - missing BEGIN marker');
        }

        // SAFER APPROACH: Try to initialize one service at a time
        $this->initializeAuth();
        $this->initializeFirestore();
        
        // Only initialize other services if basic ones work
        if ($this->auth && $this->firestoreClient) {
            $this->initializeDatabase($databaseUrl);
            $this->initializeStorage($storageBucket);
        }

        Log::info('Firebase services initialized successfully', [
            'auth' => $this->auth !== null,
            'database' => $this->database !== null,
            'storage' => $this->storage !== null,
            'firestore' => $this->firestore !== null,
            'firestore_client' => $this->firestoreClient !== null,
            'project_id' => $projectId
        ]);
        
    } catch (\Throwable $e) {
        Log::critical('Firebase initialization failed catastrophically', [
            'error' => $e->getMessage(),
            'type' => get_class($e),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'project_id' => config('firebase.project_id'),
            'memory_usage' => memory_get_usage(true),
            'peak_memory' => memory_get_peak_usage(true)
        ]);
        
        // Force disable everything to prevent crashes
        $this->isEnabled = false;
        $this->auth = null;
        $this->database = null;
        $this->storage = null;
        $this->firestore = null;
        $this->firestoreClient = null;
        
        throw $e; // Re-throw to be caught by constructor
    }
}

// 3. SEPARATE INITIALIZATION METHODS to isolate failures
private function initializeAuth(): void
{
    try {
        $tempFile = $this->createTemporaryCredentialsFile();
        $factory = (new Factory())->withServiceAccount($tempFile);
        
        $this->auth = $factory->createAuth();
        
        // Test auth immediately
        try {
            $this->auth->listUsers(1); // Try to list 1 user as a test
        } catch (\Exception $e) {
            if (!strpos($e->getMessage(), 'permission') && !strpos($e->getMessage(), 'quota')) {
                throw new \Exception('Auth service test failed: ' . $e->getMessage());
            }
            // Permission/quota errors are OK - means service is working
        }
        
        Log::debug('Firebase Auth initialized successfully');
        
    } catch (\Throwable $e) {
        Log::error('Firebase Auth initialization failed', [
            'error' => $e->getMessage(),
            'type' => get_class($e)
        ]);
        throw new \Exception('Firebase Auth failed: ' . $e->getMessage());
    }
}

private function initializeFirestore(): void
{
    try {
        $projectId = config('firebase.project_id');
        
        // Initialize native Firestore client first (more stable)
        $this->firestoreClient = new \Google\Cloud\Firestore\FirestoreClient([
            'projectId' => $projectId,
            'keyFile' => $this->credentialsArray
        ]);
        
        // Test Firestore immediately with a simple operation
        try {
            $testCollection = $this->firestoreClient->collection('__connection_test__');
            $testCollection->limit(1)->documents(); // Simple test query
        } catch (\Exception $e) {
            if (!strpos($e->getMessage(), 'permission')) {
                throw new \Exception('Firestore test failed: ' . $e->getMessage());
            }
            // Permission errors are OK - means service is working
        }
        
        // Then initialize the SDK Firestore (optional)
        try {
            $tempFile = $this->createTemporaryCredentialsFile();
            $factory = (new Factory())->withServiceAccount($tempFile);
            $this->firestore = $factory->createFirestore();
        } catch (\Exception $e) {
            Log::warning('SDK Firestore failed but native client works', [
                'error' => $e->getMessage()
            ]);
            // Continue - we have the native client
        }
        
        Log::debug('Firestore initialized successfully');
        
    } catch (\Throwable $e) {
        Log::error('Firestore initialization failed', [
            'error' => $e->getMessage(),
            'type' => get_class($e)
        ]);
        throw new \Exception('Firestore failed: ' . $e->getMessage());
    }
}

private function initializeDatabase(?string $databaseUrl): void
{
    if (!$databaseUrl) {
        Log::debug('Database URL not configured, skipping Realtime Database');
        return;
    }
    
    try {
        $tempFile = $this->createTemporaryCredentialsFile();
        $factory = (new Factory())
            ->withServiceAccount($tempFile)
            ->withDatabaseUri($databaseUrl);
        
        $this->database = $factory->createDatabase();
        
        Log::debug('Firebase Realtime Database initialized successfully');
        
    } catch (\Throwable $e) {
        Log::error('Firebase Database initialization failed', [
            'error' => $e->getMessage(),
            'database_url' => $databaseUrl
        ]);
        // Don't throw - database is optional
    }
}

private function initializeStorage(?string $storageBucket): void
{
    if (!$storageBucket) {
        Log::debug('Storage bucket not configured, skipping Storage');
        return;
    }
    
    try {
        $tempFile = $this->createTemporaryCredentialsFile();
        $factory = (new Factory())
            ->withServiceAccount($tempFile)
            ->withDefaultStorageBucket($storageBucket);
        
        $this->storage = $factory->createStorage();
        
        Log::debug('Firebase Storage initialized successfully');
        
    } catch (\Throwable $e) {
        Log::error('Firebase Storage initialization failed', [
            'error' => $e->getMessage(),
            'storage_bucket' => $storageBucket
        ]);
        // Don't throw - storage is optional
    }
}

// 4. SAFER CREDENTIAL FILE CREATION
private function createTemporaryCredentialsFile(): string
{
    try {
        $tempDir = sys_get_temp_dir();
        $tempFile = $tempDir . '/firebase-credentials-' . uniqid() . '.json';
        
        if (!is_writable($tempDir)) {
            throw new \Exception("Cannot write to temporary directory: {$tempDir}");
        }
        
        // Validate JSON before writing
        $jsonString = json_encode($this->credentialsArray, JSON_PRETTY_PRINT);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Failed to encode credentials to JSON: ' . json_last_error_msg());
        }
        
        $result = file_put_contents($tempFile, $jsonString);
        
        if ($result === false) {
            throw new \Exception("Failed to create temporary credentials file: {$tempFile}");
        }
        
        // Verify file was created and is readable
        if (!file_exists($tempFile) || !is_readable($tempFile)) {
            throw new \Exception("Temporary credentials file is not accessible: {$tempFile}");
        }
        
        Log::debug('Created temporary Firebase credentials file', [
            'path' => $tempFile,
            'size' => filesize($tempFile)
        ]);
        
        return $tempFile;
        
    } catch (\Throwable $e) {
        Log::critical('Failed to create temporary credentials file', [
            'error' => $e->getMessage(),
            'temp_dir' => sys_get_temp_dir(),
            'temp_dir_writable' => is_writable(sys_get_temp_dir()),
            'credentials_valid' => !empty($this->credentialsArray)
        ]);
        
        throw $e;
    }
}

// 5. SAFER OPERATION WRAPPER - add this method to wrap all Firebase operations
protected function safeFirebaseOperation(callable $operation, string $operationName, array $context = []): array
{
    if (!$this->isEnabled) {
        return [
            'success' => false,
            'message' => 'Firebase is not enabled'
        ];
    }

    try {
        // Set memory and time limits for this operation
        $originalMemoryLimit = ini_get('memory_limit');
        $originalTimeLimit = ini_get('max_execution_time');
        
        ini_set('memory_limit', '256M');
        set_time_limit(30);
        
        $startTime = microtime(true);
        $startMemory = memory_get_usage(true);
        
        $result = $operation();
        
        $endTime = microtime(true);
        $endMemory = memory_get_usage(true);
        
        // Restore limits
        ini_set('memory_limit', $originalMemoryLimit);
        set_time_limit($originalTimeLimit);
        
        Log::debug("Firebase operation completed: {$operationName}", [
            'execution_time' => round(($endTime - $startTime) * 1000, 2) . 'ms',
            'memory_used' => round(($endMemory - $startMemory) / 1024 / 1024, 2) . 'MB',
            'peak_memory' => round(memory_get_peak_usage(true) / 1024 / 1024, 2) . 'MB',
            'context' => $context
        ]);
        
        return $result;
        
    } catch (\Throwable $e) {
        // Restore limits even on error
        ini_set('memory_limit', $originalMemoryLimit ?? '128M');
        set_time_limit($originalTimeLimit ?? 30);
        
        Log::error("Firebase operation failed: {$operationName}", [
            'error' => $e->getMessage(),
            'type' => get_class($e),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'memory_usage' => round(memory_get_usage(true) / 1024 / 1024, 2) . 'MB',
            'peak_memory' => round(memory_get_peak_usage(true) / 1024 / 1024, 2) . 'MB',
            'context' => $context
        ]);
        
        return [
            'success' => false,
            'message' => "Operation failed: {$e->getMessage()}"
        ];
    }
}

// 6. EXAMPLE: Update your existing methods to use the safe wrapper
public function saveToCollection(string $collection, string $documentId, array $data, bool $merge = true): array
{
    return $this->safeFirebaseOperation(function() use ($collection, $documentId, $data, $merge) {
        if (!$this->firestoreClient) {
            throw new \Exception('Firestore client is not available');
        }

        // Add timestamps
        $data['created_at'] = $data['created_at'] ?? now()->toISOString();
        $data['updated_at'] = now()->toISOString();

        $docRef = $this->firestoreClient->collection($collection)->document($documentId);
        $docRef->set($data, ['merge' => $merge]);

        Log::info('Document saved to Firestore', [
            'collection' => $collection,
            'document_id' => $documentId,
            'data_keys' => array_keys($data)
        ]);

        return [
            'success' => true,
            'message' => 'Document saved successfully',
            'collection' => $collection,
            'document_id' => $documentId
        ];
        
    }, 'saveToCollection', ['collection' => $collection, 'document_id' => $documentId]);
}
    // ==================== BASIC SERVICE GETTERS ====================

    public function isEnabled(): bool
    {
        return $this->isEnabled;
    }

    public function auth(): ?Auth
    {
        return $this->isEnabled ? $this->auth : null;
    }

    public function database(): ?Database
    {
        return $this->isEnabled ? $this->database : null;
    }

    public function storage(): ?Storage
    {
        return $this->isEnabled ? $this->storage : null;
    }

    public function firestore(): ?Firestore
    {
        return $this->isEnabled ? $this->firestore : null;
    }

    // ==================== FIRESTORE CORE OPERATIONS ====================

    /**
     * Save data to Firestore collection (most generic method)
     */
    public function saveToCollection(string $collection, string $documentId, array $data, bool $merge = true): array
    {
        if (!$this->isEnabled || !$this->firestoreClient) {
            return [
                'success' => false,
                'message' => 'Firestore is not available'
            ];
        }

        try {
            // Add timestamps
            $data['created_at'] = $data['created_at'] ?? now()->toISOString();
            $data['updated_at'] = now()->toISOString();

            $docRef = $this->firestoreClient->collection($collection)->document($documentId);
            $docRef->set($data, ['merge' => $merge]);

            Log::info('Document saved to Firestore', [
                'collection' => $collection,
                'document_id' => $documentId,
                'data_keys' => array_keys($data)
            ]);

            return [
                'success' => true,
                'message' => 'Document saved successfully',
                'collection' => $collection,
                'document_id' => $documentId
            ];

        } catch (\Exception $e) {
            Log::error('Failed to save document to Firestore', [
                'collection' => $collection,
                'document_id' => $documentId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to save document: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get data from Firestore collection
     */
    public function getFromCollection(string $collection, string $documentId): array
    {
        if (!$this->isEnabled || !$this->firestoreClient) {
            return [
                'success' => false,
                'message' => 'Firestore is not available'
            ];
        }

        try {
            $docRef = $this->firestoreClient->collection($collection)->document($documentId);
            $snapshot = $docRef->snapshot();

            if ($snapshot->exists()) {
                return [
                    'success' => true,
                    'data' => $snapshot->data(),
                    'document_id' => $documentId
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Document not found',
                    'document_id' => $documentId
                ];
            }

        } catch (\Exception $e) {
            Log::error('Failed to get document from Firestore', [
                'collection' => $collection,
                'document_id' => $documentId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to get document: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update specific fields in Firestore document
     */
    public function updateInCollection(string $collection, string $documentId, array $updates): array
    {
        if (!$this->isEnabled || !$this->firestoreClient) {
            return [
                'success' => false,
                'message' => 'Firestore is not available'
            ];
        }

        try {
            $updates['updated_at'] = now()->toISOString();

            $docRef = $this->firestoreClient->collection($collection)->document($documentId);
            $docRef->update($updates);

            Log::info('Document updated in Firestore', [
                'collection' => $collection,
                'document_id' => $documentId,
                'updated_fields' => array_keys($updates)
            ]);

            return [
                'success' => true,
                'message' => 'Document updated successfully'
            ];

        } catch (\Exception $e) {
            Log::error('Failed to update document in Firestore', [
                'collection' => $collection,
                'document_id' => $documentId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to update document: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete document from Firestore collection
     */
    public function deleteFromCollection(string $collection, string $documentId): array
    {
        if (!$this->isEnabled || !$this->firestoreClient) {
            return [
                'success' => false,
                'message' => 'Firestore is not available'
            ];
        }

        try {
            $docRef = $this->firestoreClient->collection($collection)->document($documentId);
            $docRef->delete();

            Log::info('Document deleted from Firestore', [
                'collection' => $collection,
                'document_id' => $documentId
            ]);

            return [
                'success' => true,
                'message' => 'Document deleted successfully'
            ];

        } catch (\Exception $e) {
            Log::error('Failed to delete document from Firestore', [
                'collection' => $collection,
                'document_id' => $documentId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to delete document: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Batch operations for Firestore
     */
    public function batchOperation(array $operations): array
    {
        if (!$this->isEnabled || !$this->firestoreClient) {
            return [
                'success' => false,
                'message' => 'Firestore is not available'
            ];
        }

        try {
            $batch = $this->firestoreClient->batch();
            $operationCount = 0;

            foreach ($operations as $operation) {
                $type = $operation['type']; // 'set', 'update', 'delete'
                $collection = $operation['collection'];
                $documentId = $operation['document_id'];
                
                $docRef = $this->firestoreClient->collection($collection)->document($documentId);

                switch ($type) {
                    case 'set':
                        $data = $operation['data'];
                        $data['updated_at'] = now()->toISOString();
                        if (!isset($data['created_at'])) {
                            $data['created_at'] = now()->toISOString();
                        }
                        $merge = $operation['merge'] ?? true;
                        $batch->set($docRef, $data, ['merge' => $merge]);
                        break;
                        
                    case 'update':
                        $data = $operation['data'];
                        $data['updated_at'] = now()->toISOString();
                        $batch->update($docRef, $data);
                        break;
                        
                    case 'delete':
                        $batch->delete($docRef);
                        break;
                }
                $operationCount++;
            }

            $batch->commit();

            Log::info('Batch operation completed', [
                'operations_count' => $operationCount
            ]);

            return [
                'success' => true,
                'message' => 'Batch operation completed successfully',
                'operations_count' => $operationCount
            ];

        } catch (\Exception $e) {
            Log::error('Failed to execute batch operation', [
                'error' => $e->getMessage(),
                'operations_count' => count($operations)
            ]);

            return [
                'success' => false,
                'message' => 'Failed to execute batch operation: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Query Firestore collection with advanced filters
     */
    public function queryCollection(string $collection, array $filters = [], int $limit = 100, ?string $orderBy = null, string $direction = 'asc', ?string $startAfter = null): array
    {
        if (!$this->isEnabled || !$this->firestoreClient) {
            return [
                'success' => false,
                'message' => 'Firestore is not available'
            ];
        }

        try {
            $query = $this->firestoreClient->collection($collection);

            // Apply filters
            foreach ($filters as $filter) {
                $field = $filter['field'];
                $operator = $filter['operator'] ?? '==';
                $value = $filter['value'];
                
                $query = $query->where($field, $operator, $value);
            }

            // Apply ordering
            if ($orderBy) {
                $query = $query->orderBy($orderBy, $direction);
            }

            // Apply pagination
            if ($startAfter) {
                $query = $query->startAfter([$startAfter]);
            }

            // Apply limit
            if ($limit > 0) {
                $query = $query->limit($limit);
            }

            $documents = $query->documents();
            $results = [];

            foreach ($documents as $document) {
                if ($document->exists()) {
                    $results[] = [
                        'id' => $document->id(),
                        'data' => $document->data()
                    ];
                }
            }

            return [
                'success' => true,
                'documents' => $results,
                'count' => count($results)
            ];

        } catch (\Exception $e) {
            Log::error('Failed to query Firestore collection', [
                'collection' => $collection,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to query collection: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Generic activity logger for any entity
     */
    public function logActivity(string $entityType, string $entityId, array $activityData): array
    {
        $collection = $entityType . '_activities';
        $activityId = uniqid('activity_', true);
        
        $firestoreData = [
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'activity_id' => $activityId,
            'type' => $activityData['type'] ?? 'unknown',
            'description' => $activityData['description'] ?? '',
            'metadata' => $activityData['metadata'] ?? [],
            'timestamp' => now()->toISOString(),
            'ip_address' => $activityData['ip_address'] ?? null,
            'user_agent' => $activityData['user_agent'] ?? null,
        ];

        return $this->saveToCollection($collection, $entityId . '_' . $activityId, $firestoreData);
    }

    /**
     * Generic method to save structured entity data
     */
    public function saveEntityData(string $entityType, string $entityId, array $entityData, ?array $structure = null): array
    {
        $collection = $entityType . 's'; // drivers, users, vehicles, etc.
        
        if ($structure) {
            // Apply structure if provided
            $structuredData = $this->applyDataStructure($entityData, $structure);
        } else {
            // Use basic structure
            $structuredData = [
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'data' => $entityData,
                'metadata' => [
                    'created_by' => $entityData['created_by'] ?? 'system',
                    'updated_by' => $entityData['updated_by'] ?? 'system',
                    'source' => $entityData['source'] ?? 'api',
                ]
            ];
        }

        return $this->saveToCollection($collection, $entityId, $structuredData);
    }

    /**
     * Apply data structure template to entity data
     */
    private function applyDataStructure(array $data, array $structure): array
    {
        $result = [];
        
        foreach ($structure as $section => $fields) {
            $result[$section] = [];
            
            foreach ($fields as $field => $config) {
                $sourceField = $config['source'] ?? $field;
                $defaultValue = $config['default'] ?? null;
                $type = $config['type'] ?? 'string';
                
                $value = $data[$sourceField] ?? $defaultValue;
                
                // Apply type casting
                switch ($type) {
                    case 'int':
                        $value = intval($value);
                        break;
                    case 'float':
                        $value = floatval($value);
                        break;
                    case 'bool':
                        $value = boolval($value);
                        break;
                    case 'array':
                        $value = is_array($value) ? $value : [];
                        break;
                }
                
                $result[$section][$field] = $value;
            }
        }
        
        return $result;
    }

    // ==================== FIREBASE AUTH OPERATIONS ====================

    /**
     * Create a new Firebase user
     */
    public function createUser(array $userData): array
    {
        if (!$this->isEnabled) {
            return [
                'success' => false,
                'message' => 'Firebase is disabled'
            ];
        }

        try {
            $userProperties = [
                'email' => $userData['email'],
                'displayName' => $userData['name'] ?? null,
                'phoneNumber' => $userData['phone'] ?? null,
                'emailVerified' => $userData['email_verified'] ?? false,
                'disabled' => $userData['disabled'] ?? false,
            ];

            if (isset($userData['password'])) {
                $userProperties['password'] = $userData['password'];
            }

            if (isset($userData['photo_url'])) {
                $userProperties['photoUrl'] = $userData['photo_url'];
            }

            $userRecord = $this->auth->createUser($userProperties);

            Log::info('Firebase user created successfully', [
                'uid' => $userRecord->uid,
                'email' => $userData['email']
            ]);

            return [
                'success' => true,
                'uid' => $userRecord->uid,
                'user' => $userRecord
            ];

        } catch (\Exception $e) {
            Log::error('Failed to create Firebase user', [
                'email' => $userData['email'] ?? 'unknown',
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to create Firebase user: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get Firebase user by UID
     */
    public function getUser(string $uid): array
    {
        if (!$this->isEnabled) {
            return [
                'success' => false,
                'message' => 'Firebase is disabled'
            ];
        }

        try {
            $userRecord = $this->auth->getUser($uid);

            return [
                'success' => true,
                'user' => [
                    'uid' => $userRecord->uid,
                    'email' => $userRecord->email,
                    'email_verified' => $userRecord->emailVerified,
                    'display_name' => $userRecord->displayName,
                    'phone_number' => $userRecord->phoneNumber,
                    'photo_url' => $userRecord->photoUrl,
                    'disabled' => $userRecord->disabled,
                    'provider_data' => $userRecord->providerData,
                    'custom_claims' => $userRecord->customClaims,
                    'created_at' => $userRecord->createdAt,
                    'last_login_at' => $userRecord->lastLoginAt,
                    'last_refresh_at' => $userRecord->lastRefreshAt
                ]
            ];

        } catch (\Exception $e) {
            Log::error('Failed to get Firebase user', [
                'uid' => $uid,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to get Firebase user: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update Firebase user
     */
    public function updateUser(string $uid, array $userData): array
    {
        if (!$this->isEnabled) {
            return [
                'success' => false,
                'message' => 'Firebase is disabled'
            ];
        }

        try {
            $updateProperties = [];

            if (isset($userData['email'])) {
                $updateProperties['email'] = $userData['email'];
            }

            if (isset($userData['name'])) {
                $updateProperties['displayName'] = $userData['name'];
            }

            if (isset($userData['phone'])) {
                $updateProperties['phoneNumber'] = $userData['phone'];
            }

            if (isset($userData['photo_url'])) {
                $updateProperties['photoUrl'] = $userData['photo_url'];
            }

            if (isset($userData['email_verified'])) {
                $updateProperties['emailVerified'] = $userData['email_verified'];
            }

            if (isset($userData['disabled'])) {
                $updateProperties['disabled'] = $userData['disabled'];
            }

            if (isset($userData['password'])) {
                $updateProperties['password'] = $userData['password'];
            }

            $userRecord = $this->auth->updateUser($uid, $updateProperties);

            Log::info('Firebase user updated successfully', [
                'uid' => $uid
            ]);

            return [
                'success' => true,
                'user' => $userRecord
            ];

        } catch (\Exception $e) {
            Log::error('Failed to update Firebase user', [
                'uid' => $uid,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to update Firebase user: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete Firebase user
     */
    public function deleteUser(string $uid): array
    {
        if (!$this->isEnabled) {
            return [
                'success' => false,
                'message' => 'Firebase is disabled'
            ];
        }

        try {
            $this->auth->deleteUser($uid);

            Log::info('Firebase user deleted successfully', [
                'uid' => $uid
            ]);

            return [
                'success' => true,
                'message' => 'User deleted successfully'
            ];

        } catch (\Exception $e) {
            Log::error('Failed to delete Firebase user', [
                'uid' => $uid,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to delete Firebase user: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Set custom claims for user
     */
    public function setCustomClaims(string $uid, array $customClaims): array
    {
        if (!$this->isEnabled) {
            return [
                'success' => false,
                'message' => 'Firebase is disabled'
            ];
        }

        try {
            $this->auth->setCustomUserClaims($uid, $customClaims);

            Log::info('Firebase user custom claims updated', [
                'uid' => $uid,
                'claims' => $customClaims
            ]);

            return [
                'success' => true,
                'message' => 'Custom claims updated successfully'
            ];

        } catch (\Exception $e) {
            Log::error('Failed to set custom claims', [
                'uid' => $uid,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to set custom claims: ' . $e->getMessage()
            ];
        }
    }

    /**
     * List Firebase users with pagination
     */
    public function listUsers(int $maxResults = 1000, ?string $pageToken = null): array
    {
        if (!$this->isEnabled) {
            return [
                'success' => false,
                'message' => 'Firebase is disabled'
            ];
        }

        if (!$this->auth) {
            return [
                'success' => false,
                'message' => 'Firebase auth service is not available'
            ];
        }

        try {
            $userGenerator = $this->auth->listUsers($maxResults);
            
            $users = [];
            $processedCount = 0;
            
            foreach ($userGenerator as $userRecord) {
                $createdAt = null;
                $lastLoginAt = null;

                try {
                    $createdAt = $userRecord->createdAt ?? null;
                } catch (\Exception $e) {
                    $metadata = $userRecord->metadata ?? null;
                    if ($metadata) {
                        $createdAt = $metadata->createdAt ?? $metadata->creationTime ?? null;
                    }
                }

                try {
                    $lastLoginAt = $userRecord->lastLoginAt ?? null;
                } catch (\Exception $e) {
                    $metadata = $userRecord->metadata ?? null;
                    if ($metadata) {
                        $lastLoginAt = $metadata->lastLoginAt ?? $metadata->lastSignInTime ?? null;
                    }
                }

                $users[] = [
                    'uid' => $userRecord->uid,
                    'email' => $userRecord->email,
                    'display_name' => $userRecord->displayName,
                    'phone_number' => $userRecord->phoneNumber,
                    'email_verified' => $userRecord->emailVerified,
                    'disabled' => $userRecord->disabled,
                    'photo_url' => $userRecord->photoUrl ?? null,
                    'created_at' => $createdAt,
                    'last_login_at' => $lastLoginAt,
                    'custom_claims' => $userRecord->customClaims
                ];
                $processedCount++;
                
                if ($processedCount >= $maxResults) {
                    break;
                }
            }

            return [
                'success' => true,
                'users' => $users,
                'total_processed' => $processedCount,
                'has_next_page' => false,
                'page_token' => null
            ];

        } catch (\Exception $e) {
            Log::error('Failed to list Firebase users', [
                'error' => $e->getMessage(),
                'max_results' => $maxResults,
                'page_token' => $pageToken ? 'provided' : 'null'
            ]);

            return [
                'success' => false,
                'message' => 'Failed to list users: ' . $e->getMessage()
            ];
        }
    }

    // ==================== FIREBASE STORAGE OPERATIONS ====================

    /**
     * Upload file to Firebase Storage
     */
    public function uploadFile(string $localPath, string $firebasePath): array
    {
        if (!$this->isEnabled) {
            return [
                'success' => false,
                'message' => 'Firebase is disabled'
            ];
        }

        try {
            $bucket = $this->storage->getBucket();
            $object = $bucket->upload(
                fopen($localPath, 'r'),
                ['name' => $firebasePath]
            );

            $downloadUrl = $object->signedUrl(new \DateTime('+1 hour'));

            Log::info('File uploaded to Firebase Storage', [
                'local_path' => $localPath,
                'firebase_path' => $firebasePath
            ]);

            return [
                'success' => true,
                'firebase_path' => $firebasePath,
                'download_url' => $downloadUrl,
                'object' => $object
            ];

        } catch (\Exception $e) {
            Log::error('Failed to upload file to Firebase Storage', [
                'local_path' => $localPath,
                'firebase_path' => $firebasePath,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to upload file: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete file from Firebase Storage
     */
    public function deleteFile(string $firebasePath): array
    {
        if (!$this->isEnabled) {
            return [
                'success' => false,
                'message' => 'Firebase is disabled'
            ];
        }

        try {
            $bucket = $this->storage->getBucket();
            $object = $bucket->object($firebasePath);
            $object->delete();

            Log::info('File deleted from Firebase Storage', [
                'firebase_path' => $firebasePath
            ]);

            return [
                'success' => true,
                'message' => 'File deleted successfully'
            ];

        } catch (\Exception $e) {
            Log::error('Failed to delete file from Firebase Storage', [
                'firebase_path' => $firebasePath,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to delete file: ' . $e->getMessage()
            ];
        }
    }
    public function testFirebaseSimple(): array
{
    if (!$this->isEnabled) {
        return [
            'success' => false,
            'message' => 'Firebase is not enabled'
        ];
    }

    try {
        // Simple test: try to get a non-existent user
        $testUid = 'test-connection-' . uniqid();
        
        try {
            $this->auth->getUser($testUid);
        } catch (\Exception $e) {
            // Expected error for non-existent user means auth is working
            if (strpos($e->getMessage(), 'NOT_FOUND') !== false || strpos($e->getMessage(), 'user not found') !== false) {
                return [
                    'success' => true,
                    'message' => 'Firebase connection test successful',
                    'auth_working' => true,
                    'database_working' => $this->database !== null,
                    'storage_working' => $this->storage !== null,
                    'firestore_working' => $this->firestore !== null
                ];
            }
            
            throw $e;
        }
        
        return [
            'success' => false,
            'message' => 'Unexpected test result'
        ];
        
    } catch (\Exception $e) {
        Log::error('Firebase connection test failed', [
            'error' => $e->getMessage()
        ]);
        
        return [
            'success' => false,
            'message' => 'Firebase connection test failed: ' . $e->getMessage()
        ];
    }
}
public function saveDriverProfile(array $driverData): array
{
    if (!$this->isEnabled || !$this->firestoreClient) {
        return [
            'success' => false,
            'message' => 'Firestore is not available'
        ];
    }

    try {
        $firebaseUid = $driverData['firebase_uid'];
        
        // Structure the driver data for Firestore
        $structuredData = [
            'personal_info' => [
                'name' => $driverData['name'] ?? '',
                'email' => $driverData['email'] ?? '',
                'phone' => $driverData['phone'] ?? null,
                'bio' => $driverData['bio'] ?? null,
                'photo_url' => $driverData['photo_url'] ?? null,
            ],
            'license_info' => [
                'license_number' => $driverData['license_number'] ?? null,
                'license_expiry_date' => $driverData['license_expiry_date'] ?? null,
            ],
            'vehicle_info' => [
                'type' => $driverData['vehicle_type'] ?? null,
                'make' => $driverData['vehicle_make'] ?? null,
                'model' => $driverData['vehicle_model'] ?? null,
                'year' => $driverData['vehicle_year'] ?? null,
                'color' => $driverData['vehicle_color'] ?? null,
                'license_plate' => $driverData['vehicle_plate_number'] ?? null,
            ],
            'location_info' => [
                'current_latitude' => $driverData['current_latitude'] ?? null,
                'current_longitude' => $driverData['current_longitude'] ?? null,
                'address' => $driverData['location'] ?? null,
                'last_location_update' => $driverData['last_location_update'] ?? null,
            ],
            'verification' => [
                'status' => $driverData['verification_status'] ?? 'pending',
                'date' => $driverData['verification_date'] ?? null,
                'documents_verified' => $driverData['documents_verified'] ?? [],
                'verification_notes' => $driverData['verification_notes'] ?? null,
            ],
            'status' => [
                'account_status' => $driverData['status'] ?? 'inactive',
                'availability_status' => $driverData['availability_status'] ?? 'offline',
                'last_status_change' => $driverData['last_status_change'] ?? now()->toISOString(),
                'status_updated_by' => $driverData['status_updated_by'] ?? null,
            ],
            'performance' => [
                'rating' => $driverData['rating'] ?? 0,
                'total_rides' => $driverData['total_rides'] ?? 0,
                'completed_rides' => $driverData['completed_rides'] ?? 0,
                'cancelled_rides' => $driverData['cancelled_rides'] ?? 0,
                'total_earnings' => $driverData['total_earnings'] ?? 0,
                'acceptance_rate' => $driverData['acceptance_rate'] ?? 0,
                'completion_rate' => $driverData['completion_rate'] ?? 0,
            ],
            'dates' => [
                'join_date' => $driverData['join_date'] ?? now()->toISOString(),
                'approved_at' => $driverData['approved_at'] ?? null,
                'rejected_at' => $driverData['rejected_at'] ?? null,
                'suspended_at' => $driverData['suspended_at'] ?? null,
                'created_at' => $driverData['created_at'] ?? now()->toISOString(),
                'updated_at' => now()->toISOString(),
            ],
            'metadata' => [
                'local_id' => $driverData['local_id'] ?? null,
                'created_by' => $driverData['created_by'] ?? 'system',
                'updated_by' => $driverData['updated_by'] ?? 'system',
                'source' => $driverData['source'] ?? 'api',
                'sync_version' => 1,
            ]
        ];

        return $this->saveToCollection('drivers', $firebaseUid, $structuredData);
        
    } catch (\Exception $e) {
        Log::error('Failed to save driver profile to Firestore', [
            'firebase_uid' => $driverData['firebase_uid'] ?? 'unknown',
            'error' => $e->getMessage()
        ]);

        return [
            'success' => false,
            'message' => 'Failed to save driver profile: ' . $e->getMessage()
        ];
    }
}
/**
 * Save vehicle information to Firestore
 */
public function saveVehicleInfo(string $firebaseUid, array $vehicleData): array
{
    if (!$this->isEnabled || !$this->firestoreClient) {
        return [
            'success' => false,
            'message' => 'Firestore is not available'
        ];
    }

    try {
        $structuredVehicleData = [
            'driver_id' => $firebaseUid,
            'vehicle_info' => [
                'type' => $vehicleData['vehicle_type'] ?? null,
                'make' => $vehicleData['vehicle_make'] ?? null,
                'model' => $vehicleData['vehicle_model'] ?? null,
                'year' => $vehicleData['vehicle_year'] ?? null,
                'color' => $vehicleData['vehicle_color'] ?? null,
                'license_plate' => $vehicleData['vehicle_plate_number'] ?? null,
            ],
            'status' => [
                'verification_status' => $vehicleData['verification_status'] ?? 'pending',
                'active' => $vehicleData['vehicle_active'] ?? true,
            ],
            'documents' => [
                'registration_verified' => $vehicleData['registration_verified'] ?? false,
                'insurance_verified' => $vehicleData['insurance_verified'] ?? false,
                'inspection_verified' => $vehicleData['inspection_verified'] ?? false,
            ],
            'metadata' => [
                'created_at' => now()->toISOString(),
                'updated_at' => now()->toISOString(),
                'created_by' => $vehicleData['created_by'] ?? 'system',
            ]
        ];

        return $this->saveToCollection('vehicles', $firebaseUid . '_vehicle', $structuredVehicleData);
        
    } catch (\Exception $e) {
        Log::error('Failed to save vehicle info to Firestore', [
            'firebase_uid' => $firebaseUid,
            'error' => $e->getMessage()
        ]);

        return [
            'success' => false,
            'message' => 'Failed to save vehicle info: ' . $e->getMessage()
        ];
    }
}


/**
 * Save driver settings to Firestore
 */
public function saveDriverSettings(string $firebaseUid, array $settingsData): array
{
    if (!$this->isEnabled || !$this->firestoreClient) {
        return [
            'success' => false,
            'message' => 'Firestore is not available'
        ];
    }

    try {
        $structuredSettingsData = [
            'driver_id' => $firebaseUid,
            'notifications' => [
                'email_enabled' => $settingsData['notifications_email'] ?? true,
                'push_enabled' => $settingsData['notifications_push'] ?? true,
                'sms_enabled' => $settingsData['notifications_sms'] ?? false,
            ],
            'ride_preferences' => [
                'auto_accept_rides' => $settingsData['auto_accept_rides'] ?? false,
                'max_ride_distance' => $settingsData['max_ride_distance'] ?? 50,
                'preferred_ride_types' => $settingsData['preferred_ride_types'] ?? ['standard'],
            ],
            'app_preferences' => [
                'language' => $settingsData['language'] ?? 'en',
                'currency' => $settingsData['currency'] ?? 'USD',
                'distance_unit' => $settingsData['distance_unit'] ?? 'km',
                'navigation_app' => $settingsData['navigation_app'] ?? 'google_maps',
                'theme' => $settingsData['theme'] ?? 'light',
            ],
            'privacy' => [
                'location_sharing' => $settingsData['location_sharing'] ?? true,
                'ride_history_visible' => $settingsData['ride_history_visible'] ?? true,
                'profile_visible' => $settingsData['profile_visible'] ?? true,
            ],
            'metadata' => [
                'created_at' => now()->toISOString(),
                'updated_at' => now()->toISOString(),
            ]
        ];

        return $this->saveToCollection('driver_settings', $firebaseUid . '_settings', $structuredSettingsData);
        
    } catch (\Exception $e) {
        Log::error('Failed to save driver settings to Firestore', [
            'firebase_uid' => $firebaseUid,
            'error' => $e->getMessage()
        ]);

        return [
            'success' => false,
            'message' => 'Failed to save driver settings: ' . $e->getMessage()
        ];
    }
}


/**
 * Log driver activity to Firestore
 */
public function logDriverActivity(string $firebaseUid, array $activityData): array
{
    return $this->logActivity('driver', $firebaseUid, $activityData);
}

/**
 * Get driver activities from Firestore
 */
public function getDriverActivities(string $firebaseUid, int $limit = 50): array
{
    if (!$this->isEnabled || !$this->firestoreClient) {
        return [
            'success' => false,
            'message' => 'Firestore is not available'
        ];
    }

    try {
        $collection = 'driver_activities';
        
        $result = $this->queryCollection($collection, [
            ['field' => 'entity_id', 'operator' => '==', 'value' => $firebaseUid]
        ], $limit, 'timestamp', 'desc');

        if ($result['success']) {
            return [
                'success' => true,
                'activities' => $result['documents'],
                'count' => $result['count']
            ];
        } else {
            return $result;
        }
        
    } catch (\Exception $e) {
        Log::error('Error fetching driver activities: ' . $e->getMessage(), [
            'firebase_uid' => $firebaseUid,
            'limit' => $limit,
            'trace' => $e->getTraceAsString()
        ]);
        
        return [
            'success' => false,
            'message' => 'Failed to fetch driver activities: ' . $e->getMessage(),
            'error_code' => 'DRIVER_ACTIVITIES_FETCH_ERROR'
        ];
    }
}
}