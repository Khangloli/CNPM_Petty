# PHIẾU KHÁM - QUICK REFERENCE

## API Endpoints (từ Backend)

### Base URL: `/api/phieu-kham`

| Method | Endpoint | Mô tả | Middleware |
|--------|----------|-------|-----------|
| GET | `/phieu-kham` | Danh sách (pagination) | `staff.only` |
| POST | `/phieu-kham` | Tạo phiếu khám | `staff.only` |
| GET | `/phieu-kham/{id}` | Chi tiết phiếu khám | `staff.only` |
| PUT/PATCH | `/phieu-kham/{id}` | Cập nhật phiếu khám | `staff.only` |
| DELETE | `/phieu-kham/{id}` | Xóa phiếu khám | `staff.only` |
| GET | `/phieu-kham/thu-cung/{thuCungId}` | Danh sách theo thú cưng | `staff.only` |
| GET | `/phieu-kham/bac-si/{nhanVienId}` | Danh sách theo bác sĩ | `staff.only` |
| GET | `/phieu-kham-hom-nay` | Danh sách hôm nay | `staff.only` |

---

## Validate Rules (từ Backend)

### Tạo/Cập nhật Phiếu Khám

```php
'lich_hen_id' => 'required|exists:lich_hens,id',
'nhiet_do' => 'nullable|numeric|between:30,45',
'can_nang' => 'nullable|numeric|min:0',
'nhip_tim' => 'nullable|integer|between:30,200',
'nhip_tho' => 'nullable|integer|between:5,50',
'ly_do_den_kham' => 'nullable|string|max:255',
'trieu_chung' => 'nullable|string',
'chan_doan' => 'nullable|string',
'ghi_chu' => 'nullable|string',
'loai_chi_dinh' => 'required|in:chi_dinh_can_lam_sang,don_thuoc,hen_tai_kham'
```

---

## Response Status Codes

| Code | Ý nghĩa | Xử lý |
|------|---------|-------|
| 200 | Thành công (GET, PUT, DELETE) | Hiển thị dữ liệu |
| 201 | Tạo thành công (POST) | Hiển thị dữ liệu + thông báo |
| 401 | Chưa xác thực | Redirect login |
| 403 | Không có quyền | Hiển thị lỗi |
| 404 | Không tìm thấy | Hiển thị lỗi 404 |
| 422 | Dữ liệu không hợp lệ | Hiển thị validation errors |
| 500 | Lỗi server | Hiển thị lỗi chung |

---

## Response Data Structure

### List Response (GET /phieu-kham)
```json
{
  "message": "Lấy danh sách phiếu khám thành công",
  "data": [...],
  "pagination": {
    "total": 100,
    "per_page": 15,
    "current_page": 1,
    "last_page": 7
  }
}
```

### Detail Response (GET /phieu-kham/{id})
```json
{
  "success": true,
  "message": "Lấy chi tiết phiếu khám thành công",
  "data": {
    "id": 1,
    "created_at": "22/12/2024 14:30",
    "pet": { ... },
    "owner": { ... },
    "doctor": { ... },
    "examination": { ... },
    "vital_signs": { ... },
    "referral_type": "hen_tai_kham",
    "appointment": { ... },
    "histories": [ ... ],
    "weight_history": [ ... ]
  }
}
```

### Create Response (POST /phieu-kham)
```json
{
  "message": "Thêm phiếu khám thành công",
  "data": { ... },
  "status": 201
}
```

---

## Loại Chỉ định (Referral Types)

| Value | Label | Mô tả |
|-------|-------|-------|
| `chi_dinh_can_lam_sang` | Chỉ định cận lâm sàng | Yêu cầu xét nghiệm, X-quang... |
| `don_thuoc` | Đơn thuốc | Cấp đơn thuốc |
| `hen_tai_kham` | Hẹn tái khám | Lịch hẹn tái khám |

---

## Frontend Files

### Service File
📄 `src/services/phieuKhamService.js`
- Export 8 hàm API
- Xử lý try-catch tự động
- Throw error cho component xử lý

### Component File  
📄 `src/components/Doctor/HoSoBenhAn/ChiTietHoSoBA/index.vue`
- Import từ `phieuKhamService`
- 3 tabs: Lịch sử khám, Dấu hiệu sinh tồn, Cân nặng
- Modal xem chi tiết khám bệnh
- Sidebar thông tin thú cưng + chủ nuôi

---

## State Variables (ChiTietHoSoBA)

| Biến | Loại | Mô tả |
|------|------|-------|
| `loading` | Boolean | Đang tải dữ liệu |
| `error` | String | Thông báo lỗi |
| `phieuKhamId` | Number | ID phiếu khám từ route |
| `patientData` | Object | Thông tin thú cưng + chủ nuôi |
| `examinationData` | Object | Khám lâm sàng |
| `vitalSigns` | Object | Dấu hiệu sinh tồn |
| `medicalHistory` | Array | Lịch sử khám |
| `weightHistory` | Array | Lịch sử cân nặng |
| `activeTab` | String | Tab hiện tại |
| `isDetailModalOpen` | Boolean | Modal mở/đóng |
| `selectedRecord` | Object | Bản ghi được chọn |

