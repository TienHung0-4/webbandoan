<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'don_hang';
    protected $primaryKey = 'id_don_hang';
    public $timestamps = false;

    public function taiKhoan()
    {
        return $this->belongsTo(User::class, 'id_tai_khoan', 'id_tai_khoan');
    }

    public function chiTietDonHang()
    {
        return $this->hasMany(OrderDetail::class, 'id_don_hang', 'id_don_hang');
    }

    public function lichSuTrangThai()
    {
        return $this->hasMany(OrderStatusHistory::class, 'id_don_hang', 'id_don_hang')
            ->orderByDesc('id_lich_su');
    }

    public function lichSuKhachBaoChuyenKhoan()
    {
        return $this->hasMany(OrderStatusHistory::class, 'id_don_hang', 'id_don_hang')
            ->where('loai', 'TRANG_THAI_TT')
            ->where('ghi_chu', 'Khách xác nhận đã chuyển khoản');
    }


    protected $fillable = [
        'id_tai_khoan',
        'ngay_dat',
        'tong_tien',
        'phuong_thuc_tt',
        'ma_ngan_hang',
        'trang_thai_tt',
        'trang_thai',
        'ho_ten_nhan',
        'sdt_nhan',
        'dia_chi_giao',
        'ghi_chu'
    ];

    protected $casts = [
        'ngay_dat' => 'datetime',
        'tong_tien' => 'decimal:0'
    ];

    protected $attributes = [
        'phuong_thuc_tt' => 'COD',
        /** Khớp ENUM / VARCHAR trong MySQL (không dùng mã CHUA_THANH_TOAN — gây lỗi 1265) */
        'trang_thai_tt' => 'Chưa thanh toán',
        'trang_thai' => 'CHO_XAC_NHAN',
    ];

    const PAYMENT_METHOD_COD = 'COD';
    const PAYMENT_METHOD_ONLINE = 'ONLINE';

    /** Giá trị lưu DB = chuỗi hiển thị (khớp migration don_hang.trang_thai_tt) */
    const PAYMENT_STATUS_CHUA_THANH_TOAN = 'Chưa thanh toán';
    const PAYMENT_STATUS_DA_THANH_TOAN = 'Đã thanh toán';
    const PAYMENT_STATUS_HOAN_TIEN = 'Hoàn tiền';
    const PAYMENT_STATUS_DA_HOAN_TIEN = 'Đã hoàn tiền';

    const STATUS_CHO_XAC_NHAN = 'CHO_XAC_NHAN';
    const STATUS_DA_XAC_NHAN = 'DA_XAC_NHAN';
    const STATUS_DANG_GIAO = 'DANG_GIAO';
    const STATUS_HOAN_THANH = 'HOAN_THANH';
    const STATUS_TRA_HANG = 'TRA_HANG';
    const STATUS_HUY = 'HUY';

    public static function paymentStatusLabels()
    {
        return [
            self::PAYMENT_STATUS_CHUA_THANH_TOAN => 'Chưa thanh toán',
            self::PAYMENT_STATUS_DA_THANH_TOAN => 'Đã thanh toán',
            self::PAYMENT_STATUS_HOAN_TIEN => 'Hoàn tiền',
            self::PAYMENT_STATUS_DA_HOAN_TIEN => 'Đã hoàn tiền',
            /** Dòng cũ trong DB nếu từng migrate / test bằng mã tiếng Anh */
            'CHUA_THANH_TOAN' => 'Chưa thanh toán',
            'DA_THANH_TOAN' => 'Đã thanh toán',
            'HOAN_TIEN' => 'Hoàn tiền',
            'DA_HOAN_TIEN' => 'Đã hoàn tiền',
        ];
    }

    public static function statusLabels()
    {
        return [
            self::STATUS_CHO_XAC_NHAN => 'Chờ xác nhận',
            self::STATUS_DA_XAC_NHAN => 'Đã xác nhận',
            self::STATUS_DANG_GIAO => 'Đang giao',
            self::STATUS_HOAN_THANH => 'Hoàn thành',
            self::STATUS_TRA_HANG => 'Trả hàng',
            self::STATUS_HUY => 'Hủy',
        ];
    }
    
}
