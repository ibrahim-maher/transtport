<?php
// app/Modules/Admin/Controllers/AdminController.php - UPDATED VERSION

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Services\AdminService;
use App\Modules\Admin\Services\DashboardDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    protected $adminService;
    protected $dashboardDataService;

    public function __construct(AdminService $adminService, DashboardDataService $dashboardDataService)
    {
        $this->adminService = $adminService;
        $this->dashboardDataService = $dashboardDataService;
        Log::debug('AdminController initialized with comprehensive services');
    }

    /**
     * Show comprehensive admin dashboard
     */
    public function dashboard(Request $request)
    {
        Log::debug('AdminController: Loading comprehensive admin dashboard');
        
        try {
            $user = $request->session()->get('firebase_user');
            
            // Get comprehensive dashboard data (fake data for now)
            $dashboardData = $this->dashboardDataService->getDashboardData();
            
            // Get system information
            $systemInfo = $this->adminService->getSystemInfo();
            
            // Get real-time stats
            $realTimeStats = $this->dashboardDataService->getRealTimeStats();
            
            Log::info('AdminController: Comprehensive dashboard loaded successfully', [
                'user' => $user['email'] ?? 'Unknown',
                'data_points' => count($dashboardData),
                'real_time_stats' => $realTimeStats
            ]);
            
            return view('admin::dashboard', compact(
                'user', 
                'dashboardData', 
                'systemInfo', 
                'realTimeStats'
            ));
            
        } catch (\Exception $e) {
            Log::error('AdminController: Failed to load dashboard', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Failed to load dashboard: ' . $e->getMessage());
        }
    }

    /**
     * Show users management page
     */
    public function users(Request $request)
    {
        Log::debug('AdminController: Loading users management page');
        
        $perPage = $request->get('per_page', 15);
        $result = $this->adminService->getUserList($perPage);
        
        if (!$result['success']) {
            Log::error('AdminController: Failed to load users', ['message' => $result['message']]);
            return back()->with('error', $result['message']);
        }
        
        return view('admin::users', [
            'users' => $result['users']
        ]);
    }

    /**
     * Show system information page
     */
    public function systemInfo()
    {
        Log::debug('AdminController: Loading system info page');
        
        $systemInfo = $this->adminService->getSystemInfo();
        $firebaseStatus = $this->adminService->getFirebaseStatus();
        
        return view('admin::system-info', compact('systemInfo', 'firebaseStatus'));
    }

    /**
     * API endpoint for Firebase status check
     */
    public function checkFirebaseStatus()
    {
        Log::debug('AdminController: API Firebase status check');
        
        $status = $this->adminService->getFirebaseStatus();
        
        return response()->json($status, $status['success'] ? 200 : 500);
    }
    
    /**
     * API endpoint for dashboard stats refresh
     */
    public function getDashboardStats()
    {
        Log::debug('AdminController: API dashboard stats refresh request');
        
        try {
            $dashboardData = $this->dashboardDataService->getDashboardData();
            $realTimeStats = $this->dashboardDataService->getRealTimeStats();
            
            return response()->json([
                'success' => true,
                'data' => $dashboardData,
                'real_time' => $realTimeStats,
                'timestamp' => now()->toIso8601String()
            ]);
            
        } catch (\Exception $e) {
            Log::error('AdminController: Failed to refresh dashboard stats', [
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to refresh dashboard stats',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API endpoint for real-time data updates
     */
    public function getRealTimeData()
    {
        Log::debug('AdminController: API real-time data request');
        
        try {
            $realTimeStats = $this->dashboardDataService->getRealTimeStats();
            
            return response()->json([
                'success' => true,
                'data' => $realTimeStats,
                'timestamp' => now()->toIso8601String()
            ]);
            
        } catch (\Exception $e) {
            Log::error('AdminController: Failed to get real-time data', [
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to get real-time data'
            ], 500);
        }
    }
    
    /**
     * API endpoint to simulate data changes (for testing)
     */
    public function simulateDataChange(Request $request)
    {
        if (!config('app.debug')) {
            return response()->json(['error' => 'Only available in debug mode'], 403);
        }
        
        Log::debug('AdminController: Simulating data change for testing');
        
        $type = $request->get('type', 'random');
        
        // Generate simulated changes based on type
        $simulatedData = match($type) {
            'increase' => $this->generateIncreasedData(),
            'decrease' => $this->generateDecreasedData(),
            'mixed' => $this->generateMixedData(),
            default => $this->generateRandomData()
        };
        
        return response()->json([
            'success' => true,
            'message' => 'Data simulation completed',
            'type' => $type,
            'data' => $simulatedData,
            'timestamp' => now()->toIso8601String()
        ]);
    }
    
    /**
     * Generate random data for testing
     */
    private function generateRandomData(): array
    {
        return [
            'total_users' => rand(5800, 5900),
            'online_users' => rand(80, 120),
            'total_loads' => rand(95, 115),
            'completed_today' => rand(20, 35),
            'revenue_today' => rand(800, 1200)
        ];
    }
    
    /**
     * Generate increased data for testing
     */
    private function generateIncreasedData(): array
    {
        return [
            'total_users' => 5856 + rand(1, 50),
            'online_users' => 100 + rand(10, 30),
            'total_loads' => 10 + rand(5, 15),
            'completed_today' => 25 + rand(5, 15),
            'revenue_today' => 1000 + rand(100, 300)
        ];
    }
    
    /**
     * Generate decreased data for testing
     */
    private function generateDecreasedData(): array
    {
        return [
            'total_users' => max(5800, 5856 - rand(1, 30)),
            'online_users' => max(50, 100 - rand(10, 25)),
            'total_loads' => max(5, 10 - rand(1, 3)),
            'completed_today' => max(10, 25 - rand(5, 10)),
            'revenue_today' => max(500, 1000 - rand(50, 200))
        ];
    }
    
    /**
     * Generate mixed data for testing
     */
    private function generateMixedData(): array
    {
        return [
            'total_users' => 5856 + rand(-20, 20),
            'online_users' => 100 + rand(-30, 30),
            'total_loads' => 10 + rand(-3, 8),
            'completed_today' => 25 + rand(-10, 10),
            'revenue_today' => 1000 + rand(-200, 300)
        ];
    }
}
