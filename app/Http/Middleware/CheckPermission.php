<?php

namespace App\Http\Middleware;

use App\Support\Activity;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $category, string $action): Response
    {
        if (!$request->user()?->hasArchiveAccess($category, $action)) {
            Activity::record('archive.denied', null, 'denied');
            abort(403);
        }

        return $next($request);
    }
}
