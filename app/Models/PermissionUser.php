<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermissionUser extends Model
{
    use HasFactory;

    protected $table = 'permission_user';

    public static function insertUpdateRecord($permission_ids, $user_id)
    {
        PermissionUser::where('user_id', '=', $user_id)->delete();

        $permission_ids = is_array($permission_ids) ? $permission_ids : [];

        // Insert new records
        foreach ($permission_ids as $permission_id) {
            $save = new PermissionUser;
            $save->permission_id = $permission_id;
            $save->user_id = $user_id;
            $save->save();
        }
    }

    public static function getUserPermission($user_id)
    {
        return PermissionUser::where('user_id', '=', $user_id)->get();
    }

    public static function getPermission($slug, $user_id)
    {
        return PermissionUser::join('permission', 'permission.id', '=', 'permission_user.permission_id')
            ->where('permission_user.user_id', '=', $user_id)
            ->where('permission.slug', '=', $slug)
            ->exists(); // Menggunakan exists() untuk cek keberadaan permission
    }

}
