<?php
// ===========================================
// config/firebase.php
// ===========================================
return [
'enabled' => env('FIREBASE_ENABLED', false),
    'project_id' => env('FIREBASE_PROJECT_ID'),
    'database_url' => env('FIREBASE_DATABASE_URL'),
    'storage_bucket' => env('FIREBASE_STORAGE_BUCKET'),

    'credentials' => [
        'type' => env('FIREBASE_TYPE', 'service_account'),
        'project_id' => env('FIREBASE_PROJECT_ID'),
        'private_key_id' => env('FIREBASE_PRIVATE_KEY_ID'),
        'private_key' => env('FIREBASE_PRIVATE_KEY'),
        'client_email' => env('FIREBASE_CLIENT_EMAIL'),
        'client_id' => env('FIREBASE_CLIENT_ID'),
    ],

    'collections' => [
        'drivers' => 'drivers',
        'vehicles' => 'vehicles',
        'driver_settings' => 'driver_settings',
        'driver_activities' => 'driver_activities',
        'rides' => 'rides',
        'passengers' => 'passengers',
        'payments' => 'payments',
        'notifications' => 'notifications',
    ],
    /*
    |--------------------------------------------------------------------------
    | Firebase Services Configuration
    |--------------------------------------------------------------------------
    */
    
    'services' => [
        'auth' => true,
        'firestore' => true,
        'realtime_database' => true,
        'storage' => true,
        'messaging' => false,
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Sync Configuration
    |--------------------------------------------------------------------------
    */
    
    'sync' => [
        'auto_sync' => env('FIREBASE_AUTO_SYNC', true),
        'sync_on_create' => env('FIREBASE_SYNC_ON_CREATE', true),
        'sync_on_update' => env('FIREBASE_SYNC_ON_UPDATE', true),
        'sync_on_delete' => env('FIREBASE_SYNC_ON_DELETE', true),
        'batch_size' => env('FIREBASE_BATCH_SIZE', 100),
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Error Handling
    |--------------------------------------------------------------------------
    */
    
    'error_handling' => [
        'continue_on_firebase_error' => true,
        'log_firebase_errors' => true,
        'retry_failed_operations' => false,
        'max_retries' => 3,
    ],
];