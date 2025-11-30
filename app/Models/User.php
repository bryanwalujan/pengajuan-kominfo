<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'nip', 'bidang_id', 'role'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class);
    }
}