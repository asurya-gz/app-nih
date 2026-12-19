<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ActivityController extends Controller
{
    public function __invoke(Request $request)
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'until' => ['nullable', 'date_format:Y-m-d', ...($request->filled('from') ? ['after_or_equal:from'] : [])],
            'user_id' => ['nullable', 'integer'],
            'action' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', Rule::in(array_keys(Document::CATEGORIES))],
            'result' => ['nullable', Rule::in(['success', 'denied', 'failed'])],
        ]);

        $query = DB::table('activity_logs as log')
            ->leftJoin('users', 'users.id', '=', 'log.user_id')
            ->select('log.*', 'users.nama');
        foreach (['user_id', 'action', 'category', 'result'] as $field) {
            if (isset($filters[$field])) {
                $query->where("log.$field", $filters[$field]);
            }
        }
        if (isset($filters['from'])) {
            $start = CarbonImmutable::parse($filters['from'], 'Asia/Jakarta')->startOfDay();
            $query->where('log.created_at', '>=', $start->utc());
        }
        if (isset($filters['until'])) {
            $end = CarbonImmutable::parse($filters['until'], 'Asia/Jakarta')->startOfDay()->addDay();
            $query->where('log.created_at', '<', $end->utc());
        }

        return view('panel.activity', [
            'logs' => $query->orderByDesc('log.id')->paginate(20)->withQueryString(),
            'users' => User::orderBy('nama')->pluck('nama', 'id'),
            'actions' => DB::table('activity_logs')->distinct()->orderBy('action')->pluck('action'),
            'categories' => Document::CATEGORIES,
        ]);
    }
}
