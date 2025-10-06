<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Các trường có thể gán hàng loạt
    protected $fillable = [
        'name',
        'email',
        'password',
        'age',
        'address',
        'phone_number',
        'role',
        'active_flg',
    ];

    public function register($data){
        
    }

    // Trường ẩn khi serialize
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Trường cần ép kiểu
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
