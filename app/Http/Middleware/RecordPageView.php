<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecordPageView
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only record public GET HTML requests (skip admin routes and assets)
        if ($request->isMethod('get')
            && ! $request->is('admin/*')
            && ! $request->ajax()
            && str_contains($request->header('accept', ''), 'text/html')
        ) {
            try {
                $today = now();
                $currentYear = (int) $today->format('Y');

                $hasOldYear = DB::table('visitor_charts')
                    ->whereYear('visit_date', '<', $currentYear)
                    ->limit(1)
                    ->exists();

                if ($hasOldYear) {
                    DB::table('visitor_charts')->truncate();
                }

                DB::table('visitor_charts')->insert([
                    'visit_date' => $today->toDateString(),
                    'ip' => $request->ip(),
                ]);
            } catch (\Throwable $e) {
                // ignore recording errors
            }
        }

        return $response;
    }
}
