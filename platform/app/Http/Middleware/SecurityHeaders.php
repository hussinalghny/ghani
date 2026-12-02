<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * ترويسات الحماية: CSP بـ nonce لكل طلب (كل <script> بالصفحة ياخذ الـ nonce تلقائيا)،
 * وHSTS، ومنع التضمين، وصلاحيات المتصفح.
 */
class SecurityHeaders
{
    /** مصادر السكربتات الخارجية المسموحة */
    private const SCRIPTS = [
        'https://assets.mediadelivery.net',   // مشغل Bunny
        'https://cdn.jsdelivr.net',           // jsQR لماسح التذاكر
        'https://cdnjs.cloudflare.com',       // qrcodejs للتذكرة
    ];

    private const FRAMES = [
        'https://iframe.mediadelivery.net',
        'https://player.mediadelivery.net',
        'https://www.youtube-nocookie.com',
        'https://www.youtube.com',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(18));
        $request->attributes->set('csp_nonce', $nonce);

        $response = $next($request);
        $h = $response->headers;

        $h->set('X-Frame-Options', 'SAMEORIGIN');
        $h->set('X-Content-Type-Options', 'nosniff');
        $h->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        // الكاميرا لماسح التذاكر بس (نفس الموقع)
        $h->set('Permissions-Policy', 'camera=(self), microphone=(), geolocation=(), display-capture=()');
        if ($request->isSecure()) {
            $h->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if ($request->routeIs('learn.*')) {
            $h->set('Cache-Control', 'no-store, private');
        }

        // CSP على صفحات HTML بس
        if (str_contains((string) $h->get('Content-Type'), 'text/html') && ! $request->is('api/*')) {
            $content = $response->getContent();
            if (is_string($content) && $content !== '') {
                $response->setContent(self::addNonce($content, $nonce));
            }
            $h->set('Content-Security-Policy', self::policy($nonce));
        }

        return $response;
    }

    /** نضيف nonce لكل وسم <script> ما بيه nonce */
    public static function addNonce(string $html, string $nonce): string
    {
        return preg_replace('/<script(?![^>]*\bnonce=)(?=[\s>])/i', '<script nonce="'.$nonce.'"', $html);
    }

    public static function policy(string $nonce): string
    {
        return implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}' ".implode(' ', self::SCRIPTS),
            "script-src-attr 'none'",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            "font-src 'self' data: https://fonts.gstatic.com",
            "img-src 'self' data: blob: https:",
            "media-src 'self' blob: https:",
            "connect-src 'self' https:",
            'frame-src '."'self' ".implode(' ', self::FRAMES),
            "worker-src 'self' blob:",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
            'upgrade-insecure-requests',
            'report-uri /csp-report',
        ]);
    }
}
