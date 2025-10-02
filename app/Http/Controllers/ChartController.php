<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');

        switch ($type) {
            case 'status':
                $data = Todo::select('status', DB::raw('COUNT(*) as total'))
                    ->groupBy('status')
                    ->pluck('total', 'status');

                return response()->json([
                    'status_summary' => [
                        'pending'      => $data['pending'] ?? 0,
                        'open'         => $data['open'] ?? 0,
                        'in_progress'  => $data['in_progress'] ?? 0,
                        'completed'    => $data['completed'] ?? 0,
                    ]
                ]);

            case 'priority':
                $data = Todo::select('priority', DB::raw('COUNT(*) as total'))
                    ->groupBy('priority')
                    ->pluck('total', 'priority');

                return response()->json([
                    'priority_summary' => [
                        'low'    => $data['low'] ?? 0,
                        'medium' => $data['medium'] ?? 0,
                        'high'   => $data['high'] ?? 0,
                    ]
                ]);

            case 'assignee':
                $summary = Todo::select(
                    'assignee',
                    DB::raw('COUNT(*) as total_todos'),
                    DB::raw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as total_pending_todos"),
                    DB::raw("SUM(CASE WHEN status = 'completed' THEN time_tracked ELSE 0 END) as total_timetracked_completed_todos")
                )
                ->whereNotNull('assignee') // Hanya ambil yang punya assignee
                ->groupBy('assignee')
                ->get()
                ->keyBy('assignee'); // Ubah koleksi menjadi array dengan assignee sebagai key

                return response()->json([
                    'assignee_summary' => $summary
                ]);

            default:
                return response()->json([
                    'error' => 'Invalid type parameter. Allowed: status, priority, assignee'
                ], 400);
        }
    }
}
