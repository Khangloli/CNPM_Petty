<template>
  <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl p-6 relative overflow-hidden max-h-[95vh] flex flex-col">
      <!-- Decorative Background -->
      <div class="absolute top-0 right-0 w-32 h-32 bg-green-50 rounded-full -mr-16 -mt-16 z-0"></div>

      <div class="relative z-10 flex flex-col flex-1 overflow-hidden">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-2xl font-bold text-gray-800">Thanh toán dịch vụ</h2>
          <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600 transition-colors">
            <CloseIcon class="w-6 h-6" />
          </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 flex-1 overflow-hidden">
          <!-- Left: Service Selection + Costs (3 cols) -->
          <div class="lg:col-span-3 space-y-4 overflow-y-auto pr-2">
            <!-- Info Row -->
            <div class="bg-gray-50 rounded-xl p-4 flex items-center gap-4 border border-gray-100">
              <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                <DollarIcon class="w-6 h-6" />
              </div>
              <div>
                <p class="text-xs text-gray-400 uppercase font-black tracking-widest mb-1">Thông tin lịch hẹn #{{
                  appointment?.id }}</p>
                <div class="flex items-center gap-2">
                  <span class="text-sm font-black text-gray-800">{{ appointment?.customer }}</span>
                  <span class="text-gray-300">/</span>
                  <span class="text-sm font-black text-orange-600">🐶 {{ appointment?.pet }}</span>
                </div>
                <p class="text-xs text-gray-400 font-medium mt-1">{{ appointment?.service }}</p>
              </div>
            </div>

            <!-- Service Selection Table -->
            <div>
              <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Chọn dịch vụ thanh toán</label>
              
              <!-- Search -->
              <div class="relative mb-3">
                <input v-model="serviceSearch" type="text" placeholder="Tìm kiếm dịch vụ..."
                  class="w-full pl-9 pr-3 py-2 rounded-xl border border-gray-200 text-sm focus:ring-2 focus:ring-green-500 outline-none bg-gray-50" />
                <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
              </div>

              <!-- Service List -->
              <div class="max-h-[180px] overflow-y-auto border border-gray-100 rounded-xl">
                <div v-if="isLoadingServices" class="flex items-center justify-center py-8 text-gray-400">
                  <span class="animate-spin h-5 w-5 border-2 border-green-500 border-t-transparent rounded-full mr-2"></span>
                  Đang tải dịch vụ...
                </div>
                <table v-else class="w-full text-sm">
                  <thead class="sticky top-0 bg-gray-50">
                    <tr class="border-b border-gray-200">
                      <th class="text-left px-3 py-2 text-xs font-bold text-gray-500 uppercase w-8"></th>
                      <th class="text-left px-3 py-2 text-xs font-bold text-gray-500 uppercase">Tên dịch vụ</th>
                      <th class="text-right px-3 py-2 text-xs font-bold text-gray-500 uppercase">Giá tiền</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="svc in filteredServices" :key="svc.id"
                      @click="toggleService(svc)"
                      class="border-b border-gray-50 hover:bg-green-50 cursor-pointer transition-colors"
                      :class="{ 'bg-green-50': isServiceSelected(svc.id) }">
                      <td class="px-3 py-2.5">
                        <div class="w-5 h-5 rounded border-2 flex items-center justify-center transition-colors"
                          :class="isServiceSelected(svc.id) ? 'bg-green-500 border-green-500' : 'border-gray-300'">
                          <svg v-if="isServiceSelected(svc.id)" class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                          </svg>
                        </div>
                      </td>
                      <td class="px-3 py-2.5">
                        <div class="flex flex-col">
                          <span class="font-semibold text-gray-800">{{ svc.ten }}</span>
                          <span v-if="svc.ma_dich_vu" class="text-xs text-gray-400">Mã: {{ svc.ma_dich_vu }}</span>
                        </div>
                      </td>
                      <td class="px-3 py-2.5 text-right">
                        <span class="font-mono font-bold text-green-600">{{ formatCurrency(svc.gia_tien) }}</span>
                      </td>
                    </tr>
                    <tr v-if="filteredServices.length === 0">
                      <td colspan="3" class="px-3 py-6 text-center text-gray-400 italic">
                        Không tìm thấy dịch vụ
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Selected Services Summary -->
            <div v-if="selectedServices.length > 0">
              <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Dịch vụ đã chọn ({{ selectedServices.length }})</label>
              <div class="space-y-2">
                <div v-for="(svc, index) in selectedServices" :key="svc.id"
                  class="flex items-center justify-between px-4 py-2.5 rounded-xl border border-green-200 bg-green-50/50">
                  <div class="flex items-center gap-3">
                    <span class="w-6 h-6 bg-green-500 text-white rounded-full flex items-center justify-center text-xs font-bold">{{ index + 1 }}</span>
                    <span class="text-sm font-semibold text-gray-800">{{ svc.ten }}</span>
                  </div>
                  <div class="flex items-center gap-3">
                    <span class="font-mono font-bold text-green-600">{{ formatCurrency(svc.gia_tien) }}</span>
                    <button @click.stop="removeService(svc.id)" class="text-red-400 hover:text-red-600 p-1 transition-colors">
                      <TrashIcon class="w-4 h-4" />
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Additional Costs Section -->
            <div class="space-y-3">
              <div class="flex items-center justify-between">
                <label class="block text-xs font-bold text-gray-500 uppercase">Chi phí phát sinh</label>
                <button @click="addCost"
                  class="text-xs bg-green-50 text-green-600 px-2 py-1 rounded-md border border-green-200 hover:bg-green-100 font-bold transition-colors">
                  + THÊM CHI PHÍ
                </button>
              </div>

              <div class="max-h-[120px] overflow-y-auto space-y-2 pr-2">
                <div v-for="(cost, index) in additionalCosts" :key="index" class="flex gap-2 items-center">
                  <input v-model="cost.name" type="text"
                    class="flex-1 px-3 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-green-500 outline-none text-sm"
                    placeholder="Tên chi phí (vídụ: Thuốc, Phụ phí...)" />
                  <input v-model="cost.amount" type="number"
                    class="w-32 px-3 py-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-green-500 outline-none text-sm font-mono text-right"
                    placeholder="0" />
                  <button @click="removeCost(index)" class="text-red-400 hover:text-red-600 p-1">
                    <TrashIcon class="w-4 h-4" />
                  </button>
                </div>
                <div v-if="additionalCosts.length === 0" class="text-center py-3 text-gray-400 italic text-sm">
                  Không có chi phí phát sinh
                </div>
              </div>
            </div>

            <!-- Total Display -->
            <div class="pt-4 border-t border-dashed border-gray-200">
              <div class="flex flex-col gap-1">
                <div class="flex justify-between items-center text-sm text-gray-500">
                  <span>Tổng dịch vụ:</span>
                  <span class="font-mono">{{ formatCurrency(serviceTotalPrice) }}</span>
                </div>
                <div v-if="totalAdditionalAmount > 0" class="flex justify-between items-center text-sm text-gray-500">
                  <span>Phí phát sinh:</span>
                  <span class="font-mono">{{ formatCurrency(totalAdditionalAmount) }}</span>
                </div>
                <div class="flex justify-between items-end mt-2">
                  <span class="text-xs font-bold text-gray-500 uppercase">Tổng cộng thanh toán:</span>
                  <span class="text-green-600 text-3xl font-black tracking-tighter">{{ formatCurrency(totalAmount) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Right: QR Code (2 cols) -->
          <div class="lg:col-span-2 flex flex-col items-center justify-center bg-gray-50 rounded-2xl p-6 border border-gray-200">
            <p class="text-sm font-bold text-gray-600 uppercase mb-4 tracking-widest">QUÉT MÃ VIETQR ĐỂ THANH TOÁN</p>
            <div class="bg-white p-4 rounded-3xl shadow-xl mb-4 relative group">
              <div v-if="totalAmount <= 0"
                class="w-[220px] h-[220px] flex items-center justify-center text-gray-400 text-center px-6 italic text-sm border-2 border-dashed border-gray-200 rounded-2xl">
                Vui lòng chọn dịch vụ để hiển thị QR
              </div>
              <div v-else class="transition-transform duration-300 group-hover:scale-105">
                <img :src="qrPlaceholderSvg" width="220" height="220" alt="VietQR" class="rounded-xl" />
              </div>
            </div>
            <div class="bg-white px-4 py-3 rounded-xl border border-gray-100 shadow-sm w-full max-w-[280px]">
              <p class="text-[11px] text-gray-400 font-bold uppercase mb-1">Nội dung chuyển khoản:</p>
              <p class="text-sm text-gray-700 font-mono break-all">{{ infoText }}</p>
            </div>
            <p class="text-[10px] text-gray-300 mt-3 italic">* QR demo — không quét được</p>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4 mt-4 pt-4 border-t border-gray-100">
          <button @click="$emit('close')"
            class="flex-1 py-3 border border-gray-200 text-gray-600 font-bold rounded-2xl hover:bg-gray-50 transition-all uppercase tracking-wider">
            Hủy bỏ
          </button>
          <button @click="handlePayment" :disabled="isSubmitting || totalAmount <= 0"
            class="flex-[2] py-3 bg-green-600 text-white font-black rounded-2xl shadow-xl hover:bg-green-700 transition-all transform hover:scale-[1.02] active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-3 uppercase tracking-widest">
            <span v-if="isSubmitting"
              class="animate-spin h-6 w-6 border-3 border-white border-t-transparent rounded-full"></span>
            {{ isSubmitting ? 'ĐANG CẬP NHẬT...' : 'XÁC NHẬN ĐÃ THANH TOÁN' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import client from '@/utils/api';
import CloseIcon from "@/assets/svg/close.svg";
import DollarIcon from "@/assets/svg/dollar.svg";
import TrashIcon from "@/assets/svg/trash.svg";

const props = defineProps({
  appointment: {
    type: Object,
    required: true
  }
});

const emit = defineEmits(['close', 'paid']);
const toast = useToast();
const isSubmitting = ref(false);

// ---- Service fetching & selection ----
const allServices = ref([]);
const isLoadingServices = ref(false);
const serviceSearch = ref('');
const selectedServices = ref([]);

const fetchAllServices = async () => {
  isLoadingServices.value = true;
  try {
    // Fetch all services (no pagination limit for dropdown)
    const res = await client.get('/dich-vu?per_page=100');
    const items = res?.data?.data || res?.data || [];
    allServices.value = Array.isArray(items) ? items : [];
    console.log('✅ Fetched services for payment:', allServices.value);
  } catch (err) {
    console.error('Error fetching services:', err);
    allServices.value = [];
  } finally {
    isLoadingServices.value = false;
  }
};

const filteredServices = computed(() => {
  if (!serviceSearch.value) return allServices.value;
  const q = serviceSearch.value.toLowerCase();
  return allServices.value.filter(s =>
    (s.ten || '').toLowerCase().includes(q) ||
    (s.ma_dich_vu || '').toLowerCase().includes(q)
  );
});

const isServiceSelected = (id) => {
  return selectedServices.value.some(s => s.id === id);
};

const toggleService = (svc) => {
  const idx = selectedServices.value.findIndex(s => s.id === svc.id);
  if (idx >= 0) {
    selectedServices.value.splice(idx, 1);
  } else {
    selectedServices.value.push({ ...svc });
  }
};

const removeService = (id) => {
  const idx = selectedServices.value.findIndex(s => s.id === id);
  if (idx >= 0) selectedServices.value.splice(idx, 1);
};

// ---- Price calculations ----
const serviceTotalPrice = computed(() => {
  return selectedServices.value.reduce((sum, s) => sum + (Number(s.gia_tien) || 0), 0);
});

// Additional costs list
const additionalCosts = ref([]);

const addCost = () => {
  additionalCosts.value.push({ name: '', amount: 0 });
};

const removeCost = (index) => {
  additionalCosts.value.splice(index, 1);
};

const totalAdditionalAmount = computed(() => {
  return additionalCosts.value.reduce((sum, cost) => sum + (Number(cost.amount) || 0), 0);
});

const totalAmount = computed(() => {
  return serviceTotalPrice.value + totalAdditionalAmount.value;
});

const infoText = computed(() => `Thanh toan lich hen #${props.appointment.id}`);

// Generate a fake but realistic-looking QR code as SVG data URI
const qrPlaceholderSvg = computed(() => {
  const size = 220;
  const modules = 33; // QR code grid size
  const cellSize = size / modules;
  
  // Simple seeded random based on appointment id + total for variation
  const seed = (props.appointment?.id || 1) * 7 + totalAmount.value;
  const rand = (i) => {
    const x = Math.sin(seed * 9301 + i * 49297) * 49297;
    return x - Math.floor(x);
  };

  let rects = '';
  // Draw modules
  for (let row = 0; row < modules; row++) {
    for (let col = 0; col < modules; col++) {
      // Finder patterns (top-left, top-right, bottom-left)
      const inFinderTL = row < 7 && col < 7;
      const inFinderTR = row < 7 && col >= modules - 7;
      const inFinderBL = row >= modules - 7 && col < 7;
      
      let filled = false;
      
      if (inFinderTL || inFinderTR || inFinderBL) {
        // Finder pattern: outer border, inner square
        const lr = inFinderTL ? row : inFinderTR ? row : row - (modules - 7);
        const lc = inFinderTL ? col : inFinderTR ? col - (modules - 7) : col;
        if (lr === 0 || lr === 6 || lc === 0 || lc === 6) filled = true;
        else if (lr >= 2 && lr <= 4 && lc >= 2 && lc <= 4) filled = true;
        else filled = false;
      } else if (row === 6 || col === 6) {
        // Timing patterns
        filled = (row + col) % 2 === 0;
      } else {
        // Data area — pseudo-random
        filled = rand(row * modules + col) > 0.48;
      }
      
      if (filled) {
        rects += `<rect x="${col * cellSize}" y="${row * cellSize}" width="${cellSize}" height="${cellSize}" fill="#1a1a2e"/>`;
      }
    }
  }

  // Add VietQR branding in center
  const logoSize = cellSize * 5;
  const logoX = (size - logoSize) / 2;
  const logoY = (size - logoSize) / 2;
  const logo = `
    <rect x="${logoX - 2}" y="${logoY - 2}" width="${logoSize + 4}" height="${logoSize + 4}" rx="6" fill="white"/>
    <rect x="${logoX}" y="${logoY}" width="${logoSize}" height="${logoSize}" rx="4" fill="#0066b2"/>
    <text x="${size / 2}" y="${size / 2 + 4}" text-anchor="middle" fill="white" font-size="10" font-weight="900" font-family="Arial">VQR</text>
  `;

  const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${size}" height="${size}" viewBox="0 0 ${size} ${size}">
    <rect width="${size}" height="${size}" fill="white"/>
    ${rects}
    ${logo}
  </svg>`;

  return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
});

const handlePayment = async () => {
  if (totalAmount.value <= 0) {
    toast.error('Vui lòng chọn ít nhất 1 dịch vụ');
    return;
  }

  isSubmitting.value = true;
  try {
    const response = await client.post('/thanh-toan/pay', {
      lich_hen_id: props.appointment.id,
      gia_dich_vu: serviceTotalPrice.value,
      chi_phi_phat_sinh: totalAdditionalAmount.value,
      chi_tiet_dich_vu: selectedServices.value.map(s => ({ id: s.id, ten: s.ten, gia_tien: s.gia_tien })),
      chi_tiet_phu_phi: additionalCosts.value
    });

    if (response.data.status) {
      toast.success('Thanh toán thành công!');
      emit('paid', response.data.data);
      emit('close');
    }
  } catch (error) {
    console.error('Payment error:', error);
    toast.error(error.response?.data?.message || 'Lỗi khi xác nhận thanh toán');
  } finally {
    isSubmitting.value = false;
  }
};

const formatCurrency = (value) => {
  return new Intl.NumberFormat('vi-VN', {
    style: 'currency',
    currency: 'VND'
  }).format(value);
};

onMounted(() => {
  console.log("Appointment data in modal:", props.appointment);
  fetchAllServices();

  // Auto-select the service from appointment if available
  const originalData = props.appointment?.originalData;
  if (originalData?.dich_vu) {
    selectedServices.value.push({ ...originalData.dich_vu });
  }
});
</script>

<style scoped>
/* Custom scrollbar for costs list */
::-webkit-scrollbar {
  width: 4px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}
</style>
