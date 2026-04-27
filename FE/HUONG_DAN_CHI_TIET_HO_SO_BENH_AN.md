# Hướng dẫn Xem Chi tiết Hồ sơ Bệnh án (PhieuKham)

## 📋 Tổng quan
Tính năng này cho phép người dùng (nhân viên/bác sĩ) xem chi tiết hồ sơ bệnh án của thú cưng, bao gồm:
- Thông tin thú cưng và chủ nuôi
- Lịch sử khám bệnh
- Dấu hiệu sinh tồn lần khám hiện tại
- Lịch sử cân nặng và biểu đồ theo dõi

---

## 🏗️ Cấu trúc thư mục

```
src/
├── components/
│   └── Doctor/
│       └── HoSoBenhAn/
│           ├── index.vue              # Danh sách hồ sơ bệnh án
│           └── ChiTietHoSoBA/
│               └── index.vue          # Chi tiết hồ sơ bệnh án ✨ MỚI
├── services/
│   └── phieuKhamService.js           # API service ✨ MỚI
└── router/
    └── routes.js                      # Định tuyến
```

---

## 🔧 Các thành phần được tạo/cập nhật

### 1. **phieuKhamService.js** (Tệp mới)
Dịch vụ API để tương tác với backend endpoint `/phieu-kham`

**Các hàm chính:**
```javascript
// Lấy danh sách phiếu khám (pagination)
getAllPhieuKham(page = 1, perPage = 15)

// Lấy chi tiết phiếu khám
getPhieuKhamDetail(id)

// Tạo phiếu khám mới
createPhieuKham(data)

// Cập nhật phiếu khám
updatePhieuKham(id, data)

// Xóa phiếu khám
deletePhieuKham(id)

// Lấy phiếu khám theo thú cưng
getPhieuKhamByPet(thuCungId)

// Lấy phiếu khám theo bác sĩ
getPhieuKhamByDoctor(nhanVienId, page, perPage)

// Lấy phiếu khám hôm nay
getTodayExaminations()
```

### 2. **ChiTietHoSoBA/index.vue** (Cập nhật)
Component xem chi tiết hồ sơ bệnh án

**Cập nhật chính:**
- Sử dụng `phieuKhamService` thay vì `axios` trực tiếp
- Thêm tab "Dấu hiệu sinh tồn" để xem chi tiết khám lâm sàng
- Hiển thị đầy đủ thông tin: nhiệt độ, cân nặng, nhịp tim, nhịp thở
- Cải thiện modal chi tiết khám bệnh
- Hỗ trợ hiển thị lịch sử cân nặng và biểu đồ

---

## 📊 Cấu trúc dữ liệu Response từ Backend

```json
{
  "success": true,
  "message": "Lấy chi tiết phiếu khám thành công",
  "data": {
    "id": 1,
    "created_at": "22/12/2024 14:30",
    
    "pet": {
      "id": 1,
      "image": "url_to_image",
      "name": "Mèo Miu",
      "species": "Mèo",
      "breed": "Mèo Ba Tư",
      "age": 2,
      "gender": "Đực",
      "color": "Cam",
      "note": "Ghi chú về thú cưng"
    },
    
    "owner": {
      "id": 1,
      "full_name": "Nguyễn Văn A",
      "phone": "0123456789",
      "address": "123 Đường ABC, TP HCM",
      "email": "abc@example.com",
      "type": "member" // hoặc "khach_vang_lai"
    },
    
    "doctor": {
      "id": 1,
      "name": "BS. Trần Thị B",
      "specialization": "Phẫu thuật thú y"
    },
    
    "examination": {
      "reason": "Tiêm phòng",
      "symptoms": "Không có triệu chứng",
      "diagnosis": "Khỏe mạnh",
      "notes": "Tiêm vắc-xin định kỳ"
    },
    
    "vital_signs": {
      "temperature": 38.5,
      "weight": 4.5,
      "heart_rate": 120,
      "respiratory_rate": 30
    },
    
    "referral_type": "hen_tai_kham",
    
    "appointment": {
      "id": 1,
      "date": "22/12/2024",
      "time": "14:00",
      "status": "completed"
    },
    
    "histories": [
      {
        "id": 1,
        "date": "22/12/2024",
        "time": "14:30",
        "reason": "Tiêm phòng",
        "doctor_name": "BS. Trần Thị B",
        "symptoms": "Không có triệu chứng",
        "diagnosis": "Khỏe mạnh",
        "treatment": "Tiêm vắc-xin",
        "weight": 4.5
      }
    ],
    
    "weight_history": [
      {
        "date": "11/2024",
        "value": 4.3
      },
      {
        "date": "12/2024",
        "value": 4.5
      }
    ]
  }
}
```

---

## 🎨 Giao diện - Các Tab

### Tab 1: **Lịch sử khám** (History)
- Hiển thị danh sách tất cả các lần khám
- Timeline-style với ngày, giờ, lý do khám, bác sĩ
- Nút "Xem chi tiết" mở modal
- Hiển thị triệu chứng, chẩn đoán, điều trị

