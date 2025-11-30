<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $fillable = [
        'nomor_pengajuan','user_id','bidang_id','jenis_belanja','rincian_barang',
        'jumlah','estimasi_biaya','lampiran','keterangan','status',
        'alasan_penolakan','current_step','submitted_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    public function approvals()
    {
        return $this->hasMany(PengajuanApproval::class)->orderBy('step');
    }
}