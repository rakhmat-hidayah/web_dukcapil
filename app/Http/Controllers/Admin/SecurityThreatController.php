<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Services\IntrusionShieldService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Spatie\Activitylog\Models\Activity;

class SecurityThreatController extends Controller
{
    public const THREAT_EVENTS = [
        'login_failed',
        'account_locked',
        '2fa_failed',
        '2fa_locked',
        'honeypot_triggered',
        'phishing_probe',
        'ip_blocked',
        'ip_unblocked',
    ];

    public function __construct(
        protected IntrusionShieldService $shield
    ) {}

    public function index(Request $request): InertiaResponse
    {
        $eventFilter = $request->input('event', '');
        $search      = $request->input('search', '');

        $query = Activity::with('causer')
            ->whereIn('event', self::THREAT_EVENTS)
            ->latest();

        if ($eventFilter && in_array($eventFilter, self::THREAT_EVENTS, true)) {
            $query->where('event', $eventFilter);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('properties', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(20)->withQueryString()->through(function (Activity $log) {
            $props = $log->properties ? $log->properties->toArray() : [];
            return [
                'id'            => $log->id,
                'event'         => $log->event,
                'description'   => $log->description,
                'ip'            => $props['ip'] ?? '-',
                'username'      => $props['username'] ?? ($log->causer?->username ?? '-'),
                'url'           => $props['url'] ?? null,
                'referer'       => $props['referer'] ?? null,
                'user_agent'    => $props['user_agent'] ?? null,
                'attempts'      => $props['attempts'] ?? null,
                'date'          => $log->created_at->format('d M Y, H:i:s'),
                'relative_time' => $log->created_at->diffForHumans(),
            ];
        });

        $blockedIps = $this->shield->getBlockedIps();
        $blockedSet = collect($blockedIps)->pluck('ip')->all();

        $since24h = now()->subHours(24);
        $since7d  = now()->subDays(7);

        $stats = [
            'attempts_24h' => Activity::whereIn('event', ['login_failed', 'account_locked', '2fa_failed', '2fa_locked', 'honeypot_triggered', 'phishing_probe'])
                ->where('created_at', '>=', $since24h)
                ->count(),
            'attempts_7d' => Activity::whereIn('event', ['login_failed', 'account_locked', '2fa_failed', '2fa_locked', 'honeypot_triggered', 'phishing_probe'])
                ->where('created_at', '>=', $since7d)
                ->count(),
            'lockouts_7d' => Activity::whereIn('event', ['account_locked', '2fa_locked'])
                ->where('created_at', '>=', $since7d)
                ->count(),
            'blocked_active' => count($blockedIps),
        ];

        return Inertia::render('Admin/Security/Threats', [
            'logs'       => $logs,
            'blockedIps' => $blockedIps,
            'blockedSet' => $blockedSet,
            'settings'   => $this->shield->getSettings(),
            'stats'      => $stats,
            'filters'    => [
                'event'  => $eventFilter,
                'search' => $search,
            ],
            'currentIp'  => $request->ip(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'auto_block_enabled'     => 'required|boolean',
            'max_failed_attempts'    => 'required|integer|min:3|max:100',
            'window_minutes'         => 'required|integer|min:1|max:1440',
            'block_duration_minutes' => 'required|integer|min:0|max:525600',
            'notify_on_suspicious'   => 'required|boolean',
        ]);

        $this->shield->saveSettings($validated);

        ActivityLogger::log(
            'Memperbarui pengaturan proteksi percobaan masuk ilegal & anti-phishing',
            null,
            'update_security_settings',
            $validated
        );

        return redirect()->back()->with('success', 'Pengaturan proteksi keamanan & anti-phishing berhasil disimpan.');
    }

    public function blockIp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ip'               => 'required|ip',
            'reason'           => 'required|string|max:255',
            'duration_minutes' => 'nullable|integer|min:0|max:525600',
        ], [
            'ip.required'     => 'Alamat IP wajib diisi.',
            'ip.ip'           => 'Format alamat IP tidak valid.',
            'reason.required' => 'Alasan pemblokiran wajib diisi.',
        ]);

        if ($validated['ip'] === $request->ip()) {
            return redirect()->back()->withErrors([
                'ip' => 'Tidak dapat memblokir IP yang sedang Anda gunakan saat ini.',
            ]);
        }

        $duration = isset($validated['duration_minutes']) ? (int) $validated['duration_minutes'] : null;

        $this->shield->blockIp($validated['ip'], $validated['reason'], $duration, false, 0);

        return redirect()->back()->with('success', "Alamat IP {$validated['ip']} berhasil diblokir.");
    }

    public function unblockIp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ip' => 'required|ip',
        ]);

        $this->shield->unblockIp($validated['ip']);

        return redirect()->back()->with('success', "Blokir alamat IP {$validated['ip']} berhasil dibuka.");
    }
}
