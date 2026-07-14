<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Download;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DownloadService
{
    const GUEST_DAILY_LIMIT = 3;

    /**
     * Check if a user/guest can download an article
     */
    public function canDownload(Article $article): array
    {
        $user = Auth::user();
        $ipAddress = $this->getClientIp();

        // Authenticated users can always download
        if ($user) {
            return [
                'allowed' => true,
                'message' => '',
                'user_type' => 'authenticated',
            ];
        }

        // Guest - check daily limit
        $downloadsToday = $this->getGuestDownloadsToday($ipAddress);

        if ($downloadsToday >= self::GUEST_DAILY_LIMIT) {
            return [
                'allowed' => false,
                'message' => 'Daily download limit reached. Please register for unlimited access',
                'user_type' => 'guest',
                'remaining' => 0,
            ];
        }

        return [
            'allowed' => true,
            'message' => '',
            'user_type' => 'guest',
            'remaining' => self::GUEST_DAILY_LIMIT - $downloadsToday - 1,
        ];
    }

    /**
     * Record a download
     */
    public function recordDownload(Article $article, bool $increment = true): Download
    {
        $user = Auth::user();
        $ipAddress = $this->getClientIp();

        $download = Download::create([
            'article_id' => $article->id,
            'user_id' => $user?->id,
            'ip_address' => $ipAddress,
            'downloaded_at' => Carbon::now(),
        ]);

        if ($increment) {
            $article->incrementDownloadCount();
        }

        return $download;
    }

    /**
     * Get number of downloads for a guest IP today
     */
    public function getGuestDownloadsToday(string $ipAddress): int
    {
        $today = Carbon::now()->startOfDay();
        
        return Download::where('ip_address', $ipAddress)
            ->whereNull('user_id')
            ->where('downloaded_at', '>=', $today)
            ->count();
    }

    /**
     * Get client IP address
     */
    private function getClientIp(): string
    {
        $ip = null;

        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        }

        // Handle multiple IPs (take the first one)
        if (strpos($ip, ',') !== false) {
            $ips = array_map('trim', explode(',', $ip));
            $ip = $ips[0];
        }

        return $ip ?? '0.0.0.0';
    }

    /**
     * Get user's download history
     */
    public function getUserDownloadHistory($userId, $limit = 50)
    {
        return Download::where('user_id', $userId)
            ->with('article')
            ->orderBy('downloaded_at', 'desc')
            ->paginate($limit);
    }

    /**
     * Get download statistics
     */
    public function getDownloadStats()
    {
        return [
            'total_downloads' => Download::count(),
            'total_guest_downloads' => Download::whereNull('user_id')->count(),
            'total_user_downloads' => Download::whereNotNull('user_id')->count(),
            'downloads_today' => Download::where('downloaded_at', '>=', Carbon::now()->startOfDay())->count(),
        ];
    }
}
