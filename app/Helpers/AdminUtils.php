<?php
// Step 1: Create app/Helpers/AdminUtils.php

namespace App\Helpers;

class AdminUtils
{
    /**
     * Format number with thousands separator
     */
    public static function formatNumber($number): string
    {
        if (!is_numeric($number)) {
            return '0';
        }
        
        return number_format($number);
    }
    
    /**
     * Format currency
     */
    public static function formatCurrency($amount, $currency = '$'): string
    {
        if (!is_numeric($amount)) {
            return $currency . '0';
        }
        
        return $currency . number_format($amount);
    }
    
    /**
     * Format date time
     */
    public static function formatDateTime($dateTime): string
    {
        if (!$dateTime) {
            return 'N/A';
        }
        
        try {
            if (is_string($dateTime)) {
                $dateTime = new \DateTime($dateTime);
            }
            
            return $dateTime->format('M d, Y H:i:s');
        } catch (\Exception $e) {
            return 'Invalid Date';
        }
    }
    
    /**
     * Get user avatar URL or generate initials
     */
    public static function getUserAvatar($user, $size = 40): string
    {
        if (isset($user['photoUrl']) && $user['photoUrl']) {
            return $user['photoUrl'];
        }
        
        // Generate initials avatar
        $name = $user['displayName'] ?? $user['name'] ?? $user['email'] ?? 'U';
        $initials = self::getInitials($name);
        
        return "https://ui-avatars.com/api/?name=" . urlencode($initials) . "&size={$size}&background=667eea&color=ffffff";
    }
    
    /**
     * Get initials from name
     */
    public static function getInitials($name): string
    {
        $words = explode(' ', trim($name));
        $initials = '';
        
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper(substr($word, 0, 1));
                if (strlen($initials) >= 2) break;
            }
        }
        
        return $initials ?: 'U';
    }
    
    /**
     * Check if user has admin role
     */
    public static function isAdmin($user): bool
    {
        // Simple check - extend this with proper role management
        $adminEmails = [
            'admin@example.com',
            // Add admin emails here
        ];
        
        return in_array($user['email'] ?? '', $adminEmails);
    }
    
    /**
     * Get badge class for status
     */
    public static function getStatusBadgeClass($status): string
    {
        return match(strtolower($status)) {
            'active', 'verified', 'success' => 'bg-success',
            'inactive', 'unverified', 'pending' => 'bg-warning',
            'disabled', 'error', 'failed' => 'bg-danger',
            'info' => 'bg-info',
            default => 'bg-secondary'
        };
    }
}
