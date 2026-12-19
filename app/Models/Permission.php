<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $table = 'permission';

    public static function getSingle($id)
    {
        return User::find($id);
    }

    public static function getRecord()
    {
        $getPermission = Permission::select('groupby')->distinct()->get();
        $result = array();
        foreach($getPermission as $value)
        {
            $getPermissionGroup = Permission::getPermissionGroup($value->groupby);
            $data = array();
            $data['id'] = $getPermissionGroup->first()->id;
            $data['nama'] = $value->groupby;
            $group = array();
            foreach($getPermissionGroup as $valueG)
            {
                $dataG = array();
                $dataG['id'] = $valueG->id;
                $dataG['nama'] = $valueG->nama;
                $group[] = $dataG;
            }
            $data['group'] = $group;
            $result[] = $data;
        }

        return $result;
    }

    public static function getPermissionGroup($groupby)
    {
        return Permission::where('groupby', '=', $groupby)->get();
    }

    // public function users()
    // {
    //     return $this->belongsToMany(User::class, 'permission_user');
    // }

}
