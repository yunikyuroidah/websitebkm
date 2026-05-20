<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\Controller;

class AnalyticsController extends Controller
{
    public function visitorsByMonth(Request $request)
    {
        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        if ($month < 1 || $month > 12) {
            $month = now()->month;
        }

        if ($year < 2000 || $year > now()->year) {
            $year = now()->year;
        }

        $start = now()->setDate($year, $month, 1)->startOfDay();
        $daysInMonth = $start->daysInMonth;
        $end = $start->copy()->endOfMonth();

        $rows = [];

        if (Schema::hasTable('visitor_charts')) {
            $rows = DB::table('visitor_charts')
                ->select(DB::raw('visit_date as day'), DB::raw('count(*) as count'))
                ->whereBetween('visit_date', [$start->toDateString(), $end->toDateString()])
                ->groupBy('day')
                ->orderBy('day')
                ->get()
                ->pluck('count', 'day')
                ->toArray();
        }

        $labels = [];
        $data = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = $start->copy()->day($day)->toDateString();
            $labels[] = (string) $day;
            $data[] = isset($rows[$date]) ? (int) $rows[$date] : 0;
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data,
            'month' => $month,
            'year' => $year,
            'daysInMonth' => $daysInMonth,
        ]);
    }
}
