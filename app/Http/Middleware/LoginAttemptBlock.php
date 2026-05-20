<?php

namespace App\Http\Middleware;

use App\Models\LoginAttempt;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LoginAttemptBlock
{
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();
        $userAgent = $request->userAgent();
        $deviceKey = LoginAttempt::deviceKey($ip, $userAgent);

        $block = LoginAttempt::activeBlock($deviceKey);
        if ($block) {
            return response()->view('admin.blocked', [
                'blockedLabel' => $block->blockDurationLabel(),
                'blockedMinutes' => $block->remainingBlockMinutes(),
                'blockedUntil' => $block->blocked_until,
                'isLongBlock' => $block->isLongBlock(),
                'ipAddress' => $ip,
            ]);
        }

        return $next($request);
    }
}