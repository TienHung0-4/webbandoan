<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatusHistory extends Model
{
    protected $table = 'lich_su_trang_thai_don_hang';
    protected $primaryKey = 'id_lich_su';
    public $timestamps = false;

    protected $fillable = [
        'id_don_hang',
        'loai',
        'gia_tri_cu',
        'gia_tri_moi',
        'ghi_chu',
        'thoi_gian',
    ];

    protected $casts = [
        'thoi_gian' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'id_don_hang', 'id_don_hang');
    }
}
