<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'id_san_pham',
        'id_user',
        'rating',
        'comment'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_san_pham', 'id_san_pham');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_tai_khoan');
    }
}
