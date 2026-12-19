<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class Activity
{
    public static function record(string $action, ?int $object = null, string $result = 'success', ?string $category = null): void
    {
        DB::table('activity_logs')->insert([
            'user_id' => auth()->id(),
            'action' => $action,
            'object_id' => $object,
            'result' => $result,
            'category' => $category,
        ]);
    }
}
