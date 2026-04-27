<template>
  <div class="flex flex-col gap-6 w-full h-full px-8 py-6">
    <!-- Header Section -->
    <div class="flex flex-col gap-1">
      <h1 class="text-2xl font-semibold text-black">Quản lý Hồ sơ bệnh án</h1>
      <p class="text-base font-medium text-gray-500">
        Tra cứu lịch sử khám bệnh và thông tin khách hàng
      </p>
    </div>

    <!-- Search & Filter Card -->
    <div
      class="bg-white border !border-gray-300 rounded-[14px] px-6 py-6 shadow-sm"
    >
      <div class="flex items-start justify-between gap-3">
        <!-- Search Input -->
        <div class="relative flex-1">
          <div class="absolute left-4 top-[14px] w-5 h-5">
            <SearchIcon />
          </div>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Nhập SĐT, Tên chủ hoặc Tên thú cưng để tra cứu..."
            class="w-full h-12 bg-[#f3f3f5] border-0 rounded-lg pl-12 pr-3 py-1 text-sm text-[#717182] focus:outline-none focus:ring-2 focus:ring-[#155dfc]"
          />
        </div>

        <!-- Filter Buttons -->
        <div class="flex gap-2">
          <button
            @click="selectedFilter = 'all'"
            :class="[
              'h-9 px-3 rounded-lg flex items-center gap-2',
              selectedFilter === 'all'
                ? 'bg-[#155dfc] text-white'
                : 'bg-white border !border-gray-300 text-gray-900',
            ]"
          >
            <!-- <img :src="selectedFilter === 'all' ? icons.filterWhite : icons.filterBlack" alt="" class="w-4 h-4" /> -->
            <span class="text-sm font-medium">Tất cả</span>
          </button>
          <button
            @click="selectedFilter = 'member'"
            :class="[
              'h-9 px-3 rounded-lg flex items-center gap-2',
              selectedFilter === 'member'
                ? 'bg-[#155dfc] text-white'
                : 'bg-white border !border-gray-300 text-gray-900',
            ]"
          >
            <!-- <img :src="selectedFilter === 'member' ? icons.memberWhite : icons.memberBlack" alt="" class="w-4 h-4" /> -->
            <span class="text-sm font-medium">Member</span>
          </button>
          <button
            @click="selectedFilter = 'vanglai'"
            :class="[
              'h-9 px-3 rounded-lg flex items-center gap-2',
              selectedFilter === 'vanglai'
                ? 'bg-[#155dfc] text-white'
                : 'bg-white border !border-gray-300 text-gray-900',
            ]"
          >
            <!-- <img :src="selectedFilter === 'vanglai' ? icons.vanglaiWhite : icons.vanglaiBlack" alt="" class="w-4 h-4" /> -->
            <span class="text-sm font-medium">Khách hàng</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Patient Records List -->
    <div class="flex flex-col gap-4">
      <!-- Customer Card -->
      <div
        v-for="customer in filteredCustomers"
        :key="customer.id"
        class="bg-white border !border-gray-300 rounded-[14px] shadow-sm"
      >
        <!-- Customer Header -->
        <div class="border-b !border-gray-300 px-6 pt-6 pb-6">
          <div class="flex items-center justify-between">
            <!-- Customer Info -->
            <div class="flex items-center gap-3">
              <!-- <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                <img :src="icons.user" alt="" class="w-5 h-5" />
              </div> -->
              <div class="flex flex-col">
                <p
                  class="text-base font-normal text-neutral-950 leading-6 tracking-[-0.3125px]"
                >
                  {{ customer.name }}
                </p>
                <div class="flex items-center gap-1">
                  <!-- <img :src="icons.phone" alt="" class="w-3 h-3" /> -->
                  <span class="text-sm font-normal text-gray-500">
                    {{ customer.phone }}
                  </span>
                </div>
              </div>
            </div>

            <!-- Badge -->
            <div
              :class="[
                'px-3 py-1 rounded-lg border flex items-center gap-2',
                customer.type === 'member'
                  ? 'bg-blue-100 !border-[#bedbff]'
                  : 'bg-gray-100 !border-gray-200',
              ]"
            >
              <!-- <img
                :src="
                  customer.type === 'member'
                    ? icons.memberBadge
                    : icons.vanglaiBadge
                "
                alt=""
                class="w-3 h-3"
              /> -->
              <span
                :class="[
                  'text-xs font-medium leading-4',
                  customer.type === 'member'
                    ? 'text-[#1447e6]'
                    : 'text-[#364153]',
                ]"
              >
                {{ customer.type === "member" ? "Member" : "Khách hàng" }}
              </span>
            </div>
          </div>
        </div>

        <!-- Pets List -->
        <div class="px-6 py-10 flex flex-col gap-3">
          <div
            v-for="(pet, petIndex) in customer.pets"
            :key="`pet-${customer.id}-${petIndex}`"
            class="bg-gray-50 border !border-gray-300 rounded-lg p-4 flex items-center gap-4"
          >
            <!-- Pet Image -->
            <div
              class="w-20 h-20 rounded-[10px] border-2 border-white shadow-[0px_1px_3px_0px_rgba(0,0,0,0.1),0px_1px_2px_-1px_rgba(0,0,0,0.1)] overflow-hidden flex-shrink-0"
            >
              <img :src="pet.image" alt="" class="w-full h-full object-cover" />
            </div>

            <!-- Pet Info -->
            <div class="flex-1 flex flex-col gap-2">
              <!-- Name & Species -->
              <div class="flex items-center gap-2 h-6">
                <span
                  class="text-base font-bold text-[#101828] leading-6 tracking-[-0.3125px]"
                >
                  {{ pet.name }}
                </span>
                <span
                  class="text-sm font-normal text-[#4a5565] leading-5 tracking-[-0.1504px]"
                >
                  ({{ pet.species }})
                </span>
              </div>

              <!-- Last Visit -->
              <div class="flex items-center gap-2">
                <!-- <img :src="icons.clock" alt="" class="w-4 h-4" /> -->
                <span class="text-sm font-normal text-gray-500">
                  Lần khám cuối:
                </span>
                <span
                  class="text-sm font-bold text-[#4a5565] leading-5 tracking-[-0.1504px]"
                >
                  {{ formatDateTime(pet.lastVisit) }}
                </span>
                <span
                  class="text-sm font-normal text-[#4a5565] leading-5 tracking-[-0.1504px]"
                >
                  - Chẩn đoán: {{ pet.diagnosis }}
                </span>
              </div>

              <!-- Pet Details -->
              <p class="text-xs font-normal text-[#6a7282] leading-4">
                {{ pet.age }} • {{ pet.gender }} • {{ pet.weight }}
              </p>
            </div>

            <!-- View Button -->
            <button
              @click="viewRecord(customer.id, pet.id || petIndex)"
              class="bg-[#155dfc] hover:bg-[#0d47c9] transition-colors rounded-lg px-3 py-[6px] flex items-center gap-3 flex-shrink-0"
            >
              <!-- <img :src="icons.eye" alt="" class="w-4 h-4" /> -->
              <span
                class="text-sm font-medium text-white leading-5 tracking-[-0.1504px]"
              >
                Xem Hồ sơ
              </span>
            </button>

            <!-- Expand Exam Records Button -->
            <!-- <button
              @click="togglePetDetail(`pet-${customer.id}-${petIndex}`)"
              :class="[
                'rounded-lg px-3 py-[6px] flex items-center gap-3 flex-shrink-0 transition-colors',
                expandedPets.has(`pet-${customer.id}-${petIndex}`)
                  ? 'bg-gray-200 text-gray-700'
                  : 'bg-gray-100 hover:bg-gray-200 text-gray-600',
              ]"
            >
              <span class="text-sm font-medium leading-5 tracking-[-0.1504px]">
                {{
                  expandedPets.has(`pet-${customer.id}-${petIndex}`)
                    ? "▼ Ẩn"
                    : "▶ Chi tiết"
                }}
              </span>
            </button> -->
          </div>

          <!-- Exam Records Section (Expandable) -->
          <div
            v-if="
              expandedPets.has(`pet-${customer.id}-${petIndex}`) &&
              getPhieuKhamForPet(pet.id || petIndex).length > 0
            "
            class="border-t border-gray-200 mt-4 pt-4 px-6"
          >
            <h4 class="text-sm font-bold text-gray-700 mb-3">
              Lịch sử khám bệnh
            </h4>
            <div class="space-y-3">
              <div
                v-if="getPhieuKhamForPet(pet.id || petIndex).length === 0"
                class="text-center py-4"
              >
                <p class="text-sm text-gray-500">Chưa có phiếu khám nào</p>
              </div>
              <div
                v-for="exam in getPhieuKhamForPet(pet.id || petIndex)"
                :key="exam.id"
                class="bg-white border border-gray-200 rounded-[8px] p-3"
              >
                <!-- Exam Header -->
                <div class="flex items-start justify-between mb-2">
                  <div class="flex-1">
                    <p class="text-xs font-bold text-gray-600 leading-4">
                      {{ formatDateTime(exam.created_at || exam.ngay_kham) }}
                    </p>
                    <p class="text-xs text-gray-500 leading-4">
                      Bác sĩ:
                      {{ exam.nhan_vien?.ten || exam.nhanVien?.ten || "N/A" }}
                    </p>
                  </div>
                  <div
                    :class="[
                      'px-2 py-1 rounded text-xs font-medium',
                      exam.loai_chi_dinh === 'chi_dinh_can_lam_sang'
                        ? 'bg-purple-100 text-purple-700'
                        : exam.loai_chi_dinh === 'don_thuoc'
                        ? 'bg-green-100 text-green-700'
                        : 'bg-cyan-100 text-cyan-700',
                    ]"
                  >
                    {{
                      exam.loai_chi_dinh === "chi_dinh_can_lam_sang"
                        ? "Cận lâm sàng"
                        : exam.loai_chi_dinh === "don_thuoc"
                        ? "Đơn thuốc"
                        : "Tái khám"
                    }}
                  </div>
                </div>

                <!-- Vital Signs -->
                <div
                  v-if="
                    exam.nhiet_do ||
                    exam.can_nang ||
                    exam.nhip_tim ||
                    exam.nhip_tho
                  "
                  class="mb-2"
                >
                  <p class="text-xs font-semibold text-gray-600 mb-1">
                    Dấu hiệu sinh tồn:
                  </p>
                  <div class="flex gap-2 flex-wrap">
                    <span
                      v-if="exam.nhiet_do"
                      class="text-xs text-gray-600 bg-gray-50 px-2 py-1 rounded"
                    >
                      Nhiệt độ: {{ exam.nhiet_do }}°C
                    </span>
                    <span
                      v-if="exam.can_nang"
                      class="text-xs text-gray-600 bg-gray-50 px-2 py-1 rounded"
                    >
                      Cân nặng: {{ exam.can_nang }} kg
                    </span>
                    <span
                      v-if="exam.nhip_tim"
                      class="text-xs text-gray-600 bg-gray-50 px-2 py-1 rounded"
                    >
                      Nhịp tim: {{ exam.nhip_tim }} bpm
                    </span>
                    <span
                      v-if="exam.nhip_tho"
                      class="text-xs text-gray-600 bg-gray-50 px-2 py-1 rounded"
                    >
                      Nhịp thở: {{ exam.nhip_tho }}/phút
                    </span>
                  </div>
                </div>

                <!-- Medical Info -->
                <div v-if="exam.ly_do_den_kham" class="mb-2">
                  <p class="text-xs font-semibold text-gray-600">
                    Lý do đến khám:
                  </p>
                  <p class="text-xs text-gray-700">{{ exam.ly_do_den_kham }}</p>
                </div>

                <div v-if="exam.trieu_chung" class="mb-2">
                  <p class="text-xs font-semibold text-gray-600">
                    Triệu chứng:
                  </p>
                  <p class="text-xs text-gray-700">{{ exam.trieu_chung }}</p>
                </div>

                <div v-if="exam.chan_doan" class="mb-2">
                  <p class="text-xs font-semibold text-gray-600">Chẩn đoán:</p>
                  <p class="text-xs text-gray-700 font-medium text-blue-700">
                    {{ exam.chan_doan }}
                  </p>
                </div>

                <div v-if="exam.ghi_chu" class="mb-2">
                  <p class="text-xs font-semibold text-gray-600">Ghi chú:</p>
                  <p class="text-xs text-gray-700">{{ exam.ghi_chu }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { useRouter } from "vue-router";
import api from "@/utils/api";
import { showErrorToast } from "@/utils/toast";
import { format } from "date-fns";
import { vi } from "date-fns/locale";
//Icon SVG
import SearchIcon from "@/assets/svg/search.svg";
const router = useRouter();

// Icons
const icons = {
  search:
    "https://www.figma.com/api/mcp/asset/18b3a6b9-ef14-4bd4-9891-6c33221bd520",
  filterWhite:
    "https://www.figma.com/api/mcp/asset/975757c0-9d30-427f-b8bc-cabfcc0a34b3",
  filterBlack:
    "https://www.figma.com/api/mcp/asset/975757c0-9d30-427f-b8bc-cabfcc0a34b3",
  memberWhite:
    "https://www.figma.com/api/mcp/asset/04a28a11-a2d5-44e8-9582-f0328ceb42a1",
  memberBlack:
    "https://www.figma.com/api/mcp/asset/04a28a11-a2d5-44e8-9582-f0328ceb42a1",
  vanglaiWhite:
    "https://www.figma.com/api/mcp/asset/f3462224-5618-4e0d-b3a0-80ce1c345e2d",
  vanglaiBlack:
    "https://www.figma.com/api/mcp/asset/f3462224-5618-4e0d-b3a0-80ce1c345e2d",
  user: "https://www.figma.com/api/mcp/asset/ffdf60ec-2493-42b6-bb4c-196a150deb61",
  phone:
    "https://www.figma.com/api/mcp/asset/0c829708-4e7b-4320-ac9f-ce323fdefadc",
  memberBadge:
    "https://www.figma.com/api/mcp/asset/1eb89c2f-dade-486f-988e-8893bfb9da1a",
  vanglaiBadge:
    "https://www.figma.com/api/mcp/asset/3ff3b015-4003-4406-aa33-bf59b5e29503",
  clock:
    "https://www.figma.com/api/mcp/asset/b18f33dc-1063-4480-9ca3-ee54c9faab38",
  eye: "https://www.figma.com/api/mcp/asset/019de0d1-2c82-4ecf-aa57-4f9b208c044d",
};

// State
const searchQuery = ref("");
const selectedFilter = ref("all");
const phieuKhamList = ref([]);
const loading = ref(false);
const expandedPets = ref(new Set()); // Track which pets show their exam records
const pagination = ref({
  total: 0,
  per_page: 15,
  current_page: 1,
  last_page: 1,
});

// Map dữ liệu thực tế từ phieuKhamList thành customers
const customers = computed(() => {
  // Gom nhóm theo khách hàng
  const customerMap = {};
  phieuKhamList.value.forEach((pk) => {
    console.log(`=== Xử lý phiếu khám ${pk.id} ===`);
    console.log("pk.pet:", pk.pet);
    console.log("pk.owner:", pk.owner);
    console.log("pk.lich_hen:", pk.lich_hen);
    
    // Lấy thông tin từ API response - ưu tiên dữ liệu chi tiết
    let kh = pk.owner || pk.lich_hen?.khach_hang || pk.lich_hen?.khachHang;
    let thuCung = pk.pet || pk.lich_hen?.thu_cung || pk.lich_hen?.thuCung;
    
    console.log("kh sau lấy:", kh);
    console.log("thuCung sau lấy:", thuCung);
    
    // Nếu không có object, tạo từ id
    if (!kh) {
      kh = {
        id: pk.lich_hen?.khach_hang_id || 'unknown',
        full_name: 'Chưa rõ',
        so_dien_thoai: '',
        loai_khach: 'vanglai',
      };
    }
    if (!thuCung) {
      thuCung = {
        id: pk.lich_hen?.thu_cung_id || 'unknown',
        ten: '',
        loai: '',
        anh_dai_dien: '',
        tuoi: '',
        gioi_tinh: '',
        can_nang: '',
      };
    }
    if (!kh.id || !thuCung.id) return;
    if (!customerMap[kh.id]) {
      customerMap[kh.id] = {
        id: kh.id,
        name: kh.full_name || 'Chưa rõ',
        phone: kh.so_dien_thoai || '',
        type: kh.loai_khach === 'member' || kh.is_member ? 'member' : 'vanglai',
        pets: [],
        _needFetch: !kh.full_name, // Đánh dấu nếu cần fetch thêm
      };
      // Nếu chưa có tên, gọi API lấy thông tin khách hàng
      if (!kh.full_name && kh.id && kh.id !== 'unknown') {
        api.get(`/khach-hang/${kh.id}`)
          .then(res => {
            if (res.data && res.data.data) {
              customerMap[kh.id].name = res.data.data.full_name || 'Chưa rõ';
              customerMap[kh.id].phone = res.data.data.phone || '';
              customerMap[kh.id].type = res.data.data.loai_khach === 'member' || res.data.data.is_member ? 'member' : 'vanglai';
            }
          })
          .catch(() => {});
      }
    }
    // Tìm pet đã có chưa
    let pet = customerMap[kh.id].pets.find((p) => p.id === thuCung.id);
    if (!pet) {
      // Ưu tiên lấy tên từ pk.pet (dữ liệu chi tiết từ API show)
      // pk.pet trả về từ API có format: { id, name, species, image, ... }
      const petName = pk.pet?.name || pk.pet?.ten || thuCung.ten || thuCung.ten_thu_cung || '';
      const petSpecies = pk.pet?.species || pk.pet?.loai || thuCung.loai || '';
      const petImage = pk.pet?.image || pk.pet?.anh_dai_dien || pk.pet?.anh || thuCung.anh_dai_dien || thuCung.anh || 'https://via.placeholder.com/100';
      
      pet = {
        id: thuCung.id,
        name: petName,
        species: petSpecies,
        image: petImage,
        age: pk.pet?.age || (thuCung.tuoi ? thuCung.tuoi + ' tuổi' : ''),
        gender: pk.pet?.gender || thuCung.gioi_tinh || '',
        weight: pk.pet?.weight || (thuCung.can_nang ? thuCung.can_nang + ' kg' : ''),
        lastVisit: '',
        diagnosis: '',
        exams: [],
      };
      customerMap[kh.id].pets.push(pet);
      
      // Nếu chưa có tên thú cưng, gọi API lấy thông tin
      if (!pet.name && thuCung.id && thuCung.id !== 'unknown') {
        api.get(`/thu-cung/${thuCung.id}`)
          .then(res => {
            if (res.data && res.data.data) {
              pet.name = res.data.data.ten || res.data.data.name || '';
              pet.species = res.data.data.loai || res.data.data.species || '';
              pet.image = res.data.data.anh || res.data.data.anh_dai_dien || res.data.data.image || pet.image;
            }
          })
          .catch(() => {});
      }
    }
    // Thêm phiếu khám vào exams
    pet.exams = pet.exams || [];
    pet.exams.push(pk);
    // Cập nhật lần khám cuối và chẩn đoán gần nhất
    if (!pet.lastVisit || new Date(pk.created_at) > new Date(pet.lastVisit)) {
      pet.lastVisit = pk.created_at || pk.ngay_kham || '';
      pet.diagnosis = pk.chan_doan || '';
    }
  });
  return Object.values(customerMap);
});

// Computed filtered customers
const filteredCustomers = computed(() => {
  let filtered = customers.value;

  // Filter by type
  if (selectedFilter.value === "member") {
    filtered = filtered.filter((c) => c.type === "member");
  } else if (selectedFilter.value === "vanglai") {
    filtered = filtered.filter((c) => c.type === "vanglai");
  }

  // Filter by search query
  if (searchQuery.value.trim()) {
    const query = searchQuery.value.toLowerCase();
    filtered = filtered.filter((customer) => {
      const matchCustomer =
        customer.name.toLowerCase().includes(query) ||
        customer.phone.includes(query);

      const matchPet = customer.pets.some((pet) =>
        pet.name.toLowerCase().includes(query)
      );

      return matchCustomer || matchPet;
    });
  }

  return filtered;
});

// Methods
const loadPhieuKham = async () => {
  loading.value = true;
  try {
    const response = await api.get("/phieu-kham", {
      params: {
        page: pagination.value.current_page,
      },
    });

    console.log("=== Phiếu Khám API Response ===");
    console.log("Response:", response.data);

    if (response.data.status || response.data.message) {
      phieuKhamList.value = response.data.data || [];
      if (response.data.pagination) {
        pagination.value = response.data.pagination;
      }
      
      // Lấy chi tiết từng phiếu khám để có đầy đủ thông tin
      for (let pk of phieuKhamList.value) {
        if (pk.id) {
          try {
            const detailRes = await api.get(`/phieu-kham/${pk.id}`);
            console.log(`Chi tiết phiếu khám ${pk.id}:`, detailRes.data);
            // Kiểm tra response - có thể là { success: true, data: {...} } hoặc { data: {...} }
            const responseData = detailRes.data?.data;
            if (responseData) {
              // API trả về { pet, owner, examination, vital_signs, ... }
              // Gán trực tiếp để phiếu khám có thông tin chi tiết
              if (responseData?.pet) {
                pk.pet = responseData.pet;
                console.log(`Gán pet thành công:`, pk.pet);
              }
              if (responseData?.owner) {
                pk.owner = responseData.owner;
                console.log(`Gán owner thành công:`, pk.owner);
              }
              if (responseData?.vital_signs) pk.vital_signs = responseData.vital_signs;
              // Ghi đè thông tin phiếu khám từ response
              if (responseData?.created_at) pk.created_at = responseData.created_at;
              if (responseData?.chan_doan) pk.chan_doan = responseData.chan_doan;
              console.log(`Sau gán: pk.pet =`, pk.pet, `pk.owner =`, pk.owner);
            } else {
              console.warn(`Không tìm thấy data trong response của phiếu khám ${pk.id}`);
            }
          } catch (err) {
            console.error(`Lỗi lấy chi tiết phiếu khám ${pk.id}:`, err);
          }
        }
      }
      
      // Force re-render by updating the array reference
      phieuKhamList.value = [...phieuKhamList.value];
    }
  } catch (error) {
    console.error("Error loading phiếu khám:", error);
    showErrorToast("Lỗi khi tải danh sách phiếu khám");
  } finally {
    loading.value = false;
  }
};

// Get exam records for a specific pet
const getPhieuKhamForPet = (petId) => {
  return phieuKhamList.value.filter((pk) => pk.lich_hen?.thu_cung_id === petId);
};

// Get exam records for a specific customer
const getPhieuKhamForCustomer = (customerId) => {
  return phieuKhamList.value.filter((pk) => {
    const khachHangId =
      pk.lich_hen?.khach_hang_id || pk.lich_hen?.khachHang?.id;
    return khachHangId === customerId;
  });
};

// Toggle pet detail expansion
const togglePetDetail = (petId) => {
  if (expandedPets.value.has(petId)) {
    expandedPets.value.delete(petId);
  } else {
    expandedPets.value.add(petId);
  }
};

// Format date time
const formatDateTime = (dateString) => {
  if (!dateString) return "-";
  try {
    return format(new Date(dateString), "dd/MM/yyyy HH:mm", { locale: vi });
  } catch (e) {
    return dateString;
  }
};
// Format chỉ ngày
const formatDateOnly = (dateString) => {
  if (!dateString) return "-";
  try {
    return format(new Date(dateString), "dd/MM/yyyy", { locale: vi });
  } catch (e) {
    return dateString;
  }
};
// Format chỉ giờ/phút
const formatTimeOnly = (dateString) => {
  if (!dateString) return "-";
  try {
    return format(new Date(dateString), "HH:mm", { locale: vi });
  } catch (e) {
    return dateString;
  }
};

const viewRecord = (customerId, petId) => {
  // Tìm phiếu khám của pet này
  const phieuKham = phieuKhamList.value.find((pk) => {
    return pk.lich_hen?.thu_cung_id === petId;
  });

  if (phieuKham && phieuKham.id) {
    router.push(`/doctor/benh-an/chi-tiet/${phieuKham.id}`);
  } else {
    showErrorToast("Không tìm thấy phiếu khám");
  }
};

// Load data on mount
onMounted(() => {
  loadPhieuKham();
});
</script>
