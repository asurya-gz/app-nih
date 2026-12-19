<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LPA extends Model
{
    use HasFactory;
    
    protected $table = 'lpas';

    public static function getSingle($id)
    {
        return LPA::find($id);
    }

    public static function getRecord()
    {
        return LPA::get();
    }

}
