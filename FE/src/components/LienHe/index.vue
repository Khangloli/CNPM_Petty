<template>
  <div class="w-full min-h-screen bg-[#eeeeee] pt-32 pb-24">
    <div class="max-w-7xl mx-auto px-6">
      <div class="bg-white rounded-[48px] overflow-hidden shadow-xl flex flex-col lg:flex-row">
        <!-- Contact Info -->
        <div class="lg:w-2/5 bg-[#5a9690] p-12 md:p-20 text-white">
          <h1 class="text-4xl md:text-5xl font-bold mb-8">Liên Hệ</h1>
          <p class="opacity-90 mb-12 text-lg">
            Đừng ngần ngại liên hệ với chúng tôi nếu bạn có bất kỳ câu hỏi nào về dịch vụ 
            hoặc cần đặt lịch khám cho bé cưng.
          </p>

          <div class="space-y-8">
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa-solid fa-phone"></i>
              </div>
              <div>
                <p class="font-bold text-lg">Hotline</p>
                <p class="opacity-90">1900 xxxx (24/7)</p>
              </div>
            </div>
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa-solid fa-envelope"></i>
              </div>
              <div>
                <p class="font-bold text-lg">Email</p>
                <p class="opacity-90">contact@petty.vn</p>
              </div>
            </div>
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <div>
                <p class="font-bold text-lg">Địa chỉ</p>
                <p class="opacity-90">123 Đường ABC, Quận 1, TP.HCM</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact Form -->
        <div class="lg:w-3/5 p-12 md:p-20">
          <h2 class="text-3xl font-bold text-[#432323] mb-8">Gửi tin nhắn cho chúng tôi</h2>
          <form @submit.prevent="handleSubmit" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Họ và tên</label>
                <input type="text" class="w-full px-4 py-3 bg-gray-100 border-transparent focus:border-[#5a9690] focus:bg-white focus:ring-0 rounded-xl transition-all" placeholder="Nguyễn Văn A" required>
              </div>
              <div class="space-y-2">
                <label class="text-sm font-bold text-gray-700">Số điện thoại</label>
                <input type="tel" class="w-full px-4 py-3 bg-gray-100 border-transparent focus:border-[#5a9690] focus:bg-white focus:ring-0 rounded-xl transition-all" placeholder="090x xxx xxx" required>
              </div>
            </div>
            <div class="space-y-2">
              <label class="text-sm font-bold text-gray-700">Chủ đề</label>
              <select class="w-full px-4 py-3 bg-gray-100 border-transparent focus:border-[#5a9690] focus:bg-white focus:ring-0 rounded-xl transition-all">
                <option>Tư vấn dịch vụ</option>
                <option>Đặt lịch khám</option>
                <option>Phản hồi góp ý</option>
                <option>Khác</option>
              </select>
            </div>
            <div class="space-y-2">
              <label class="text-sm font-bold text-gray-700">Nội dung</label>
              <textarea rows="4" class="w-full px-4 py-3 bg-gray-100 border-transparent focus:border-[#5a9690] focus:bg-white focus:ring-0 rounded-xl transition-all" placeholder="Nhập nội dung tin nhắn..." required></textarea>
            </div>
            <button type="submit" class="w-full bg-[#5a9690] text-white font-bold py-4 rounded-xl shadow-lg hover:bg-[#4a7d78] transition-all hover:-translate-y-1">
              Gửi tin nhắn
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const handleSubmit = () => {
  alert("Cám ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm nhất có thể.");
};
</script>
