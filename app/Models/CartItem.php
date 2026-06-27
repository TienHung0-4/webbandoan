<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $table = 'gio_hang';
    protected $primaryKey = 'id_gh';
    public $timestamps = false;

    protected $fillable = [
        'id_tai_khoan',
        'id_san_pham',
        'so_luong',
        'don_gia',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_san_pham', 'id_san_pham');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_tai_khoan', 'id_tai_khoan');
    }
}
