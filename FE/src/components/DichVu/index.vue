<template>
  <div class="w-full min-h-screen bg-white pt-32 pb-24">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center mb-20">
        <h1 class="text-5xl md:text-6xl font-bold text-[#5a9690] mb-6">Dịch Vụ Của Chúng Tôi</h1>
        <p class="text-gray-600 max-w-2xl mx-auto text-lg">
          Petty cung cấp các giải pháp chăm sóc thú y toàn diện, kết hợp giữa chuyên môn y khoa 
          và công nghệ quản lý hiện đại.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        <div v-for="s in services" :key="s.title" 
          class="p-8 rounded-3xl bg-[#eeeeee] hover:bg-[#5a9690] group transition-all duration-300 cursor-pointer shadow-sm hover:shadow-xl hover:-translate-y-2">
          <div class="w-16 h-16 bg-[#5a9690] group-hover:bg-white rounded-2xl flex items-center justify-center mb-6 transition-colors shadow-lg">
            <component :is="s.icon" class="w-8 h-8 text-white group-hover:text-[#5a9690] transition-colors" />
          </div>
          <h3 class="text-2xl font-bold text-[#432323] group-hover:text-white mb-4 transition-colors">{{ s.title }}</h3>
          <p class="text-gray-600 group-hover:text-white/90 leading-relaxed transition-colors">
            {{ s.desc }}
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import VaccineIcon from "@/assets/svg/vaccine.svg";
import StethoscopeIcon from "@/assets/svg/stethoscope.svg";
import HeartIcon from "@/assets/svg/heart.svg";
import HospitalIcon from "@/assets/svg/hospital-circle.svg";
import DogIcon from "@/assets/svg/dog.svg";
import HelpIcon from "@/assets/svg/help.svg";

const services = [
  { icon: VaccineIcon, title: "Tiêm phòng Vaccine", desc: "Quy trình tiêm phòng chuẩn quốc tế, theo dõi lịch nhắc hẹn tự động qua hệ thống." },
  { icon: StethoscopeIcon, title: "Khám & Điều trị", desc: "Chẩn đoán chính xác bằng thiết bị hiện đại và đội ngũ bác sĩ chuyên môn cao." },
  { icon: HeartIcon, title: "Phẫu thuật triệt sản", desc: "Quy trình vô trùng tuyệt đối, đảm bảo an toàn và hồi phục nhanh cho thú cưng." },
  { icon: HospitalIcon, title: "Điều trị nội trú", desc: "Môi trường lưu trú sạch sẽ, có nhân viên chăm sóc và theo dõi sức khỏe 24/7." },
  { icon: DogIcon, title: "Chăm sóc & Làm đẹp", desc: "Dịch vụ spa, tỉa lông và vệ sinh chuyên nghiệp giúp bé cưng luôn xinh xắn." },
  { icon: HelpIcon, title: "Tư vấn dinh dưỡng", desc: "Xây dựng chế độ ăn phù hợp cho từng giai đoạn phát triển và tình trạng sức khỏe." }
];
</script>
