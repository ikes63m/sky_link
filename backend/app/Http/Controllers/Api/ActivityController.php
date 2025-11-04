<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) ($request->query('per_page', 20));
        $query = ActivityLog::query()->orderByDesc('created_at');

        if ($request->filled('action')) {
            $query->where('action', $request->query('action'));
        }
        if ($request->filled('entity_type')) {
            $query->where('entity_type', $request->query('entity_type'));
        }

        return $query->paginate(max(1, min($perPage, 100)));
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) ($request->query('per_page', 20));
        $activities = Activity::query()
            ->orderByDesc('created_at')
            ->paginate($perPage);

        return response()->json($activities);
    }
}


