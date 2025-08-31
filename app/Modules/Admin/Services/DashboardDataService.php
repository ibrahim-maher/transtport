<?php
// app/Modules/Admin/Services/DashboardDataService.php

namespace App\Modules\Admin\Services;

use Illuminate\Support\Facades\Log;

class DashboardDataService
{
    /**
     * Get comprehensive dashboard data (fake data for now)
     */
    public function getDashboardData(): array
    {
        Log::debug('DashboardDataService: Generating fake dashboard data');
        
        // Generate fake data that matches the dashboard image
        $data = [
            'banner_stats' => [
                'total_banner' => 45,
                'total_state' => 13105,
                'total_transporter' => 13105
            ],
            'user_stats' => [
                'total_lorry_owner' => 5856,
                'total_faq' => 10,
                'total_lorry' => 10
            ],
            'load_stats' => [
                'pages' => 10,
                'total_pending_load' => 10,
                'total_accepted_load' => 10
            ],
            'operation_stats' => [
                'total_pick_up_load' => 10,
                'total_completed_load' => 10,
                'total_cancelled_load' => 10
            ],
            'financial_stats' => [
                'total_sales' => 1000,
                'total_earning' => 100,
                'total_pending_payout' => 10,
                'total_completed_payout' => 0.0
            ],
            'system_health' => [
                'server_uptime' => '99.9%',
                'database_status' => 'healthy',
                'cache_status' => 'active',
                'firebase_status' => 'connected'
            ],
            'recent_activities' => $this->getRecentActivities(),
            'monthly_revenue' => $this->getMonthlyRevenue(),
            'user_growth' => $this->getUserGrowth(),
            'last_updated' => now()->format('Y-m-d H:i:s')
        ];
        
        Log::debug('DashboardDataService: Fake data generated successfully');
        return $data;
    }
    
    /**
     * Get recent activities (fake data)
     */
    private function getRecentActivities(): array
    {
        return [
            [
                'id' => 1,
                'type' => 'user_registration',
                'message' => 'New user registered: Ahmed Hassan',
                'time' => now()->subMinutes(5)->format('H:i'),
                'icon' => 'fas fa-user-plus',
                'color' => 'success'
            ],
            [
                'id' => 2,
                'type' => 'load_accepted',
                'message' => 'Load accepted by driver: Mohamed Ali',
                'time' => now()->subMinutes(15)->format('H:i'),
                'icon' => 'fas fa-check-circle',
                'color' => 'primary'
            ],
            [
                'id' => 3,
                'type' => 'payment_completed',
                'message' => 'Payment completed: $250',
                'time' => now()->subMinutes(30)->format('H:i'),
                'icon' => 'fas fa-dollar-sign',
                'color' => 'success'
            ],
            [
                'id' => 4,
                'type' => 'complaint',
                'message' => 'New complaint submitted',
                'time' => now()->subHour()->format('H:i'),
                'icon' => 'fas fa-exclamation-triangle',
                'color' => 'warning'
            ],
            [
                'id' => 5,
                'type' => 'system_update',
                'message' => 'System maintenance completed',
                'time' => now()->subHours(2)->format('H:i'),
                'icon' => 'fas fa-cogs',
                'color' => 'info'
            ]
        ];
    }
    
    /**
     * Get monthly revenue data (fake data)
     */
    private function getMonthlyRevenue(): array
    {
        return [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'data' => [850, 920, 1100, 980, 1250, 1180, 1350, 1420, 1100, 1300, 1250, 1400],
            'growth' => 12.5
        ];
    }
    
    /**
     * Get user growth data (fake data)
     */
    private function getUserGrowth(): array
    {
        return [
            'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            'users' => [120, 145, 162, 180],
            'drivers' => [45, 52, 58, 65],
            'loads' => [89, 105, 118, 135]
        ];
    }
    
    /**
     * Get real-time statistics (fake data)
     */
    public function getRealTimeStats(): array
    {
        return [
            'online_users' => rand(80, 120),
            'active_drivers' => rand(25, 45),
            'pending_loads' => rand(5, 15),
            'completed_today' => rand(20, 35)
        ];
    }
}