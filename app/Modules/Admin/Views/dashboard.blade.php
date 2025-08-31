<?php
// app/Modules/Admin/Views/dashboard.blade.php - Complete Updated Version
?>

@extends('admin::layouts.admin')

@section('title', 'Dashboard - Getly Transport Management')

@section('content')
<div class="min-h-screen bg-gray-50 animate-fade-in">
    <!-- Welcome Header -->
    <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    <span class="text-blue-600">Welcome back,</span> 
                    <span class="text-orange-500">Admin</span>
                </h1>
                <p class="text-gray-600">Here's what's happening with your Getly transport business today.</p>
            </div>
            <div class="flex items-center space-x-3 mt-4 sm:mt-0">
                <div class="bg-blue-50 px-3 py-1 rounded-full">
                    <span class="text-blue-700 text-sm font-medium" id="currentDate"></span>
                </div>
                <div class="bg-green-50 px-3 py-1 rounded-full">
                    <span class="text-green-700 text-sm font-medium" id="currentTime"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid - First Row (Primary Metrics) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <!-- Total Banner -->
        <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-1">45</h3>
                    <p class="text-gray-600 text-sm font-medium">Total Banner</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-arrow-up text-green-500 text-xs mr-1"></i>
                        <span class="text-green-500 text-xs font-medium">+12% from last month</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-flag text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>
        
        <!-- Total State -->
        <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in border-l-4 border-blue-500" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-1">13,105</h3>
                    <p class="text-gray-600 text-sm font-medium">Total State</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-arrow-up text-green-500 text-xs mr-1"></i>
                        <span class="text-green-500 text-xs font-medium">+8% from last month</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-map-marker-alt text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Transporter -->
        <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in border-l-4 border-blue-500" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-1">13,105</h3>
                    <p class="text-gray-600 text-sm font-medium">Total Transporter</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-arrow-up text-green-500 text-xs mr-1"></i>
                        <span class="text-green-500 text-xs font-medium">+15% from last month</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-building text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Grid - Second Row (User Metrics) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <!-- Total Lorry Owner -->
        <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in border-l-4 border-orange-500" style="animation-delay: 0.3s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-1">5,856</h3>
                    <p class="text-gray-600 text-sm font-medium">Total Lorry Owner</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-arrow-up text-green-500 text-xs mr-1"></i>
                        <span class="text-green-500 text-xs font-medium">+23% from last month</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-users text-2xl text-orange-600"></i>
                </div>
            </div>
        </div>
        
        <!-- Total FAQ -->
        <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in border-l-4 border-purple-500" style="animation-delay: 0.4s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-1">10</h3>
                    <p class="text-gray-600 text-sm font-medium">Total FAQ</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-minus text-gray-500 text-xs mr-1"></i>
                        <span class="text-gray-500 text-xs font-medium">No change</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-question-circle text-2xl text-purple-600"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Lorry -->
        <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in border-l-4 border-green-500" style="animation-delay: 0.5s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-1">10</h3>
                    <p class="text-gray-600 text-sm font-medium">Total Lorry</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-arrow-down text-red-500 text-xs mr-1"></i>
                        <span class="text-red-500 text-xs font-medium">-5% from last month</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-truck text-2xl text-green-600"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Grid - Third Row (Operations) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <!-- Pages -->
        <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in border-l-4 border-indigo-500" style="animation-delay: 0.6s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-1">10</h3>
                    <p class="text-gray-600 text-sm font-medium">Pages</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-plus text-blue-500 text-xs mr-1"></i>
                        <span class="text-blue-500 text-xs font-medium">2 new this week</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-file-alt text-2xl text-indigo-600"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Pending Load -->
        <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in border-l-4 border-yellow-500" style="animation-delay: 0.7s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-1">10</h3>
                    <p class="text-gray-600 text-sm font-medium">Total Pending Load</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-clock text-yellow-500 text-xs mr-1"></i>
                        <span class="text-yellow-500 text-xs font-medium">Awaiting dispatch</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-yellow-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-clock text-2xl text-yellow-600"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Accepted Load -->
        <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in border-l-4 border-green-500" style="animation-delay: 0.8s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-1">10</h3>
                    <p class="text-gray-600 text-sm font-medium">Total Accepted Load</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-check text-green-500 text-xs mr-1"></i>
                        <span class="text-green-500 text-xs font-medium">Ready for pickup</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-check text-2xl text-green-600"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Grid - Fourth Row (Load Status) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <!-- Total Pick Up Load -->
        <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in border-l-4 border-blue-500" style="animation-delay: 0.9s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-1">10</h3>
                    <p class="text-gray-600 text-sm font-medium">Total Pick Up Load</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-hand-paper text-blue-500 text-xs mr-1"></i>
                        <span class="text-blue-500 text-xs font-medium">In progress</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-hand-paper text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Completed Load -->
        <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in border-l-4 border-green-500" style="animation-delay: 1.0s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-1">10</h3>
                    <p class="text-gray-600 text-sm font-medium">Total Completed Load</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-check-double text-green-500 text-xs mr-1"></i>
                        <span class="text-green-500 text-xs font-medium">Successfully delivered</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-check-double text-2xl text-green-600"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Cancelled Load -->
        <div class="bg-white rounded-2xl shadow-lg p-6 transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in border-l-4 border-red-500" style="animation-delay: 1.1s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-1">10</h3>
                    <p class="text-gray-600 text-sm font-medium">Total Cancelled Load</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-times text-red-500 text-xs mr-1"></i>
                        <span class="text-red-500 text-xs font-medium">Requires attention</span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-red-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-times text-2xl text-red-600"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Grid - Fifth Row (Financial) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Sales -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl shadow-lg p-6 text-white transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in" style="animation-delay: 1.2s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold mb-1">1000$</h3>
                    <p class="text-green-100 text-sm font-medium">Total Sales</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-xl text-white"></i>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-green-400/30">
                <div class="flex items-center">
                    <i class="fas fa-arrow-up text-xs mr-1"></i>
                    <span class="text-xs font-medium">+18% this month</span>
                </div>
            </div>
        </div>
        
        <!-- Total Earning -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl shadow-lg p-6 text-white transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in" style="animation-delay: 1.3s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold mb-1">100$</h3>
                    <p class="text-blue-100 text-sm font-medium">Total Earning</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-line text-xl text-white"></i>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-blue-400/30">
                <div class="flex items-center">
                    <i class="fas fa-arrow-up text-xs mr-1"></i>
                    <span class="text-xs font-medium">+12% this month</span>
                </div>
            </div>
        </div>
        
        <!-- Total Pending Payout -->
        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl shadow-lg p-6 text-white transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in" style="animation-delay: 1.4s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold mb-1">10$</h3>
                    <p class="text-yellow-100 text-sm font-medium">Pending Payout</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-hourglass-half text-xl text-white"></i>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-yellow-400/30">
                <div class="flex items-center">
                    <i class="fas fa-clock text-xs mr-1"></i>
                    <span class="text-xs font-medium">Processing...</span>
                </div>
            </div>
        </div>
        
        <!-- Total Completed Payout -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl shadow-lg p-6 text-white transform transition-all duration-300 hover:scale-105 hover:shadow-xl animate-scale-in" style="animation-delay: 1.5s">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold mb-1">0.0$</h3>
                    <p class="text-purple-100 text-sm font-medium">Completed Payout</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-xl text-white"></i>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-purple-400/30">
                <div class="flex items-center">
                    <i class="fas fa-check text-xs mr-1"></i>
                    <span class="text-xs font-medium">All cleared</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content Area - Charts and Activity -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
        <!-- Revenue Chart -->
        <div class="xl:col-span-2 bg-white rounded-2xl shadow-lg p-6 animate-slide-up" style="animation-delay: 1.6s">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Revenue Overview</h3>
                    <p class="text-gray-600 text-sm mt-1">Monthly revenue trends and projections</p>
                </div>
                <div class="flex items-center space-x-2">
                    <button class="px-3 py-1 text-xs font-medium text-blue-600 bg-blue-50 rounded-full hover:bg-blue-100 transition-colors duration-200">
                        6M
                    </button>
                    <button class="px-3 py-1 text-xs font-medium text-gray-600 bg-gray-50 rounded-full hover:bg-gray-100 transition-colors duration-200">
                        1Y
                    </button>
                </div>
            </div>
            <div class="relative h-80">
                <canvas id="revenueChart" class="w-full h-full"></canvas>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="bg-white rounded-2xl shadow-lg p-6 animate-slide-up" style="animation-delay: 1.7s">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Recent Activity</h3>
                    <p class="text-gray-600 text-sm mt-1">Latest system updates</p>
                </div>
                <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    View All
                </button>
            </div>
            
            <div class="space-y-4 max-h-80 overflow-y-auto">
                <div class="flex items-center space-x-3 p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors duration-200">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-sm text-green-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">New user registered</p>
                        <p class="text-xs text-gray-500">Ahmed joined the platform</p>
                        <p class="text-xs text-green-600 font-medium">2 minutes ago</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors duration-200">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-truck text-sm text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">Trip completed</p>
                        <p class="text-xs text-gray-500">Cairo to Alexandria route</p>
                        <p class="text-xs text-blue-600 font-medium">5 minutes ago</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3 p-3 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors duration-200">
                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-sm text-yellow-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">System maintenance</p>
                        <p class="text-xs text-gray-500">Database optimization completed</p>
                        <p class="text-xs text-yellow-600 font-medium">10 minutes ago</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3 p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors duration-200">
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-bell text-sm text-purple-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">Notification sent</p>
                        <p class="text-xs text-gray-500">Weekly report to all drivers</p>
                        <p class="text-xs text-purple-600 font-medium">15 minutes ago</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3 p-3 bg-red-50 rounded-lg hover:bg-red-100 transition-colors duration-200">
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-times text-sm text-red-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">Trip cancelled</p>
                        <p class="text-xs text-gray-500">Customer requested cancellation</p>
                        <p class="text-xs text-red-600 font-medium">20 minutes ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions Panel -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 animate-slide-up" style="animation-delay: 1.8s">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <button onclick="refreshDashboard()" 
                    class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-6 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-lg flex items-center justify-center space-x-3"
                    id="refreshBtn">
                <i class="fas fa-sync text-lg"></i>
                <span>Refresh Data</span>
            </button>
            
            <button onclick="exportReport()" 
                    class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-6 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-lg flex items-center justify-center space-x-3">
                <i class="fas fa-download text-lg"></i>
                <span>Export Report</span>
            </button>
            
            <button onclick="syncFirebase()" 
                    class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white px-6 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-lg flex items-center justify-center space-x-3"
                    id="syncBtn">
                <i class="fas fa-cloud-upload-alt text-lg"></i>
                <span>Sync Firebase</span>
            </button>
            
            <button onclick="viewSystemInfo()" 
                    class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-4 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-lg flex items-center justify-center space-x-3">
                <i class="fas fa-cog text-lg"></i>
                <span>System Info</span>
            </button>
        </div>
    </div>
    
    <!-- System Status Panel -->
    <div class="bg-white rounded-2xl shadow-lg p-6 animate-slide-up" style="animation-delay: 1.9s">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-bold text-gray-900">System Health Status</h3>
                <p class="text-gray-600 text-sm mt-1">All systems are operational</p>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                <span class="text-green-600 text-sm font-medium">All Systems Operational</span>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="text-center p-4 bg-green-50 rounded-xl">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-server text-green-600"></i>
                </div>
                <h4 class="font-semibold text-gray-900 text-sm">Server</h4>
                <p class="text-green-600 text-xs">Online</p>
            </div>
            
            <div class="text-center p-4 bg-blue-50 rounded-xl">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-database text-blue-600"></i>
                </div>
                <h4 class="font-semibold text-gray-900 text-sm">Database</h4>
                <p class="text-blue-600 text-xs">Connected</p>
            </div>
            
            <div class="text-center p-4 bg-orange-50 rounded-xl">
                <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-fire text-orange-600"></i>
                </div>
                <h4 class="font-semibold text-gray-900 text-sm">Firebase</h4>
                <p class="text-orange-600 text-xs">Connected</p>
            </div>
            
            <div class="text-center p-4 bg-purple-50 rounded-xl">
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-memory text-purple-600"></i>
                </div>
                <h4 class="font-semibold text-gray-900 text-sm">Cache</h4>
                <p class="text-purple-600 text-xs">Active</p>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }
    
    .animate-fade-in {
        animation: fadeIn 0.6s ease-out;
    }
    
    .animate-slide-up {
        animation: slideUp 0.6s ease-out;
    }
    
    .animate-scale-in {
        animation: scaleIn 0.4s ease-out;
    }
    
    /* Custom scrollbar for activity feed */
    .space-y-4::-webkit-scrollbar {
        width: 4px;
    }
    
    .space-y-4::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 2px;
    }
    
    .space-y-4::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 2px;
    }
    
    .space-y-4::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
