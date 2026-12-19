<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $visible = collect(Document::CATEGORIES)
            ->filter(fn ($label, $key) => $user->can('viewAny', [Document::class, $key]));
        $archives = Document::whereIn('category', $visible->keys());
        $counts = (clone $archives)->selectRaw('category, count(*) as total')
            ->groupBy('category')->pluck('total', 'category');
        $month = now('Asia/Jakarta')->toImmutable()->startOfMonth()->subMonths(5);
        $series = [];
        $totals = clone $archives;
        foreach (range(0, 5) as $i) {
            $start = $month->addMonths($i);
            $series[$i] = ['label' => $start->locale('id')->translatedFormat('M Y')];
            $totals->selectRaw("COUNT(CASE WHEN created_at >= ? AND created_at < ? THEN 1 END) AS m$i",
                [$start->utc(), $start->addMonth()->utc()]);
        }
        $row = $totals->toBase()->first();
        foreach (array_keys($series) as $i) {
            $series[$i]['total'] = (int) $row->{"m$i"};
        }

        $recent = $archives->latest('id')->limit(5)->get();
        $usersCount = $user->role === 'admin' ? User::count() : null;

        return view('panel.dashboard', compact('series', 'visible', 'counts', 'recent', 'usersCount'));
    }
}
