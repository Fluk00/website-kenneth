<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// 5 Des 2026: akses lewat http:// dialihkan ke https:// (sesi login tersimpan untuk https;
// lewat http token CSRF tidak cocok -> error 419 saat logout/kirim form).
// Hanya mengalihkan bila benar-benar http (port 80, tanpa tanda https dari proxy) agar tidak terjadi loop.
class PaksaHttps
{
    public function handle(Request $request, Closure $next)
    {
        $https = $request->secure()
            || strtolower((string) $request->server('HTTPS')) === 'on'
            || strtolower((string) $request->header('X-Forwarded-Proto')) === 'https'
            || (string) $request->server('SERVER_PORT') === '443';

        if (!$https && (string) $request->server('SERVER_PORT') === '80'
            && in_array($request->method(), ['GET', 'HEAD'], true)
            && !app()->runningInConsole()) {
            return redirect()->to('https://' . $request->getHttpHost() . $request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
