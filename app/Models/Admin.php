<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admins';

    protected $fillable = [
        'name', 'email', 'password',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // PAKSA LARAVEL PAKAI EMAIL SEBAGAI USERNAME — INI YANG PALING PENTING!
    public function getAuthIdentifierName()
    {
        return 'email';
    }

    // Optional (tambahan biar lebih aman)
    public function getAuthIdentifier()
    {
        return $this->email;
    }
}