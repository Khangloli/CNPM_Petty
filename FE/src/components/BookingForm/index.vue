<template>
  <div class="booking-form-container p-4 lg:p-8 bg-white rounded-3xl shadow-xl max-w-2xl mx-auto my-10 border border-gray-100">
    <div class="text-center mb-8">
      <h1 class="text-3xl font-bold text-[#2f5755] mb-2">Đặt Lịch Hẹn</h1>
      <p class="text-gray-500">Chăm sóc thú cưng của bạn bằng sự tận tâm nhất</p>
    </div>

    <form @submit.prevent="handleSubmit" class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Tên khách hàng -->
        <div class="space-y-2">
          <label class="block text-sm font-semibold text-gray-700">Tên khách hàng <span class="text-red-500">*</span></label>
          <input 
            v-model="form.ten_khach_hang" 
            type="text" 
            placeholder="Nhập họ tên của bạn"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#5a9690] focus:border-transparent outline-none transition-all"
            required
          />
        </div>

        <!-- SĐT -->
        <div class="space-y-2">
          <label class="block text-sm font-semibold text-gray-700">Số điện thoại <span class="text-red-500">*</span></label>
          <input 
            v-model="form.sdt_lien_he" 
            type="tel" 
            placeholder="Nhập số điện thoại"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#5a9690] focus:border-transparent outline-none transition-all"
            required
          />
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Tên thú cưng -->
        <div class="space-y-2">
          <label class="block text-sm font-semibold text-gray-700">Tên thú cưng <span class="text-red-500">*</span></label>
          <input 
            v-model="form.ten_thu_cung" 
            type="text" 
            placeholder="Tên bé cưng của bạn"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#5a9690] focus:border-transparent outline-none transition-all"
            required
          />
        </div>

        <!-- Dịch vụ -->
        <div class="space-y-2">
          <label class="block text-sm font-semibold text-gray-700">Chọn dịch vụ <span class="text-red-500">*</span></label>
          <select 
            v-model="form.dich_vu_id" 
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#5a9690] focus:border-transparent outline-none transition-all appearance-none bg-white"
            required
          >
            <option value="" disabled selected>Chọn dịch vụ cần thực hiện</option>
            <option v-for="service in services" :key="service.id" :value="service.id">
              {{ service.ten }}
            </option>
          </select>
        </div>
      </div>

      <!-- Ngày giờ -->
      <div class="space-y-2">
        <label class="block text-sm font-semibold text-gray-700">Ngày giờ hẹn <span class="text-red-500">*</span></label>
        <input 
          v-model="form.ngay_gio" 
          type="datetime-local" 
          class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#5a9690] focus:border-transparent outline-none transition-all"
          required
        />
      </div>

      <!-- Ghi chú -->
      <div class="space-y-2">
        <label class="block text-sm font-semibold text-gray-700">Ghi chú (Tình trạng bé, yêu cầu đặc biệt...)</label>
        <textarea 
          v-model="form.ghi_chu" 
          rows="3"
          placeholder="Hãy mô tả sơ qua về tình trạng của bé..."
          class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#5a9690] focus:border-transparent outline-none transition-all resize-none"
        ></textarea>
      </div>

      <!-- Submit Button -->
      <button 
        type="submit"
        :disabled="isSubmitting"
        class="w-full py-4 bg-[#5a9690] text-white font-bold rounded-xl shadow-lg hover:shadow-xl hover:bg-[#4d807a] transition-all transform hover:-translate-y-1 flex items-center justify-center gap-2 disabled:opacity-70"
      >
        <span v-if="isSubmitting" class="animate-spin h-5 w-5 border-2 border-white border-t-transparent rounded-full"></span>
        {{ isSubmitting ? 'ĐANG XỬ LÝ...' : 'XÁC NHẬN ĐẶT LỊCH' }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useToast } from 'vue-toastification';
import client from '@/utils/api';
import { useRouter } from 'vue-router';
import { getToken } from '@/utils/auth';

const toast = useToast();
const router = useRouter();

const isSubmitting = ref(false);
const services = ref([]);

const form = ref({
  ten_khach_hang: '',
  sdt_lien_he: '',
  ten_thu_cung: '',
  dich_vu_id: '',
  ngay_gio: '',
  ghi_chu: ''
});

const fetchServices = async () => {
  try {
    const response = await client.get('/dich-vu');
    if (response.data.status) {
      services.value = response.data.data;
    }
  } catch (error) {
    console.error('Error fetching services:', error);
  }
};

const handleSubmit = async () => {
  isSubmitting.value = true;
  try {
    const response = await client.post('/lich-hen', form.value);
    if (response.data.status) {
      toast.success('Đặt lịch hẹn thành công!');
      if (getToken()) {
        router.push('/khach-hang/lich-hen');
      } else {
        router.push('/');
      }
    }
  } catch (error) {
    console.error('Error submitting booking:', error);
    toast.error(error.response?.data?.message || 'Có lỗi xảy ra, vui lòng thử lại sau');
  } finally {
    isSubmitting.value = false;
  }
};

onMounted(() => {
  fetchServices();
});
</script>

<style scoped>
.booking-form-container {
  box-shadow: 0 20px 40px -15px rgba(90, 150, 144, 0.1);
}
</style>
