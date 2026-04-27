# INTEGRATION EXAMPLE - Xem Chi tiết từ Danh sách

## Cách kết nối danh sách hồ sơ bệnh án với chi tiết

### 1. Trong List Component (index.vue)

Thêm event click để navigate tới detail page:

```vue
<template>
  <!-- Danh sách phiếu khám -->
  <div class="grid gap-4">
    <div 
      v-for="phieu in phieuKhamList" 
      :key="phieu.id"
      @click="viewDetail(phieu.id)"
      class="p-4 border rounded-lg cursor-pointer hover:bg-gray-50 transition"
    >
      <h3>{{ phieu.lichHen?.thuCung?.ten }}</h3>
      <p>{{ phieu.created_at }}</p>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

const viewDetail = (phieuKhamId) => {
  // Navigate tới detail page
  router.push(`/doctor/benh-an/${phieuKhamId}`)
}
</script>
```

### 2. Router Configuration

Thêm route trong `src/router/routes.js`:

```javascript
{
  path: '/doctor',
  component: DoctorLayout,
  meta: { requiresAuth: true, role: 'staff' },
  children: [
    {
      path: 'benh-an',
      name: 'medical-records',
      component: () => import('@/components/Doctor/HoSoBenhAn/index.vue')
    },
    {
      path: 'benh-an/:id',
      name: 'medical-record-detail',
      component: () => import('@/components/Doctor/HoSoBenhAn/ChiTietHoSoBA/index.vue'),
      meta: { requiresAuth: true, role: 'staff' }
    }
  ]
}
```

### 3. Cấu trúc URL

```
/doctor/benh-an           # Danh sách
/doctor/benh-an/1         # Chi tiết phiếu khám ID 1
/doctor/benh-an/42        # Chi tiết phiếu khám ID 42
```

### 4. Sử dụng Service trong List Component

```javascript
import { getAllPhieuKham } from '@/services/phieuKhamService'

const phieuKhamList = ref([])

const loadList = async () => {
  try {
    const response = await getAllPhieuKham(page.value, 15)
    phieuKhamList.value = response.data
  } catch (err) {
    console.error('Lỗi:', err)
  }
}
```

### 5. Nút Xem Chi tiết trong Bảng

```vue
<table>
  <tbody>
    <tr v-for="phieu in phieuKhamList" :key="phieu.id">
      <td>{{ phieu.lichHen?.thuCung?.ten }}</td>
      <td>{{ phieu.lichHen?.khachHang?.ho_ten }}</td>
      <td>{{ phieu.created_at }}</td>
      <td>
        <button 
          @click="router.push(`/doctor/benh-an/${phieu.id}`)"
          class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
        >
          Xem chi tiết
        </button>
      </td>
    </tr>
  </tbody>
</table>
```

---

## Luồng dữ liệu hoàn chỉnh

```
┌─────────────────────┐
│   Danh sách BeA     │ (HoSoBenhAn/index.vue)
│  - Load list        │
│  - Hiển thị danh sách│
│  - Click row        │
└──────────┬──────────┘
           │ router.push(
           │  /doctor/benh-an/:id
           │ )
           ▼
┌─────────────────────┐
│   Router            │
│  - Chuyển hướng URL │
│  - Trích ID từ URL  │
└──────────┬──────────┘
           │ route.params.id
           ▼
┌─────────────────────────────────────┐
│   ChiTietHoSoBA/index.vue           │
│  - onMounted()                      │
│  - getPhieuKhamDetail(id)           │
└──────────┬────────────────────────┬─┘
           │                        │
           │ Service               │ Routes Back
           ▼                        │
┌─────────────────────┐             │
│  phieuKhamService   │             │
│  - getPhieuKhamDetail│            │
└──────────┬──────────┘             │
           │ api.get(               │
           │  /phieu-kham/id        │
           │ )                      │
           ▼                        │
┌─────────────────────┐             │
│   Backend API       │             │
│  /phieu-kham/:id    │             │
│  Middleware: staff.only
└──────────┬──────────┘             │
           │ Response               │
           ▼                        │
┌────────────────────────────────────┐
│   ChiTietHoSoBA/index.vue          │
│  - Render UI                       │
│  - 3 Tabs + Sidebar                │
│  - Modal chi tiết                  │
└────────────────────┬───────────────┘
                     │ click Back
                     ▼
                (Quay lại danh sách)
```

---

## Dữ liệu flow chi tiết

### Backend gửi:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "pet": { "name": "Miu", ... },
    "owner": { "full_name": "Nguyễn A", ... },
    "vital_signs": { "weight": 4.5, ... },
    "histories": [ ... ],
    "weight_history": [ ... ]
  }
}
```

### Frontend map sang:
```javascript
patientData.value = {
  name: data.pet.name,          // "Miu"
  ownerName: data.owner.full_name, // "Nguyễn A"
  latest_weight: data.vital_signs.weight // 4.5
}

vitalSigns.value = data.vital_signs
medicalHistory.value = data.histories
weightHistory.value = data.weight_history
```

### UI hiển thị:
```
Sidebar:
  [Ảnh] Miu (Mèo)
  Member
  Giống: Mèo Ba Tư
  Chủ nuôi: Nguyễn A
  SĐT: 0123456789

