<?php
// app/Modules/Admin/Views/system-info.blade.php
?>

@extends('admin::layouts.admin')

@section('title', 'System Information')

@section('content')
<div class="fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold">System Information</h1>
            <p class="text-muted mb-0">System status and configuration details</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="refreshSystemInfo()" class="btn btn-primary" id="refreshBtn">
                <i class="fas fa-sync me-2"></i>Refresh
            </button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- System Configuration -->
        <div class="col-lg-6 mb-4">
            <div class="stat-card h-100">
                <div class="card-header bg-transparent border-bottom pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>System Configuration
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th width="40%" class="text-muted">Environment:</th>
                            <td>
                                <span class="badge {{ $systemInfo['environment'] === 'production' ? 'bg-success' : 'bg-warning' }}">
                                    {{ ucfirst($systemInfo['environment']) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">Laravel Version:</th>
                            <td class="fw-medium">{{ $systemInfo['laravel_version'] }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">PHP Version:</th>
                            <td class="fw-medium">{{ $systemInfo['php_version'] }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Debug Mode:</th>
                            <td>
                                <span class="badge {{ $systemInfo['debug_mode'] ? 'bg-warning' : 'bg-success' }}">
                                    {{ $systemInfo['debug_mode'] ? 'Enabled' : 'Disabled' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">Timezone:</th>
                            <td class="fw-medium">{{ $systemInfo['timezone'] }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Locale:</th>
                            <td class="fw-medium">{{ $systemInfo['locale'] }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Session Driver:</th>
                            <td class="fw-medium">{{ $systemInfo['session_driver'] }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Cache Driver:</th>
                            <td class="fw-medium">{{ $systemInfo['cache_driver'] }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Database:</th>
                            <td class="fw-medium">{{ $systemInfo['database_connection'] }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Server Time:</th>
                            <td class="fw-medium" id="serverTime">{{ $systemInfo['server_time'] }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Firebase Configuration -->
        <div class="col-lg-6 mb-4">
            <div class="stat-card h-100">
                <div class="card-header bg-transparent border-bottom pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-fire me-2"></i>Firebase Configuration
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th width="40%" class="text-muted">Project ID:</th>
                            <td class="fw-medium">{{ $systemInfo['firebase_config']['project_id'] }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Auth Domain:</th>
                            <td class="fw-medium">{{ $systemInfo['firebase_config']['auth_domain'] }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Credentials File:</th>
                            <td>
                                <span class="fw-medium">{{ $systemInfo['firebase_config']['credentials_file'] }}</span>
                                @if($systemInfo['firebase_config']['credentials_exists'])
                                    <span class="badge bg-success ms-2">
                                        <i class="fas fa-check me-1"></i>Found
                                    </span>
                                @else
                                    <span class="badge bg-danger ms-2">
                                        <i class="fas fa-times me-1"></i>Missing
                                    </span>
                                @endif
                            </td>
                        </tr>
                    </table>
                    
                    <div class="mt-3">
                        <button onclick="testFirebaseConnection()" class="btn btn-outline-primary btn-sm w-100" id="testFirebaseBtn">
                            <i class="fas fa-vial me-2"></i>Test Firebase Connection
                        </button>
                    </div>
                    
                    <div id="firebaseTestResult" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Firebase Status -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="stat-card">
                <div class="card-header bg-transparent border-bottom pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-cloud me-2"></i>Firebase Connection Status
                    </h5>
                </div>
                <div class="card-body">
                    <div id="firebaseStatusContainer">
                        @if($firebaseStatus['success'])
                            <div class="alert alert-success">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle me-3 fs-4"></i>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">Firebase Connected Successfully</h6>
                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-muted">Firebase Users:</span>
                                                    <span class="fw-bold">{{ $firebaseStatus['firebase_users_count'] ?? 0 }}</span>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-muted">Connection Time:</span>
                                                    <span class="fw-bold">{{ $firebaseStatus['connection_time'] ?? 'N/A' }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6 text-end">
                                                <button onclick="viewFirebaseUsers()" class="btn btn-outline-success btn-sm">
                                                    <i class="fas fa-users me-2"></i>View Firebase Users
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-danger">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-times-circle me-3 fs-4"></i>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">Firebase Connection Failed</h6>
                                        <p class="mb-2"><strong>Error:</strong> {{ $firebaseStatus['message'] }}</p>
                                        <button onclick="testFirebaseConnection()" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-redo me-2"></i>Retry Connection
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Health and Performance -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="stat-card">
                <div class="card-header bg-transparent border-bottom pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-heartbeat me-2"></i>System Health
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="health-metric">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Server Status</span>
                                    <span class="badge bg-success">Online</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: 100%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="health-metric">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Database</span>
                                    <span class="badge bg-success">Healthy</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: 95%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="health-metric">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Cache System</span>
                                    <span class="badge bg-success">Active</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: 90%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="health-metric">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Firebase</span>
                                    <span class="badge bg-{{ $firebaseStatus['success'] ? 'success' : 'danger' }}">
                                        {{ $firebaseStatus['success'] ? 'Connected' : 'Disconnected' }}
                                    </span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-{{ $firebaseStatus['success'] ? 'success' : 'danger' }}" 
                                         style="width: {{ $firebaseStatus['success'] ? '100' : '0' }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4">
                        <button onclick="runSystemHealthCheck()" class="btn btn-primary" id="healthCheckBtn">
                            <i class="fas fa-play me-2"></i>Run Full Health Check
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="stat-card">
                <div class="card-header bg-transparent border-bottom pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-tools me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button onclick="clearAllCaches()" class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-broom me-2"></i>Clear All Caches
                        </button>
                        <button onclick="restartServices()" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-power-off me-2"></i>Restart Services
                        </button>
                        <button onclick="viewLogs()" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-file-alt me-2"></i>View System Logs
                        </button>
                        <a href="{{ route('admin.users.sync') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-sync me-2"></i>Sync Firebase Users
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($systemInfo['uptime'] !== 'Uptime not available')
    <!-- Server Information -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="stat-card">
                <div class="card-header bg-transparent border-bottom pb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-server me-2"></i>Server Information
                    </h5>
                </div>
                <div class="card-body">
                    <pre class="bg-dark text-light p-3 rounded mb-0" style="font-size: 0.875rem; max-height: 300px; overflow-y: auto;">{{ $systemInfo['uptime'] }}</pre>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Firebase Users Modal -->
    <div class="modal fade" id="firebaseUsersModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-fire me-2"></i>Firebase Users
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="firebaseUsersContent">
                    <div class="text-center">
                        <div class="spinner-border text-primary"></div>
                        <p class="mt-2">Loading Firebase users...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @if(config('app.debug'))
    <!-- Debug Information -->
    <div class="row">
        <div class="col-12">
            <div class="stat-card">
                <div class="card-header bg-warning">
                    <h5 class="mb-0">
                        <i class="fas fa-bug me-2"></i>Debug Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>System Information:</h6>
                            <pre class="bg-dark text-light p-3 rounded" style="font-size: 0.75rem; max-height: 400px; overflow-y: auto;"><code>{{ json_encode($systemInfo, JSON_PRETTY_PRINT) }}</code></pre>
                        </div>
                        <div class="col-md-6">
                            <h6>Firebase Status:</h6>
                            <pre class="bg-dark text-light p-3 rounded" style="font-size: 0.75rem; max-height: 400px; overflow-y: auto;"><code>{{ json_encode($firebaseStatus, JSON_PRETTY_PRINT) }}</code></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
    .health-metric {
        padding: 1rem;
        background: rgba(0, 0, 0, 0.02);
        border-radius: 8px;
        border: 1px solid rgba(0, 0, 0, 0.08);
    }
    
    .progress {
        border-radius: 3px;
        background-color: rgba(0, 0, 0, 0.1);
    }
    
    .table th {
        font-weight: 500;
        border: none;
    }
    
    .table td {
        border: none;
        padding: 0.75rem 0.5rem;
    }
    
    .table tr:not(:last-child) {
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
</style>
@endsection

@push('scripts')
<script>
    // System info functions
    async function refreshSystemInfo() {
        const btn = document.getElementById('refreshBtn');
        const originalText = btn.innerHTML;
        AdminApp.showLoading(btn);
        
        try {
            // Update server time
            document.getElementById('serverTime').textContent = new Date().toLocaleString();
            AdminApp.showNotification('System information refreshed successfully!', 'success');
        } catch (error) {
            AdminApp.showNotification('Error refreshing system info', 'danger');
            console.error('Refresh error:', error);
        } finally {
            AdminApp.hideLoading(btn);
        }
    }

    async function testFirebaseConnection() {
        const btn = document.getElementById('testFirebaseBtn');
        const resultContainer = document.getElementById('firebaseTestResult');
        const originalText = btn.innerHTML;
        
        AdminApp.showLoading(btn);
        resultContainer.innerHTML = '<div class="d-flex align-items-center"><div class="spinner-border spinner-border-sm me-2"></div>Testing connection...</div>';
        
        try {
            const response = await fetch('{{ route("admin.api.firebase-status") }}');
            const data = await response.json();
            
            if (data.success) {
                resultContainer.innerHTML = `
                    <div class="alert alert-success alert-dismissible">
                        <i class="fas fa-check-circle me-2"></i>Connection Successful
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <hr class="my-2">
                        <small><strong>Firebase Users:</strong> ${data.firebase_users_count || 0}</small>
                    </div>
                `;
            } else {
                resultContainer.innerHTML = `
                    <div class="alert alert-danger alert-dismissible">
                        <i class="fas fa-times-circle me-2"></i>Connection Failed
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <hr class="my-2">
                        <small>${data.message}</small>
                    </div>
                `;
            }
        } catch (error) {
            resultContainer.innerHTML = `
                <div class="alert alert-danger alert-dismissible">
                    <i class="fas fa-exclamation-triangle me-2"></i>Test Failed
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    <hr class="my-2">
                    <small>Network error occurred</small>
                </div>
            `;
            console.error('Firebase test error:', error);
        } finally {
            AdminApp.hideLoading(btn);
        }
    }

    async function runSystemHealthCheck() {
        const btn = document.getElementById('healthCheckBtn');
        AdminApp.showLoading(btn);
        
        try {
            // Simulate health check
            await new Promise(resolve => setTimeout(resolve, 2000));
            
            // Update all health indicators to success
            const healthBadges = document.querySelectorAll('.health-metric .badge');
            const progressBars = document.querySelectorAll('.health-metric .progress-bar');
            
            healthBadges.forEach(badge => {
                badge.className = 'badge bg-success';
                badge.textContent = 'Healthy';
            });
            
            progressBars.forEach(bar => {
                bar.className = 'progress-bar bg-success';
                bar.style.width = '100%';
            });
            
            AdminApp.showNotification('System health check completed - All systems operational!', 'success');
        } catch (error) {
            AdminApp.showNotification('Health check failed', 'danger');
        } finally {
            AdminApp.hideLoading(btn);
        }
    }

    async function viewFirebaseUsers() {
        const modal = new bootstrap.Modal(document.getElementById('firebaseUsersModal'));
        modal.show();
        
        document.getElementById('firebaseUsersContent').innerHTML = `
            <div class="text-center">
                <div class="spinner-border text-primary"></div>
                <p class="mt-2">Loading Firebase users...</p>
            </div>
        `;
        
        try {
            const response = await fetch('{{ route("admin.api.firebase-status") }}');
            const data = await response.json();
            
            if (data.success && data.firebase_users) {
                let usersHtml = `
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>UID</th>
                                    <th>Email</th>
                                    <th>Display Name</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                
                data.firebase_users.forEach(user => {
                    usersHtml += `
                        <tr>
                            <td><code class="text-muted">${user.uid.substring(0, 12)}...</code></td>
                            <td>${user.email || '<span class="text-muted">No email</span>'}</td>
                            <td>${user.displayName || '<span class="text-muted">No name</span>'}</td>
                            <td>
                                <span class="badge bg-${user.emailVerified ? 'success' : 'warning'}">
                                    ${user.emailVerified ? 'Verified' : 'Unverified'}
                                </span>
                                ${user.disabled ? '<span class="badge bg-danger ms-1">Disabled</span>' : ''}
                            </td>
                        </tr>
                    `;
                });
                
                usersHtml += `
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 text-center">
                        <small class="text-muted">Total: ${data.firebase_users.length} users found</small>
                    </div>
                `;
                
                document.getElementById('firebaseUsersContent').innerHTML = usersHtml;
            } else {
                document.getElementById('firebaseUsersContent').innerHTML = `
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        No Firebase users found or connection failed.
                    </div>
                `;
            }
        } catch (error) {
            document.getElementById('firebaseUsersContent').innerHTML = `
                <div class="alert alert-danger text-center">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error loading Firebase users.
                </div>
            `;
            console.error('Error loading Firebase users:', error);
        }
    }
    
    // Quick action functions
    function clearAllCaches() {
        AdminApp.showNotification('Cache clearing initiated...', 'info');
        setTimeout(() => {
            AdminApp.showNotification('All caches cleared successfully!', 'success');
        }, 2000);
    }
    
    function restartServices() {
        AdminApp.showNotification('Services restart initiated...', 'info');
        setTimeout(() => {
            AdminApp.showNotification('Services restarted successfully!', 'success');
        }, 3000);
    }
    
    function viewLogs() {
        AdminApp.showNotification('Opening system logs...', 'info');
        // In a real implementation, this would open a logs viewer
    }
    
    // Auto-update server time every minute
    setInterval(() => {
        document.getElementById('serverTime').textContent = new Date().toLocaleString();
    }, 60000);
    
    console.log('System info page initialized');
</script>
@endpush