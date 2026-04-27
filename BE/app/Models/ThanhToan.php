<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThanhToan extends Model
{
    protected $table = 'thanh_toans';

    protected $fillable = [
        'gia_dich_vu',
        'chi_phi_phat_sinh',
        'tong_tien',
        'trang_thai',
        'lich_hen_id',
    ];

    public function lichHen()
    {
        return $this->belongsTo(LichHen::class, 'lich_hen_id');
    }
}