Main:
  Tab 1: Lịch sử khám (6 bản ghi)
  Tab 2: Dấu hiệu sinh tồn
         - Nhiệt độ: 38.5°C
         - Cân nặng: 4.5kg
         - Nhịp tim: 120bpm
         - Nhịp thở: 30/phút
  Tab 3: Cân nặng (Biểu đồ + Bảng)
```

---

## Xử lý trường hợp đặc biệt

### Nếu phiếu khám không tồn tại
```javascript
// Backend: 404 Not Found
// Frontend error message:
"Không tìm thấy phiếu khám này."

// User có thể click "Thử lại"
// hoặc quay lại danh sách
```

### Nếu chưa đăng nhập
```javascript
// Backend: 401 Unauthorized
// Frontend error message:
"Phiên đăng nhập hết hạn. Vui lòng đăng nhập lại."

// Redirect login page
```

### Nếu không có quyền
```javascript
// Backend: 403 Forbidden
// Frontend error message:
"Bạn không có quyền truy cập."

// Chỉ staff/admin mới vào được
```

### Nếu dữ liệu bị lỗi
```javascript
// Backend: 422 Validation Error
// Frontend error message:
"Dữ liệu không hợp lệ"

// Hiển thị chi tiết validation errors
```

---

## Testing Scenario

### Scenario 1: Happy Path
1. ✅ Mở danh sách hồ sơ bệnh án
2. ✅ Click vào 1 bản ghi
3. ✅ Trang detail load thành công
4. ✅ Hiển thị tất cả thông tin
5. ✅ Click tab → dữ liệu đúng
6. ✅ Click modal → chi tiết hiển thị
7. ✅ Click "Quay lại" → danh sách

### Scenario 2: Invalid ID
1. ✅ Trực tiếp truy cập URL: `/doctor/benh-an/99999`
2. ✅ Xảy ra lỗi 404
3. ✅ Hiển thị: "Không tìm thấy phiếu khám này"
4. ✅ Nút "Quay lại" hoạt động

### Scenario 3: Unauthorized
1. ✅ Khách hàng cố gắng truy cập
2. ✅ Xảy ra lỗi 403
3. ✅ Hiển thị: "Không có quyền truy cập"

### Scenario 4: Network Error
1. ✅ Server bị lỗi (500)
2. ✅ Hiển thị: "Đã xảy ra lỗi"
3. ✅ Nút "Thử lại" có thể thử lại

---

## Code Snippet - Quick Copy

### 1. Import service
```javascript
import { getPhieuKhamDetail, getAllPhieuKham } from '@/services/phieuKhamService'
```

### 2. Navigate từ list
```javascript
const router = useRouter()
const goToDetail = (id) => router.push(`/doctor/benh-an/${id}`)
```

### 3. Fetch data trong detail
```javascript
const id = route.params.id
const response = await getPhieuKhamDetail(id)
const { pet, owner, vital_signs, histories, weight_history } = response.data
```

### 4. Map data vào state
```javascript
patientData.value = {
  name: pet.name,
  ownerName: owner.full_name,
  ownerPhone: owner.phone,
  // ... other fields
}
vitalSigns.value = vital_signs
medicalHistory.value = histories
weightHistory.value = weight_history
```

### 5. Render tab
```vue
<div class="flex gap-1 mb-6">
  <button 
    v-for="tab in tabs" 
    :key="tab.id"
    @click="activeTab = tab.id"
    :class="{ 'bg-blue-600 text-white': activeTab === tab.id }"
  >
    {{ tab.label }}
  </button>
</div>
```

---

## Performance Tips

1. **Lazy Load Images**: Sử dụng `loading="lazy"` cho ảnh thú cưng
2. **Memoize Charts**: Cache dữ liệu biểu đồ nếu không thay đổi
3. **Pagination**: Danh sách phiếu khám dùng pagination (15/page)
4. **Error Boundaries**: Wrap component với error handler
5. **Preload Detail**: Prefetch detail khi hover vào list item

---

## SEO & Meta Tags

Nếu cần add meta tags trong detail page:

```javascript
useHead({
  title: `Hồ sơ bệnh án - ${patientData.value.name}`,
  meta: [
    { name: 'description', content: `Chi tiết hồ sơ bệnh án của ${patientData.value.name}` }
  ]
})
```

---

## Accessibility (A11y)

```vue
<!-- ARIA labels -->
<button @click="goBack" aria-label="Quay lại danh sách">
  <ArrowLeftIcon />
</button>

<!-- Focus management -->
<div ref="mainContent" tabindex="-1">
  <!-- Content -->
</div>

<!-- Semantic HTML -->
<section>
  <h2>Lịch sử khám</h2>
  <article v-for="record in medicalHistory" :key="record.id">
    <!-- Medical record -->
  </article>
</section>
```

---

## Next Steps

1. ✅ Tạo `phieuKhamService.js` - DONE
2. ✅ Cập nhật `ChiTietHoSoBA/index.vue` - DONE
3. ⏳ Thêm routes vào `router/routes.js`
4. ⏳ Test với dữ liệu thực
5. ⏳ Cải thiện responsive design
6. ⏳ Thêm animation/transition
7. ⏳ Xuất PDF (optional)
8. ⏳ In hồ sơ bệnh án (optional)
