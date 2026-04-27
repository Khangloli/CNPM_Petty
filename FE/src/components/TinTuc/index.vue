<template>
  <div class="w-full min-h-screen bg-[#eeeeee] pt-32 pb-24 px-6 md:px-16 lg:px-32">
    <div class="max-w-7xl mx-auto">
      <!-- Header -->
      <div class="mb-16 text-center">
        <h1 class="text-5xl md:text-6xl font-bold text-[#5a9690] mb-6">Tin Tức Mới</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">
          Cập nhật những thông tin mới nhất về kiến thức chăm sóc thú cưng, 
          tin tức từ hệ thống Petty và các chương trình ưu đãi đặc biệt.
        </p>
      </div>

      <!-- Categories (Optional) -->
      <div class="flex flex-wrap justify-center gap-4 mb-12">
        <button 
          v-for="cat in categories" :key="cat.id"
          class="px-6 py-2 rounded-full border-2 border-[#5a9690] font-semibold transition-all hover:bg-[#5a9690] hover:text-white"
          :class="selectedCat === cat.id ? 'bg-[#5a9690] text-white' : 'text-[#5a9690]'"
          @click="selectedCat = cat.id"
        >
          {{ cat.ten_phan_loai }}
        </button>
      </div>

      <!-- News Grid -->
      <div v-if="isLoading" class="flex justify-center py-20">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-[#5a9690]"></div>
      </div>
      
      <div v-else-if="filteredPosts.length === 0" class="text-center py-20 bg-white rounded-3xl shadow-sm">
        <p class="text-gray-500 italic">Hiện chưa có tin tức nào trong chuyên mục này.</p>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div 
          v-for="post in filteredPosts" :key="post.id"
          class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group cursor-pointer"
          @click="viewDetail(post)"
        >
          <div class="relative h-64 overflow-hidden">
            <img 
              :src="post.anh_bai_viet || 'https://images.unsplash.com/photo-1581093450021-4a7360e9a6b5?w=800&h=600&fit=crop'" 
              alt=""
              class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
            />
            <div class="absolute top-4 left-4 bg-[#5a9690] text-white px-3 py-1 rounded-full text-xs font-bold">
              {{ post.phan_loai?.ten_phan_loai }}
            </div>
          </div>
          <div class="p-6 space-y-4">
            <p class="text-gray-400 text-xs font-medium uppercase tracking-wider">
              {{ formatDate(post.created_at) }} • {{ post.nhan_vien?.ho_va_ten || 'Admin' }}
            </p>
            <h3 class="text-xl font-bold text-[#432323] line-clamp-2 min-h-[3.5rem] group-hover:text-[#5a9690] transition-colors">
              {{ post.ten_bai_viet }}
            </h3>
            <p class="text-gray-600 text-sm line-clamp-3">
              {{ post.mo_ta }}
            </p>
            <div class="pt-4 flex items-center gap-2 text-[#5a9690] font-bold text-sm">
              <span>Đọc tiếp</span>
              <ArrowRight class="w-4 h-4 transition-transform group-hover:translate-x-1" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import client from '@/utils/api';
import ArrowRight from '@/assets/svg/arrow-right.svg';

const router = useRouter();
const posts = ref([]);
const categories = ref([{ id: null, ten_phan_loai: 'Tất cả' }]);
const selectedCat = ref(null);
const isLoading = ref(true);

const fetchPosts = async () => {
  isLoading.value = true;
  try {
    const [postsRes, catsRes] = await Promise.all([
      client.get('/bai-viet'),
      client.get('/phan-loai-bai-viet')
    ]);
    
    if (postsRes.data.status) {
      posts.value = postsRes.data.data.filter(p => p.trang_thai === 'published');
    }
    
    if (catsRes.data.status) {
      categories.value = [{ id: null, ten_phan_loai: 'Tất cả' }, ...catsRes.data.data];
    }
  } catch (error) {
    console.error("Lỗi khi tải tin tức:", error);
  } finally {
    isLoading.value = false;
  }
};

const filteredPosts = computed(() => {
  if (!selectedCat.value) return posts.value;
  return posts.value.filter(p => p.phan_loai_bai_viet_id === selectedCat.value);
});

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('vi-VN', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  });
};

const viewDetail = (post) => {
  // router.push(`/tin-tuc/${post.slug || post.id}`);
  console.log("View detail:", post.id);
};

onMounted(fetchPosts);
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
