<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    const STATUS_ACTIVE = 1;
    const STATUS_NOT_ACTIVE = 0;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'name',
        'phone',
        'email',
        'status',
        'group',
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
    ];

    protected $appends = [
        'status_name',
        'group_name'
    ];

    public function getStatusNameAttribute()
    {
        $status = [
            self::STATUS_ACTIVE => 'Đang mở',
            self::STATUS_NOT_ACTIVE => 'Tạm khoá',
        ];
        return data_get($status, $this->status);
    }

    public function getGroupNameAttribute()
    {
        $status = [
            1 => 'Admin',
            2 => 'Kế toán',
        ];
        return data_get($status, $this->group);
    }

    public function isAdmin()
    {
        return $this->group == 1;
    }

    public function isAccountant()
    {
        return $this->group == 2;
    }

}