@endsection

@push('scripts')
<script>
    // Update current date and time
    function updateDateTime() {
        const now = new Date();
        const dateOptions = { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        };
        const timeOptions = { 
            hour: '2-digit', 
            minute: '2-digit',
            hour12: true 
        };
        
        document.getElementById('currentDate').textContent = now.toLocaleDateString('en-US', dateOptions);
        document.getElementById('currentTime').textContent = now.toLocaleTimeString('en-US', timeOptions);
    }
    
    // Initialize chart
    function initializeChart() {
        const ctx = document.getElementById('revenueChart');
        if (!ctx) return;
        
        // Create gradient
        const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.3)');
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0.05)');
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Revenue ($)',
                    data: [1200, 1900, 3000, 5000, 4200, 6300, 7100, 8200, 7800, 9200, 10100, 11500],
                    borderColor: '#3b82f6',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1f2937',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        borderColor: '#3b82f6',
                        borderWidth: 1,
                        cornerRadius: 8,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f3f4f6',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6b7280',
                            callback: function(value) {
                                return ' + value.toLocaleString();
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6b7280'
                        }
                    }
                },
                elements: {
                    point: {
                        hoverBackgroundColor: '#3b82f6'
                    }
                }
            }
        });
    }
    
    // Dashboard functions
    async function refreshDashboard() {
        const btn = document.getElementById('refreshBtn');
        AdminUtils.showLoading(btn);
        
        try {
            // Simulate API call
            await new Promise(resolve => setTimeout(resolve, 2000));
            AdminUtils.showAlert('Dashboard refreshed successfully!', 'success');
            
            // Update stats with animation
            updateStats();
            updateDateTime();
        } catch (error) {
            AdminUtils.showAlert('Error refreshing dashboard', 'error');
        } finally {
            AdminUtils.hideLoading(btn);
        }
    }
    
    async function exportReport() {
        AdminUtils.showAlert('Preparing dashboard report for export...', 'info');
        
        // Simulate export process
        setTimeout(() => {
            AdminUtils.showAlert('Dashboard report exported successfully!', 'success');
            
            // Create and trigger download
            const link = document.createElement('a');
            link.href = 'data:text/plain;charset=utf-8,' + encodeURIComponent('Getly Transport Dashboard Report\n\nGenerated on: ' + new Date().toLocaleString());
            link.download = 'getly-dashboard-report.txt';
            link.click();
        }, 1500);
    }
    
    async function syncFirebase() {
        const btn = document.getElementById('syncBtn');
        if (!confirm('Sync all Firebase data? This may take a few minutes and will update all user statistics.')) {
            return;
        }
        
        AdminUtils.showLoading(btn);
        
        try {
            // Simulate Firebase sync with progress updates
            AdminUtils.showAlert('Starting Firebase sync...', 'info');
            await new Promise(resolve => setTimeout(resolve, 1000));
            
            AdminUtils.showAlert('Syncing user data...', 'info');
            await new Promise(resolve => setTimeout(resolve, 1500));
            
            AdminUtils.showAlert('Syncing trip data...', 'info');
            await new Promise(resolve => setTimeout(resolve, 1000));
            
            AdminUtils.showAlert('Firebase sync completed successfully!', 'success');
            
            // Update some stats to show sync effect
            updateStats();
        } catch (error) {
            AdminUtils.showAlert('Error syncing Firebase data', 'error');
        } finally {
            AdminUtils.hideLoading(btn);
        }
    }
    
    function viewSystemInfo() {
        AdminUtils.showAlert('Redirecting to system information...', 'info');
        setTimeout(() => {
            window.location.href = '/admin/system-info';
        }, 500);
    }
    
    function updateStats() {
        // Animate stat updates
        const statNumbers = document.querySelectorAll('h3');
        
        statNumbers.forEach(stat => {
            if (stat.textContent.match(/^\d+/)) {
                const currentValue = parseInt(stat.textContent.replace(/[,$]/g, ''));
                if (!isNaN(currentValue) && currentValue > 0) {
                    // Add slight random variation
                    const change = Math.floor(Math.random() * 10) - 5;
                    const newValue = Math.max(0, currentValue + change);
                    
                    // Animate the change
                    stat.style.transform = 'scale(1.1)';
                    stat.style.transition = 'transform 0.2s ease';
                    
                    setTimeout(() => {
                        stat.textContent = stat.textContent.includes(') ? 
                            newValue + ' : AdminUtils.formatNumber(newValue);
                        stat.style.transform = 'scale(1)';
                    }, 200);
                }
            }
        });
        
        // Update activity feed
        addNewActivity();
    }
    
    function addNewActivity() {
        const activities = [
            {
                icon: 'fas fa-user-plus',
                bg: 'bg-green-50',
                iconBg: 'bg-green-100',
                iconColor: 'text-green-600',
                title: 'New driver registered',
                description: 'Mohamed joined as a new driver',
                time: 'Just now',
                timeColor: 'text-green-600'
            },
            {
                icon: 'fas fa-truck-loading',
                bg: 'bg-blue-50',
                iconBg: 'bg-blue-100',
                iconColor: 'text-blue-600',
                title: 'Load picked up',
                description: 'Giza to Suez route started',
                time: 'Just now',
                timeColor: 'text-blue-600'
            },
            {
                icon: 'fas fa-money-check-alt',
                bg: 'bg-green-50',
                iconBg: 'bg-green-100',
                iconColor: 'text-green-600',
                title: 'Payment processed',
                description: 'Driver payout completed',
                time: 'Just now',
                timeColor: 'text-green-600'
            }
        ];
        
        const randomActivity = activities[Math.floor(Math.random() * activities.length)];
        const activityContainer = document.querySelector('.space-y-4');
        
        if (activityContainer) {
            const newActivity = document.createElement('div');
            newActivity.className = `flex items-center space-x-3 p-3 ${randomActivity.bg} rounded-lg hover:${randomActivity.bg.replace('50', '100')} transition-colors duration-200 animate-scale-in`;
            newActivity.innerHTML = `
                <div class="w-10 h-10 ${randomActivity.iconBg} rounded-full flex items-center justify-center">
                    <i class="${randomActivity.icon} text-sm ${randomActivity.iconColor}"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-900">${randomActivity.title}</p>
                    <p class="text-xs text-gray-500">${randomActivity.description}</p>
                    <p class="text-xs ${randomActivity.timeColor} font-medium">${randomActivity.time}</p>
                </div>
            `;
            
            activityContainer.insertBefore(newActivity, activityContainer.firstChild);
            
            // Remove the last activity if there are more than 5
            if (activityContainer.children.length > 5) {
                activityContainer.removeChild(activityContainer.lastChild);
            }
        }
    }
    
    // Initialize everything when page loads
    document.addEventListener('DOMContentLoaded', function() {
        updateDateTime();
        initializeChart();
        
        // Update time every minute
        setInterval(updateDateTime, 60000);
        
        // Auto-update stats every 30 seconds
        setInterval(updateStats, 30000);
        
        // Add some initial interactive behavior
        document.querySelectorAll('.transform').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.02) translateY(-2px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) translateY(0)';
            });
        });
        
        console.log('Getly Dashboard initialized successfully');
        AdminUtils.showAlert('Dashboard loaded successfully!', 'success');
    });
    
    // Handle visibility change to pause/resume animations
    document.addEventListener('visibilitychange', function() {
        const isHidden = document.hidden;
        if (isHidden) {
            // Pause animations when tab is not visible
            document.querySelectorAll('[class*="animate-"]').forEach(el => {
                el.style.animationPlayState = 'paused';
            });
        } else {
            // Resume animations when tab becomes visible
            document.querySelectorAll('[class*="animate-"]').forEach(el => {
                el.style.animationPlayState = 'running';
            });
        }
    });
</script>
@endpush