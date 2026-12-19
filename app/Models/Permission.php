<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $table = 'permission';
    protected $fillable = ['slug', 'nama', 'groupby'];

    public static function getRecord()
    {
        return static::orderBy('id')->get()->groupBy('groupby');
    }
}