---

## Hàm chính

### `fetchData()`
Lấy dữ liệu từ backend khi component mount

```javascript
// Gọi service
const response = await getPhieuKhamDetail(phieuKhamId)

// Kiểm tra response
if (!res.success) error.value = res.message

// Map dữ liệu từ response
patientData.value = { ... }
examinationData.value = { ... }
vitalSigns.value = { ... }
medicalHistory.value = [ ... ]
weightHistory.value = [ ... ]
```

### `calculateWeightChart()`
Tính toán dữ liệu cho biểu đồ cân nặng
- Lấy min/max từ weightHistory
- Tính toán height dựa trên range
- Trả về mảng cho template

### `openDetailModal(record)`
Mở modal xem chi tiết khám bệnh
```javascript
selectedRecord.value = record
isDetailModalOpen.value = true
```

### `getReferralTypeLabel(type)`
Chuyển đổi loại chỉ định sang tiếng Việt
```javascript
'chi_dinh_can_lam_sang' => 'Chỉ định cận lâm sàng'
'don_thuoc' => 'Đơn thuốc'
'hen_tai_kham' => 'Hẹn tái khám'
```

---

## Template Sections

### 1. Back Button
Nút quay lại danh sách, gọi `goBack()`

### 2. Loading State
Hiển thị spinner khi `loading === true`

### 3. Error State
Hiển thị lỗi + nút "Thử lại" nếu có `error`

### 4. Sidebar
- Ảnh thú cưng
- Tên + loại
- Member/Khách vãng lai badge
- Thông tin sinh học
- Chủ nuôi

### 5. Main Content
**Tab 1: Lịch sử khám**
- Timeline-style
- Ngày, giờ, lý do, bác sĩ
- Triệu chứng, chẩn đoán, điều trị
- Nút "Xem chi tiết"

**Tab 2: Dấu hiệu sinh tồn**
- Grid 4 dấu hiệu
- Khám lâm sàng
- Loại chỉ định
- Ghi chú

**Tab 3: Cân nặng**
- Biểu đồ cột
- Bảng lịch sử
- Tính thay đổi

### 6. Modal Chi tiết
- Header: tiêu đề + ngày giờ
- Thông tin khám
- Triệu chứng
- Chẩn đoán
- Điều trị
- Cân nặng

---

## CSS Classes Chính

### Colors
- `text-[#101828]` - Xám tối (primary text)
- `text-[#4a5565]` - Xám nhạt (secondary text)
- `text-[#717182]` - Xám placeholder
- `bg-[#f3f3f5]` - Nền input
- `border-[#bedbff]` - Border xanh nhạt

### Responsive
- `w-[357.664px]` - Sidebar width fixed
- `flex-1` - Main content grow
- `grid-cols-2` - 2 cột grid

### Components
- `rounded-[14px]` - Border radius chính
- `shadow-sm` - Bóng nhẹ
- `border border-gray-300` - Border standard

---

## Error Handling

```javascript
try {
  const response = await getPhieuKhamDetail(id)
  if (!response.success) {
    error.value = response.message
  } else {
    // Process data
  }
} catch (err) {
  if (err.response?.status === 401) {
    error.value = 'Phiên đăng nhập hết hạn'
  } else if (err.response?.status === 403) {
    error.value = 'Không có quyền truy cập'
  } else if (err.response?.status === 404) {
    error.value = 'Không tìm thấy phiếu khám'
  } else {
    error.value = 'Lỗi khi tải dữ liệu'
  }
}
```

---

## Testing Checklist

- [ ] Mở component với ID hợp lệ
- [ ] Kiểm tra dữ liệu hiển thị đúng
- [ ] Click nút "Xem chi tiết" → modal mở
- [ ] Chuyển đổi tabs → dữ liệu đúng
- [ ] Test với dữ liệu null/empty
- [ ] Kiểm tra biểu đồ cân nặng
- [ ] Test lỗi API (401, 403, 404, 500)
- [ ] Kiểm tra responsive trên mobile

---

## Ghi chú

1. **Nullable Fields**: Sử dụng `??` để xử lý null
2. **Image Fallback**: Placeholder nếu ảnh không tải
3. **Date Format**: `dd/m/Y H:i` từ backend
4. **Referral Types**: 3 loại chỉ định cố định
5. **Weight Chart**: Min/max auto-scale
6. **Middleware**: `staff.only` - chỉ staff+admin
7. **Pagination**: List endpoints có pagination
8. **Service Pattern**: Sử dụng service thay vì axios trực tiếp
