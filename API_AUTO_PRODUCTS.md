# API Tự Động Tải Sản Phẩm

## 📌 Mô Tả
Hệ thống đã được cấu hình để **tự động tải sản phẩm từ database** mà không cần nhập tay.
- ✅ Trang sản phẩm tự động hiển thị từ database
- ✅ Nút "Tải thêm" để load sản phẩm mới
- ✅ Vẫn có thể thêm/sửa/xóa sản phẩm bình thường
- ✅ Mua hàng hoạt động như cũ

---

## 🔌 API Endpoints

### 1. Lấy Danh Sách Sản Phẩm (Tự động)
```
GET /api/products?page=1&per_page=12&category_id=1&brand_id=1
```

**Parameters:**
- `page` (int): Trang hiện tại (mặc định: 1)
- `per_page` (int): Số sản phẩm mỗi trang (mặc định: 12)
- `category_id` (int, tùy chọn): Lọc theo danh mục
- `brand_id` (int, tùy chọn): Lọc theo thương hiệu
- `q` (string, tùy chọn): Từ khóa tìm kiếm

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id_san_pham": 1,
            "ten_san_pham": "Snack Khoai Tây",
            "mo_ta": "Mô tả sản phẩm",
            "hinh_anh": "image.jpg",
            "gia_ban": 15000,
            "gia_nhap": 10000,
            "km_phan_tram": 0,
            "warehouse": {
                "ton_kho_hien_tai": 50
            },
            "category": { ... },
            "brand": { ... }
        }
    ],
    "pagination": {
        "current_page": 1,
        "total_pages": 5,
        "total_items": 48,
        "per_page": 12,
        "has_more": true
    }
}
```

---

### 2. Lấy Chi Tiết Một Sản Phẩm
```
GET /api/products/{id}
```

**Example:**
```
GET /api/products/1
```

**Response:**
```json
{
    "success": true,
    "data": {
        "id_san_pham": 1,
        "ten_san_pham": "Snack Khoai Tây",
        "gia_ban": 15000,
        "warehouse": { ... },
        "supplier": { ... }
    }
}
```

---

### 3. Tìm Kiếm Sản Phẩm
```
GET /api/products/search/{keyword}?per_page=12&page=1
```

**Example:**
```
GET /api/products/search/khoai-tay?per_page=12&page=1
```

---

## 🎯 Cách Hoạt Động

### Frontend (Trang Khách)
1. **Khi vào trang sản phẩm**: Tự động hiển thị 12 sản phẩm đầu tiên từ database
2. **Click "Tải thêm"**: 
   - Gọi API `/api/products?page=2`
   - Thêm sản phẩm mới vào trang (không refresh)
   - Lặp lại cho trang tiếp theo

### Backend (Admin)
1. **Thêm sản phẩm**: Vào admin → Sản phẩm → Thêm
   - Tự động hiển thị trên trang khách
2. **Sửa sản phẩm**: Cập nhật ngay lập tức
3. **Xóa sản phẩm**: Biến mất từ trang khách (chỉnh `trang_thai`)

---

## 💻 Ví Dụ JavaScript (AJAX)

### Fetch từ API
```javascript
// Lấy trang 1
fetch('/api/products?page=1&per_page=12')
    .then(r => r.json())
    .then(data => {
        console.log(data.data); // Mảng sản phẩm
        console.log(data.pagination); // Thông tin phân trang
    });

// Tìm kiếm
fetch('/api/products/search/khoai-tay')
    .then(r => r.json())
    .then(data => console.log(data.data));

// Lấy chi tiết
fetch('/api/products/1')
    .then(r => r.json())
    .then(data => console.log(data.data));
```

---

## 📋 Các Tính Năng Vẫn Hoạt Động

| Tính Năng | Trạng Thái |
|-----------|-----------|
| Hiển thị sản phẩm tự động | ✅ |
| Tải thêm (Load more) | ✅ |
| Tìm kiếm sản phẩm | ✅ |
| Lọc theo danh mục | ✅ |
| Lọc theo thương hiệu | ✅ |
| Thêm vào giỏ | ✅ |
| Admin quản lý sản phẩm | ✅ |
| Mua hàng | ✅ |

---

## 🚀 Deployment

1. **Migrate database** (nếu chưa):
   ```bash
   php artisan migrate
   ```

2. **Import dữ liệu sample** (nếu cần):
   - Vào admin → Dashboard
   - Click "Nhập danh mục & sản phẩm"

3. **Test API**:
   ```bash
   curl "http://localhost/api/products"
   ```

4. **Truy cập trang sản phẩm**:
   - http://localhost/san-pham (Client)
   - http://localhost/admin/products (Admin)

---

## 🛠️ Troubleshooting

**Lỗi: "404 Not Found" khi gọi API**
- Kiểm tra file `routes/api.php` đã tồn tại
- Chạy `php artisan route:list` để kiểm tra

**Sản phẩm không hiển thị**
- Kiểm tra `trang_thai = 1` trong database
- Kiểm tra bảng `kho` có dữ liệu không

**Ảnh sản phẩm không hiển thị**
- Kiểm tra file ảnh trong thư mục `public/images/`
- Hoặc dùng URL ảnh trực tuyến

---

## 📝 Ghi Chú
- API trả về JSON (JSON API)
- Tất cả sản phẩm phải có `trang_thai = 1` để hiển thị
- Tự động load cần JavaScript (fetch API)
- Hỗ trợ pagination tự động
