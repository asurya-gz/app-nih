<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public static function getSingle($id)
    {
        return User::find($id);
    }

    public static function getRecord()
    {
        return User::get();
    }

    public function permissions()
    {
        //Tabel pivot 'permission_user'
        return $this->belongsToMany(Permission::class, 'permission_user', 'user_id', 'permission_id');
    }

    // Fungsi untuk mengecek apakah user memiliki permission tertentu
    public function hasPermissionTo($permissionId)
    {
        // Cek apakah permission dengan ID tersebut ada di dalam permissions yang dimiliki user
        return $this->permissions->contains('id', $permissionId);
    }

}
