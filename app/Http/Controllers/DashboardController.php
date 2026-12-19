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
        $recent = $archives->latest('id')->limit(5)->get();
        $usersCount = $user->role === 'admin' ? User::count() : null;

        return view('panel.dashboard', compact('visible', 'counts', 'recent', 'usersCount'));
    }
}