### Tab 2: **Dấu hiệu sinh tồn** (Vital Signs)
- Grid hiển thị 4 dấu hiệu chính:
  - 🌡️ Nhiệt độ (°C)
  - ⚖️ Cân nặng (kg)
  - ❤️ Nhịp tim (bpm)
  - 💨 Nhịp thở (lần/phút)
- Thông tin khám lâm sàng bên phải:
  - Lý do đến khám
  - Triệu chứng
  - Chẩn đoán
  - Loại chỉ định
  - Ghi chú

### Tab 3: **Cân nặng** (Weight)
- Biểu đồ cột động cho lịch sử cân nặng
- Bảng chi tiết với cột: Tháng/Năm, Cân nặng, Thay đổi
- Tính toán tự động sự thay đổi cân nặng so với lần trước

---

## 🔄 Flow dữ liệu

```
ChiTietHoSoBA/index.vue
  │
  ├─> onMounted()
  │   └─> fetchData()
  │       └─> getPhieuKhamDetail(id)
  │           └─> phieuKhamService.js
  │               └─> api.get('/phieu-kham/{id}')
  │                   └─> Backend API
  │
  ├─> Xử lý response
  │   ├─> patientData (thú cưng + chủ nuôi)
  │   ├─> examinationData (khám lâm sàng)
  │   ├─> vitalSigns (dấu hiệu sinh tồn)
  │   ├─> medicalHistory (lịch sử khám)
  │   └─> weightHistory (lịch sử cân nặng)
  │
  └─> Render giao diện
      ├─> Sidebar: thông tin thú cưng
      └─> Main: các tab chi tiết
```

---

## 🔐 Middleware & Quyền hạn

Tất cả endpoints `/phieu-kham` được bảo vệ bởi middleware `staff.only`, nghĩa là:
- ✅ Nhân viên (NhanVien) có thể xem
- ✅ Admin có thể xem
- ❌ Khách hàng bình thường không thể xem

---

## 📝 Cách sử dụng

### 1. Import service
```javascript
import { getPhieuKhamDetail } from '@/services/phieuKhamService'
```

### 2. Gọi hàm lấy dữ liệu
```javascript
const response = await getPhieuKhamDetail(phieuKhamId)
```

### 3. Xử lý response
```javascript
if (response.success) {
  const data = response.data
  // Sử dụng dữ liệu
}
```

### 4. Xử lý lỗi
```javascript
catch (err) {
  // Xử lý lỗi 401, 403, 404, 500...
}
```

---

## 🚨 Xử lý lỗi

Component xử lý các trường hợp lỗi sau:
- **401**: Phiên đăng nhập hết hạn
- **403**: Không có quyền truy cập
- **404**: Không tìm thấy phiếu khám
- **500**: Lỗi server
- **Lỗi khác**: Thông báo lỗi tổng quát

---

## 🔄 Cập nhật định tuyến (Routes)

Thêm route xem chi tiết nếu chưa có:

```javascript
// In file router/routes.js
{
  path: 'benh-an/:id',
  component: () => import('@/components/Doctor/HoSoBenhAn/ChiTietHoSoBA/index.vue'),
  meta: { requiresAuth: true, role: 'staff' }
}
```

---

## 📦 Dependencies

- **Vue 3**: Core framework
- **Vue Router**: Navigation
- **Axios**: HTTP requests (thông qua `api` utils)
- **Tailwind CSS**: Styling

---

## 🎯 Tính năng có thể mở rộng

1. **Xuất PDF** - In hồ sơ bệnh án
2. **Biểu đồ nâng cao** - Chart.js, ECharts cho dấu hiệu sinh tồn
3. **Lịch sử ảnh** - Hình ảnh y tế, X-quang
4. **Ghi chú chi tiết** - Editor rich text cho chẩn đoán
5. **So sánh lịch sử** - Comparision giữa các lần khám
6. **Đẩy thông báo** - Gửi thông báo cho chủ nuôi

---

## 💡 Lưu ý quan trọng

1. **Image Fallback**: Nếu ảnh thú cưng không tải được, sẽ hiển thị placeholder
2. **Dữ liệu nullable**: Nhiều trường có thể null, cần kiểm tra bằng `??` hoặc `||`
3. **Pagination**: Lịch sử cân nặng không phân trang, lấy tất cả
4. **Format ngày tháng**: Backend trả `dd/m/Y H:i`, frontend hiển thị nguyên vẹn
5. **Biểu đồ cân nặng**: Tính toán min/max để scale đúng

---

## ✅ Checklist triển khai

- [x] Tạo file `phieuKhamService.js`
- [x] Cập nhật `ChiTietHoSoBA/index.vue`
- [x] Thêm tab "Dấu hiệu sinh tồn"
- [x] Cải thiện modal chi tiết
- [x] Thêm hàm `getReferralTypeLabel()`
- [ ] Kiểm tra routing
- [ ] Kiểm tra middleware `staff.only`
- [ ] Test với dữ liệu thực
- [ ] Cải thiện responsive design nếu cần
- [ ] Thêm animation/transition

---

## 📞 Hỗ trợ

Nếu gặp vấn đề:
1. Kiểm tra console log lỗi
2. Verify API endpoint trong `api.js`
3. Kiểm tra response format từ backend
4. Xác nhận middleware `staff.only`
