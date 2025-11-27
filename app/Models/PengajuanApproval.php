<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanApproval extends Model
{
    protected $fillable = ['pengajuan_id','user_id','step','status','catatan','approved_at'];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}