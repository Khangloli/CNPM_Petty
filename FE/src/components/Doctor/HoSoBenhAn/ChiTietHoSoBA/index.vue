<template>
  <div class="w-full h-full px-8 py-6">
    <!-- Back Button -->
    <button
      @click="goBack"
      class="h-9 rounded-lg flex items-center gap-2 px-3 mb-6 hover:bg-gray-50 transition-colors"
    >
      <ArrowLeftIcon class="w-5 h-5" />
      <span class="text-sm font-medium text-gray-900">
        Quay lại danh sách
      </span>
    </button>

    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center h-96">
      <div class="text-lg text-gray-500">Đang tải hồ sơ bệnh án...</div>
    </div>

    <!-- Error -->
    <div v-else-if="error" class="text-center py-10">
      <p class="text-red-600 text-lg mb-4 font-medium">{{ error }}</p>
      <button
        @click="fetchData"
        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium"
      >
        Thử lại
      </button>
    </div>

    <!-- Main Content -->
    <div v-else class="flex gap-6">
      <!-- Left Sidebar - Patient Info -->
      <div class="w-[357.664px] flex-shrink-0">
        <div class="bg-white border border-gray-300 rounded-[14px] p-px shadow-sm">
          <!-- Header -->
          <div class="p-6 flex flex-col gap-4 items-center">
            <div class="w-32 h-32 rounded-full border-4 border-[#bedbff] shadow-lg overflow-hidden">
              <img
                :src="patientData.image || fallbackImage"
                alt="Ảnh thú cưng"
                class="w-full h-full object-cover rounded-full"
                @error="handleImageError"
              />
            </div>

            <h2 class="text-2xl font-normal text-neutral-950">
              {{ patientData.name }}
            </h2>

            <p class="text-base text-[#4a5565] text-center">
              ({{ patientData.species }})
            </p>

            <div
              :class="[
                'px-3 py-1 rounded-lg border flex items-center gap-2',
                patientData.type === 'member'
                  ? 'bg-blue-100 border-[#bedbff]'
                  : 'bg-gray-100 border-gray-200',
              ]"
            >
              <span
                :class="[
                  'text-xs font-medium',
                  patientData.type === 'member' ? 'text-[#1447e6]' : 'text-[#364153]',
                ]"
              >
                {{ patientData.type === 'member' ? 'Member' : 'Khách hàng' }}
              </span>
            </div>
          </div>

          <!-- Details -->
          <div class="px-6 pb-6 flex flex-col gap-4">
            <!-- Ghi chú -->
            <div v-if="patientData.note" class="bg-orange-50 border-2 border-orange-300 rounded-[10px] p-4">
              <div class="flex items-center gap-2 mb-2">
                <span class="text-base font-semibold text-orange-800">Ghi Chú</span>
              </div>
              <p class="text-sm text-orange-700">{{ patientData.note }}</p>
            </div>

            <div class="h-px bg-gray-200"></div>

            <!-- Thông tin sinh học -->
            <div class="flex flex-col gap-3">
              <h3 class="text-base font-medium text-[#101828]">Thông tin Sinh học</h3>
              <div class="space-y-2">
                <div class="flex justify-between">
                  <span class="text-sm text-[#4a5565]">Giống:</span>
                  <span class="text-sm font-bold text-neutral-950">{{ patientData.breed || '-' }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-sm text-[#4a5565]">Tuổi:</span>
                  <span class="text-sm font-bold text-neutral-950">{{ patientData.age ? `${patientData.age} tuổi` : '-' }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-sm text-[#4a5565]">Giới tính:</span>
                  <span class="text-sm font-bold text-neutral-950">{{ patientData.gender }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-sm text-[#4a5565]">Cân nặng mới nhất:</span>
                  <span class="text-sm font-bold text-green-600">
                    {{ patientData.latest_weight ? `${patientData.latest_weight} kg` : '-' }}
                  </span>
                </div>
              </div>
            </div>

            <div class="h-px bg-gray-200"></div>

            <!-- Chủ nuôi -->
            <div class="flex flex-col gap-3">
              <h3 class="text-base font-medium text-[#101828]">Chủ nuôi</h3>
              <div class="space-y-3">
                <div class="flex items-center gap-2">
                  <span class="text-sm text-neutral-950 font-medium">{{ patientData.ownerName }}</span>
                </div>
                <div class="flex items-center gap-2">
                  <a
                    v-if="patientData.ownerPhone"
                    :href="`tel:${patientData.ownerPhone}`"
                    class="text-sm text-blue-600 hover:underline"
                  >
                    {{ patientData.ownerPhone }}
                  </a>
                  <span v-else class="text-sm text-gray-500">-</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="text-sm text-[#4a5565]">{{ patientData.ownerAddress || '-' }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Content - Medical Records -->
      <div class="flex-1">
        <div class="bg-white border border-gray-300 rounded-[14px] px-6 py-6 shadow-sm">
          <h2 class="text-base font-normal text-neutral-950 mb-6">Hồ sơ Bệnh án</h2>

          <!-- Tabs -->
          <div class="bg-gray-100 rounded-lg p-1 flex gap-1 mb-6">
            <button
              v-for="tab in tabs"
              :key="tab.id"
              @click="activeTab = tab.id"
              :class="[
                'flex-1 h-9 rounded-lg flex items-center justify-center text-sm font-medium transition-colors',
                activeTab === tab.id ? 'bg-white shadow-sm' : 'hover:bg-gray-50 text-gray-700'
              ]"
            >
              {{ tab.label }}
            </button>
          </div>

          <!-- Tab Content -->
          <div>
            <!-- Lịch sử khám -->
            <div v-show="activeTab === 'history'">
              <div v-if="medicalHistory.length === 0" class="text-center text-gray-500 py-10">
                Chưa có lịch sử khám bệnh
              </div>
              <div v-else class="space-y-8">
                <div
                  v-for="(record, index) in medicalHistory"
                  :key="index"
                  class="relative pl-8"
                >
                  <div class="absolute left-0 top-1 w-6 h-6 bg-blue-600 border-4 border-white rounded-full shadow"></div>
                  <div
                    v-if="index < medicalHistory.length - 1"
                    class="absolute left-3 top-8 w-0.5 h-full bg-gray-300"
                  ></div>

                  <div class="bg-white border border-gray-300 border-l-4 border-l-blue-600 rounded-[14px] p-6 shadow-sm">
                    <div class="flex justify-between items-start mb-6">
                      <div>
                        <div class="flex items-center gap-3 text-sm text-gray-600 mb-1">
                          <span class="font-medium text-[#101828]">{{ record.date }}</span>
                          <span>{{ record.time }}</span>
                        </div>
                        <h3 class="text-lg font-normal text-neutral-950">{{ record.title }}</h3>
                      </div>
                      <div class="bg-green-50 border border-green-300 rounded-lg px-3 py-1">
                        <span class="text-xs font-medium text-green-800">Hoàn thành</span>
                      </div>
                    </div>

                    <div class="space-y-4">
                      <div>
                        <span class="text-sm text-[#4a5565]">Bác sĩ:</span>
                        <span class="text-sm font-bold text-neutral-950 ml-2">{{ record.doctor_name }}</span>
                      </div>
                      <div v-if="record.symptoms">
                        <span class="text-sm text-[#4a5565]">Triệu chứng:</span>
                        <p class="text-base text-[#101828] mt-1">{{ record.symptoms }}</p>
                      </div>
                      <div>
                        <span class="text-sm text-[#4a5565]">Chẩn đoán:</span>
                        <p class="text-base text-[#101828] mt-1">{{ record.diagnosis || 'Không có ghi nhận' }}</p>
                      </div>
                      <div>
                        <span class="text-sm text-[#4a5565]">Điều trị / Ghi chú:</span>
                        <p class="text-base text-[#101828] mt-1">{{ record.treatment || 'Không có ghi nhận' }}</p>
                      </div>
                      <button
                        @click="openDetailModal(record)"
                        class="mt-4 bg-white border border-gray-300 rounded-lg h-8 px-4 text-sm font-medium hover:bg-gray-50 transition"
                      >
                        Xem chi tiết
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Dấu hiệu sinh tồn -->
            <div v-show="activeTab === 'vital_signs'">
              <div class="space-y-6">
                <!-- Thông tin khám lâm sàng hiện tại -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-[14px] p-6">
                  <h3 class="text-lg font-semibold text-neutral-950 mb-6">Khám lâm sàng lần này</h3>
                  
                  <div class="grid grid-cols-2 gap-6 mb-6">
                    <!-- Dấu hiệu sinh tồn -->
                    <div class="space-y-4">
                      <div class="flex items-center justify-between bg-white rounded-lg p-4">
                        <div>
                          <span class="text-sm text-[#4a5565] block">Nhiệt độ</span>
                          <span class="text-2xl font-bold text-neutral-950">{{ vitalSigns.temperature ?? '-' }}</span>
                          <span class="text-xs text-[#4a5565]">°C</span>
                        </div>
                        <div class="text-3xl">🌡️</div>
                      </div>

                      <div class="flex items-center justify-between bg-white rounded-lg p-4">
                        <div>
                          <span class="text-sm text-[#4a5565] block">Cân nặng</span>
                          <span class="text-2xl font-bold text-green-600">{{ vitalSigns.weight ?? '-' }}</span>
                          <span class="text-xs text-[#4a5565]">kg</span>
                        </div>
                        <div class="text-3xl">⚖️</div>
                      </div>

                      <div class="flex items-center justify-between bg-white rounded-lg p-4">
                        <div>
                          <span class="text-sm text-[#4a5565] block">Nhịp tim</span>
                          <span class="text-2xl font-bold text-red-600">{{ vitalSigns.heart_rate ?? '-' }}</span>
                          <span class="text-xs text-[#4a5565]">bpm</span>
                        </div>
                        <div class="text-3xl">❤️</div>
                      </div>

                      <div class="flex items-center justify-between bg-white rounded-lg p-4">
                        <div>
                          <span class="text-sm text-[#4a5565] block">Nhịp thở</span>
                          <span class="text-2xl font-bold text-orange-600">{{ vitalSigns.respiratory_rate ?? '-' }}</span>
                          <span class="text-xs text-[#4a5565]">lần/phút</span>
                        </div>
                        <div class="text-3xl">💨</div>
                      </div>
                    </div>

                    <!-- Khám lâm sàng -->
                    <div class="space-y-4">
                      <div class="bg-white rounded-lg p-4">
                        <span class="text-sm text-[#4a5565] block mb-2">Lý do đến khám</span>
                        <p class="text-base text-neutral-950">{{ examinationData.reason || 'Chưa ghi nhận' }}</p>
                      </div>

                      <div class="bg-white rounded-lg p-4">
                        <span class="text-sm text-[#4a5565] block mb-2">Triệu chứng</span>
                        <p class="text-base text-neutral-950">{{ examinationData.symptoms || 'Chưa ghi nhận' }}</p>
                      </div>

                      <div class="bg-white rounded-lg p-4">
                        <span class="text-sm text-[#4a5565] block mb-2">Chẩn đoán</span>
                        <p class="text-base text-neutral-950 font-medium">{{ examinationData.diagnosis || 'Chưa ghi nhận' }}</p>
                      </div>

                      <div class="bg-white rounded-lg p-4">
                        <span class="text-sm text-[#4a5565] block mb-2">Loại chỉ định</span>
                        <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-lg">
                          {{ getReferralTypeLabel(examinationData.referral_type) }}
                        </span>
                      </div>
                    </div>
                  </div>

                  <!-- Ghi chú -->
                  <div v-if="examinationData.notes" class="bg-white rounded-lg p-4 border-l-4 border-l-yellow-500">
                    <span class="text-sm text-[#4a5565] block mb-2">Ghi chú</span>
                    <p class="text-base text-neutral-950">{{ examinationData.notes }}</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Cân nặng -->
            <div v-show="activeTab === 'weight'">
              <div v-if="weightHistory.length === 0" class="text-center text-gray-500 py-10">
                Chưa có dữ liệu cân nặng
              </div>
              <div v-else class="space-y-6">
                <!-- Biểu đồ -->
                <div class="bg-gradient-to-r from-green-50 to-blue-50 border border-green-200 rounded-[10px] p-6">
                  <h3 class="text-base font-medium text-[#101828] mb-4">Biểu đồ Cân nặng</h3>
                  <div class="flex items-end justify-between h-64 px-4">
                    <div
                      v-for="point in weightChart"
                      :key="point.date"
                      class="flex-1 flex flex-col items-center"
                    >
                      <span class="text-sm font-medium mb-2">{{ point.weight }} kg</span>
                      <div
                        class="w-full bg-gradient-to-t from-blue-600 to-blue-400 rounded-t-lg transition-all"
                        :style="{ height: point.height }"
                      ></div>
                      <span class="text-xs text-gray-600 mt-2">{{ point.date }}</span>
                    </div>
                  </div>
                </div>

                <!-- Bảng lịch sử -->
                <div class="border border-gray-300 rounded-[10px] overflow-hidden">
                  <table class="w-full">
                    <thead class="bg-gray-100">
                      <tr class="h-11">
                        <th class="text-left px-4 text-sm font-bold text-[#364153]">Tháng/Năm</th>
                        <th class="text-left px-4 text-sm font-bold text-[#364153]">Cân nặng</th>
                        <th class="text-left px-4 text-sm font-bold text-[#364153]">Thay đổi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="w in weightHistory" :key="w.date" class="border-t h-11">
                        <td class="px-4 text-sm">{{ w.date }}</td>
                        <td class="px-4 text-sm font-bold">{{ w.weight.toFixed(1) }} kg</td>
                        <td class="px-4 text-sm" :class="{ 'text-red-600': w.change?.startsWith('-'), 'text-green-600': w.change && !w.change.startsWith('-') && w.change !== '-' }">
                          {{ w.change || '-' }}
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal chi tiết khám bệnh -->
    <div v-if="isDetailModalOpen" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-xl max-w-3xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
        <!-- Header Modal -->
        <div class="sticky top-0 bg-white border-b border-gray-200 px-8 py-6 flex justify-between items-center">
          <div>
            <h2 class="text-2xl font-semibold text-neutral-950">Chi tiết khám bệnh</h2>
            <p class="text-sm text-gray-500 mt-1">{{ selectedRecord?.date }} - {{ selectedRecord?.time }}</p>
          </div>
          <button 
            @click="isDetailModalOpen = false" 
            class="text-2xl text-gray-500 hover:text-gray-700 transition"
          >
            ×
          </button>
        </div>

        <!-- Content Modal -->
        <div v-if="selectedRecord" class="px-8 py-6 space-y-8">
          <!-- Thông tin khám -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-neutral-950">Thông tin khám</h3>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <span class="text-sm text-[#4a5565]">Lý do đến khám:</span>
                <p class="text-base text-neutral-950 font-medium mt-1">{{ selectedRecord.title || 'Khám bệnh' }}</p>
              </div>
              <div>
                <span class="text-sm text-[#4a5565]">Bác sĩ thực hiện:</span>
                <p class="text-base text-neutral-950 font-medium mt-1">{{ selectedRecord.doctor_name }}</p>
              </div>
            </div>
          </div>

          <!-- Triệu chứng -->
          <div v-if="selectedRecord.symptoms" class="space-y-2">
            <h3 class="text-lg font-semibold text-neutral-950">Triệu chứng</h3>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
              <p class="text-base text-neutral-950">{{ selectedRecord.symptoms }}</p>
            </div>
          </div>

          <!-- Chẩn đoán -->
          <div v-if="selectedRecord.diagnosis" class="space-y-2">
            <h3 class="text-lg font-semibold text-neutral-950">Chẩn đoán</h3>
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
              <p class="text-base text-neutral-950">{{ selectedRecord.diagnosis }}</p>
            </div>
          </div>

          <!-- Điều trị / Ghi chú -->
          <div v-if="selectedRecord.treatment" class="space-y-2">
            <h3 class="text-lg font-semibold text-neutral-950">Điều trị / Ghi chú</h3>
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
              <p class="text-base text-neutral-950">{{ selectedRecord.treatment }}</p>
            </div>
          </div>

          <!-- Cân nặng lúc khám -->
          <div v-if="selectedRecord.weight" class="space-y-2">
            <h3 class="text-lg font-semibold text-neutral-950">Cân nặng lúc khám</h3>
            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
              <p class="text-2xl font-bold text-purple-600">{{ selectedRecord.weight }} kg</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { getPhieuKhamDetail } from '@/services/phieuKhamService'
import ArrowLeftIcon from '@/assets/svg/arrow-left.svg'

const route = useRoute()
const router = useRouter()

const loading = ref(true)
const error = ref(null)
const phieuKhamId = route.params.id

// Dữ liệu bệnh nhân
const patientData = ref({
  image: '',
  name: '',
  species: 'Thú cưng',
  type: 'khach_vang_lai',
  note: '',
  breed: '',
  age: null,
  gender: 'Không xác định',
  latest_weight: null,
  ownerName: 'Chưa có tên',
  ownerPhone: '',
  ownerAddress: '-'
})

// Dữ liệu khám lâm sàng
const examinationData = ref({
  reason: '',
  symptoms: '',
  diagnosis: '',
  notes: '',
  referral_type: '',
  appointment: null
})

// Dữ liệu dấu hiệu sinh tồn
const vitalSigns = ref({
  temperature: null,
  weight: null,
  heart_rate: null,
  respiratory_rate: null
})

const medicalHistory = ref([])
const weightHistory = ref([])
const weightChart = ref([])

const activeTab = ref('history')
const isDetailModalOpen = ref(false)
const selectedRecord = ref(null)

const fallbackImage = 'https://via.placeholder.com/400x400.png?text=No+Image'

const tabs = [
  { id: 'history', label: 'Lịch sử khám' },
  { id: 'vital_signs', label: 'Dấu hiệu sinh tồn' },
  { id: 'weight', label: 'Cân nặng' }
]

const goBack = () => {
  router.push('/doctor/benh-an')
}

const openDetailModal = (record) => {
  selectedRecord.value = record
  isDetailModalOpen.value = true
}

const handleImageError = (e) => {
  e.target.src = fallbackImage
}

// Chuyển đổi loại chỉ định sang tiếng Việt
const getReferralTypeLabel = (type) => {
  const types = {
    'chi_dinh_can_lam_sang': 'Chỉ định cận lâm sàng',
    'don_thuoc': 'Đơn thuốc',
    'hen_tai_kham': 'Hẹn tái khám'
  }
  return types[type] || 'Không xác định'
}

// Tính toán biểu đồ cân nặng
const calculateWeightChart = () => {
  if (weightHistory.value.length === 0) {
    weightChart.value = []
    return
  }

  const values = weightHistory.value.map(w => w.weight)
  const min = Math.min(...values)
  const max = Math.max(...values)
  const range = max - min || 1
  const maxHeight = 240

  weightChart.value = weightHistory.value.map(w => ({
    weight: w.weight.toFixed(1),
    height: `${((w.weight - min) / range) * maxHeight}px`,
    date: w.date
  }))
}

// Lấy dữ liệu từ backend
const fetchData = async () => {
  loading.value = true
  error.value = null

  try {
    // Kiểm tra xem id có hợp lệ không
    if (!phieuKhamId || phieuKhamId === 'undefined') {
      error.value = 'ID phiếu khám không hợp lệ. Vui lòng quay lại danh sách.'
      loading.value = false
      return
    }

    const response = await getPhieuKhamDetail(phieuKhamId)
    const res = response

    // Nếu backend trả success: false → hiển thị lỗi từ backend
    if (!res.success) {
      error.value = res.message || 'Không thể tải hồ sơ bệnh án'
      loading.value = false
      return
    }

    // Nếu thành công thì mới xử lý data
    const d = res.data

    // Map thông tin thú cưng
    patientData.value = {
      image: d.pet?.image || '',
      name: d.pet?.name || '',
      species: d.pet?.species || 'Thú cưng',
      type: d.owner?.type || 'khach_vang_lai',
      note: d.pet?.note || '',
      breed: d.pet?.breed || '',
      age: d.pet?.age || null,
      gender: d.pet?.gender || 'Không xác định',
      latest_weight: d.vital_signs?.weight || null,
      ownerName: d.owner?.full_name || 'Chưa có tên',
      ownerPhone: d.owner?.phone || '',
      ownerAddress: d.owner?.address || '-'
    }

    // Map dữ liệu khám lâm sàng
    examinationData.value = {
      reason: d.examination?.reason || '',
      symptoms: d.examination?.symptoms || '',
      diagnosis: d.examination?.diagnosis || '',
      notes: d.examination?.notes || '',
      referral_type: d.referral_type || '',
      appointment: d.appointment || null
    }

    // Map dấu hiệu sinh tồn
    vitalSigns.value = {
      temperature: d.vital_signs?.temperature || null,
      weight: d.vital_signs?.weight || null,
      heart_rate: d.vital_signs?.heart_rate || null,
      respiratory_rate: d.vital_signs?.respiratory_rate || null
    }

    // Map lịch sử khám từ backend
    medicalHistory.value = Array.isArray(d.histories)
      ? d.histories.map(h => ({
          id: h.id,
          date: h.date,
          time: h.time,
          title: h.reason || 'Khám bệnh',
          doctor_name: h.doctor_name || 'Bác sĩ',
          diagnosis: h.diagnosis || '',
          treatment: h.treatment || '',
          symptoms: h.symptoms || '',
          weight: h.weight || null
        }))
      : []

    // Map lịch sử cân nặng từ backend
    weightHistory.value = Array.isArray(d.weight_history)
      ? d.weight_history.map((w, idx, arr) => {
          const weightVal = parseFloat(w.value)
          const prevVal = idx > 0 ? parseFloat(arr[idx - 1].value) : null
          const change = prevVal !== null ? weightVal - prevVal : null

          return {
            date: w.date,
            weight: weightVal,
            change: change !== null
              ? (change > 0 ? '+' : '') + change.toFixed(1) + ' kg'
              : '-'
          }
        })
      : []

    calculateWeightChart()

  } catch (err) {
    console.error('Lỗi fetch hồ sơ:', err)

    if (err.response && err.response.data && err.response.data.message) {
      error.value = err.response.data.message
    } else if (err.response?.status === 401) {
      error.value = 'Phiên đăng nhập hết hạn. Vui lòng đăng nhập lại.'
    } else if (err.response?.status === 403) {
      error.value = 'Bạn không có quyền truy cập.'
    } else if (err.response?.status === 404) {
      error.value = 'Không tìm thấy phiếu khám này.'
    } else {
      error.value = 'Đã xảy ra lỗi khi tải dữ liệu. Vui lòng thử lại.'
    }
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchData()
})
</script>