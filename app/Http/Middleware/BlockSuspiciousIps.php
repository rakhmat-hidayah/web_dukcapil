<?php

namespace App\Http\Middleware;

use App\Services\IntrusionShieldService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockSuspiciousIps
{
    /**
     * Common phishing / vulnerability scanner probe paths.
     */
    protected array $probePatterns = [
        'wp-login.php',
        'xmlrpc.php',
        'wp-admin',
        '.env',
        '.git/config',
        'phpmyadmin',
        'adminer.php',
        'shell.php',
        'eval-stdin.php',
    ];

    public function __construct(
        protected IntrusionShieldService $shield
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();

        // 1. Reject already blocked IPs
        if ($ip && ($block = $this->shield->isIpBlocked($ip))) {
            $expiresText = !empty($block['expires_at'])
                ? date('d M Y H:i', (int) $block['expires_at']) . ' WITA'
                : 'Permanen (hubungi Administrator)';

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Akses ditolak oleh sistem keamanan karena aktivitas mencurigakan.',
                    'ip'      => $ip,
                    'until'   => $expiresText,
                ], 403);
            }

            return response(
                '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Akses Diblokir - Disdukcapil Dompu</title>'
                . '<style>body{font-family:system-ui,sans-serif;background:#09090b;color:#f4f4f5;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:24px;}'
                . '.card{max-width:460px;width:100%;background:#18181b;border:1px solid #3f3f46;border-radius:20px;padding:28px;text-align:center;box-shadow:0 20px 50px rgba(0,0,0,.5);}'
                . '.badge{display:inline-block;padding:4px 12px;border-radius:999px;background:rgba(225,29,72,.15);color:#fb7185;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:12px;}'
                . 'h1{font-size:20px;margin:0 0 10px;}p{font-size:13px;color:#a1a1aa;line-height:1.6;margin:0 0 14px;}'
                . '.meta{background:#09090b;border:1px solid #27272a;border-radius:12px;padding:12px;font-size:12px;color:#d4d4d8;text-align:left;}</style></head>'
                . '<body><div class="card"><div class="badge">Proteksi Keamanan Aktif</div>'
                . '<h1>Akses IP Anda Diblokir Sementara</h1>'
                . '<p>Sistem keamanan Disdukcapil Kabupaten Dompu mendeteksi percobaan akses ilegal atau indikasi phishing dari alamat IP Anda.</p>'
                . '<div class="meta"><div><strong>IP Address:</strong> ' . e($ip) . '</div>'
                . '<div><strong>Alasan:</strong> ' . e($block['reason'] ?? 'Aktivitas mencurigakan') . '</div>'
                . '<div><strong>Berlaku Hingga:</strong> ' . e($expiresText) . '</div></div></div></body></html>',
                403
            );
        }

        // 2. Detect obvious scanner / phishing probe paths
        $path = strtolower($request->path());
        foreach ($this->probePatterns as $pattern) {
            if (str_contains($path, $pattern)) {
                $this->shield->recordIllegalAttempt(
                    $request,
                    'phishing_probe',
                    "Deteksi pemindaian / probe ilegal pada path: /{$path}"
                );
                abort(403, 'Akses ditolak.');
            }
        }

        return $next($request);
    }
}
