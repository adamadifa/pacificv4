<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'no_hp',
        'password',
        'kode_dept',
        'kode_cabang',
        'kode_regional',
        'cabang_access',
        'dept_access',
        'jabatan_access',
        'karyawan_access',
        'group_access',
        'pjp_cabang_access',
        'pjp_dept_access',
        'pjp_jabatan_access',
        'pjp_karyawan_access',
        'pjp_group_access',
        'pjp_kategori_jabatan_access',
        'is_pic_presensi',
        'is_approval_presensi',
        'status',
        'last_seen',
        'password_secure',
        'fcm_token'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
