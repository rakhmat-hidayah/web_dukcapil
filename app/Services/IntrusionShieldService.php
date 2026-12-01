<?php

namespace App\Services;

use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class IntrusionShieldService
{
    public const SETTINGS_KEY = 'security_intrusion_settings';
    public const BLOCKED_IPS_KEY = 'security_blocked_ips';

    /**
     * Get intrusion shield settings with safe defaults.
     */
    public function getSettings(): array
    {
        $all = WebsiteSetting::getAllCached();
        $raw = $all[self::SETTINGS_KEY] ?? null;
        $decoded = is_string($raw) ? json_decode($raw, true) : (is_array($raw) ? $raw : []);
        if (!is_array($decoded)) {
            $decoded = [];
        }

        return [
            'auto_block_enabled'     => (bool) ($decoded['auto_block_enabled'] ?? true),
            'max_failed_attempts'    => max(3, min(100, (int) ($decoded['max_failed_attempts'] ?? 10))),
            'window_minutes'         => max(1, min(1440, (int) ($decoded['window_minutes'] ?? 15))),
            'block_duration_minutes' => max(0, min(525600, (int) ($decoded['block_duration_minutes'] ?? 1440))),
            'notify_on_suspicious'   => (bool) ($decoded['notify_on_suspicious'] ?? true),
        ];
    }

    /**
     * Save intrusion shield settings.
     */
    public function saveSettings(array $settings): array
    {
        $clean = [
            'auto_block_enabled'     => (bool) ($settings['auto_block_enabled'] ?? true),
            'max_failed_attempts'    => max(3, min(100, (int) ($settings['max_failed_attempts'] ?? 10))),
            'window_minutes'         => max(1, min(1440, (int) ($settings['window_minutes'] ?? 15))),
            'block_duration_minutes' => max(0, min(525600, (int) ($settings['block_duration_minutes'] ?? 1440))),
            'notify_on_suspicious'   => (bool) ($settings['notify_on_suspicious'] ?? true),
        ];

        WebsiteSetting::updateOrCreate(
            ['key' => self::SETTINGS_KEY],
            ['value' => json_encode($clean), 'group' => 'security']
        );

        return $clean;
    }

    /**
     * Get all active blocked IPs (automatically prunes expired temporary blocks).
     */
    public function getBlockedIps(): array
    {
        $all = WebsiteSetting::getAllCached();
        $raw = $all[self::BLOCKED_IPS_KEY] ?? null;
        $list = is_string($raw) ? json_decode($raw, true) : (is_array($raw) ? $raw : []);
        if (!is_array($list)) {
            return [];
        }

        $now = now()->timestamp;
        $active = [];
        $changed = false;

        foreach ($list as $entry) {
            if (!is_array($entry) || empty($entry['ip'])) {
                $changed = true;
                continue;
            }
            if (!empty($entry['expires_at']) && (int) $entry['expires_at'] < $now) {
                $changed = true;
                continue;
            }
            $active[] = $entry;
        }

        if ($changed) {
            WebsiteSetting::updateOrCreate(
                ['key' => self::BLOCKED_IPS_KEY],
                ['value' => json_encode(array_values($active)), 'group' => 'security']
            );
        }

        return array_values($active);
    }

    /**
     * Check if a specific IP is currently blocked.
     */
    public function isIpBlocked(?string $ip): ?array
    {
        if (!$ip) {
            return null;
        }

        foreach ($this->getBlockedIps() as $entry) {
            if ($entry['ip'] === $ip) {
                return $entry;
            }
        }

        return null;
    }

    /**
     * Block an IP address (manual or automatic).
     */
    public function blockIp(
        string $ip,
        string $reason,
        ?int $durationMinutes = null,
        bool $auto = false,
        int $attempts = 0
    ): array {
        $ip = trim($ip);
        $list = array_values(array_filter(
            $this->getBlockedIps(),
            fn ($entry) => ($entry['ip'] ?? '') !== $ip
        ));

        $expiresAt = ($durationMinutes !== null && $durationMinutes > 0)
            ? now()->addMinutes($durationMinutes)->timestamp
            : null;

        $newEntry = [
            'ip'         => $ip,
            'reason'     => $reason,
            'blocked_at' => now()->toIso8601String(),
            'expires_at' => $expiresAt,
            'auto'       => $auto,
            'attempts'   => $attempts,
        ];

        array_unshift($list, $newEntry);

        WebsiteSetting::updateOrCreate(
            ['key' => self::BLOCKED_IPS_KEY],
            ['value' => json_encode($list), 'group' => 'security']
        );

        ActivityLogger::log(
            "IP {$ip} diblokir" . ($auto ? ' otomatis' : ' oleh admin') . ": {$reason}",
            null,
            'ip_blocked',
            [
                'ip'               => $ip,
                'reason'           => $reason,
                'auto'             => $auto,
                'duration_minutes' => $durationMinutes,
            ]
        );

        return $newEntry;
    }

    /**
     * Unblock an IP address.
     */
    public function unblockIp(string $ip): void
    {
        $ip = trim($ip);
        $list = array_values(array_filter(
            $this->getBlockedIps(),
            fn ($entry) => ($entry['ip'] ?? '') !== $ip
        ));

        WebsiteSetting::updateOrCreate(
            ['key' => self::BLOCKED_IPS_KEY],
            ['value' => json_encode($list), 'group' => 'security']
        );

        Cache::forget("intrusion:attempts:{$ip}");
        Cache::forget("intrusion:notified:{$ip}");

        ActivityLogger::log(
            "Blokir IP {$ip} dibuka kembali oleh admin",
            null,
            'ip_unblocked',
            ['ip' => $ip]
        );
    }

    /**
     * Record an illegal login / phishing / intrusion attempt, alert admins, and auto-block if threshold exceeded.
     */
    public function recordIllegalAttempt(
        Request $request,
        string $eventType,
        string $description,
        ?User $targetUser = null,
        array $extra = []
    ): void {
        $ip = $request->ip() ?: '0.0.0.0';
        $settings = $this->getSettings();
        $cacheKey = "intrusion:attempts:{$ip}";

        $attempts = (int) Cache::get($cacheKey, 0) + 1;
        Cache::put($cacheKey, $attempts, now()->addMinutes($settings['window_minutes']));

        $properties = array_merge([
            'ip'         => $ip,
            'user_agent' => substr((string) $request->userAgent(), 0, 250),
            'url'        => substr($request->fullUrl(), 0, 250),
            'referer'    => substr((string) $request->headers->get('referer', ''), 0, 250),
            'attempts'   => $attempts,
        ], $extra);

        ActivityLogger::log($description, $targetUser, $eventType, $properties);

        // Send throttled admin alert when suspicious threshold is reached or account/2FA is locked
        if ($settings['notify_on_suspicious'] && ($attempts >= 3 || in_array($eventType, ['account_locked', '2fa_locked', 'honeypot_triggered'], true))) {
            $notifyKey = "intrusion:notified:{$ip}";
            if (!Cache::has($notifyKey)) {
                Cache::put($notifyKey, true, now()->addMinutes(15));
                $dummyUser = $targetUser ?? (object) [
                    'id'    => null,
                    'email' => $extra['username'] ?? $request->input('username', 'unknown'),
                ];
                NotificationService::notifySuspiciousLogin(
                    $dummyUser,
                    $ip,
                    "{$description} ({$attempts}x dalam {$settings['window_minutes']} menit)"
                );
            }
        }

        // Auto-block IP if enabled and threshold exceeded
        if ($settings['auto_block_enabled'] && $attempts >= $settings['max_failed_attempts']) {
            if (!$this->isIpBlocked($ip)) {
                $this->blockIp(
                    $ip,
                    "Melebihi batas {$settings['max_failed_attempts']} percobaan masuk ilegal/phishing ({$eventType})",
                    $settings['block_duration_minutes'],
                    true,
                    $attempts
                );
            }
        }
    }
}
