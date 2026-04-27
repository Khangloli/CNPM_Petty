import api from "@/utils/api";

/**
 * ========================================
 * PHIẾU KHÁM SERVICE
 * ========================================
 * Quản lý các API liên quan đến phiếu khám (hồ sơ bệnh án)
 */

/**
 * Lấy danh sách tất cả phiếu khám (pagination)
 * @param {number} page - Trang hiện tại
 * @param {number} perPage - Số bản ghi per trang
 * @returns {Promise}
 */
export const getAllPhieuKham = async (page = 1, perPage = 15) => {
  try {
    const response = await api.get("/phieu-kham", {
      params: {
        page,
        per_page: perPage
      }
    });
    return response.data;
  } catch (error) {
    console.error("Error fetching all phieu kham:", error);
    throw error;
  }
};

/**
 * Lấy chi tiết phiếu khám (hồ sơ bệnh án)
 * @param {number} id - ID phiếu khám
 * @returns {Promise} - Trả về chi tiết phiếu khám với tất cả thông tin
 * 
 * Response data structure:
 * {
 *   id: number,
 *   created_at: string (dd/m/Y H:i),
 *   pet: {
 *     id, image, name, species, breed, age, gender, color, note
 *   },
 *   owner: {
 *     id, full_name, phone, address, email, type
 *   },
 *   doctor: {
 *     id, name, specialization
 *   },
 *   examination: {
 *     reason, symptoms, diagnosis, notes
 *   },
 *   vital_signs: {
 *     temperature, weight, heart_rate, respiratory_rate
 *   },
 *   referral_type: string (chi_dinh_can_lam_sang|don_thuoc|hen_tai_kham),
 *   appointment: {
 *     id, date, time, status
 *   },
 *   histories: Array<{
 *     id, date, time, reason, doctor_name, symptoms, diagnosis, treatment, weight
 *   }>,
 *   weight_history: Array<{
 *     date, value
 *   }>
 * }
 */
export const getPhieuKhamDetail = async (id) => {
  try {
    const response = await api.get(`/phieu-kham/${id}`);
    return response.data;
  } catch (error) {
    console.error("Error fetching phieu kham detail:", error);
    throw error;
  }
};

/**
 * Tạo phiếu khám mới
 * @param {Object} data - Dữ liệu phiếu khám
 * @param {number} data.lich_hen_id - ID lịch hẹn (bắt buộc)
 * @param {number} data.nhiet_do - Nhiệt độ (°C) - optional
 * @param {number} data.can_nang - Cân nặng (kg) - optional
 * @param {number} data.nhip_tim - Nhịp tim (bpm) - optional
 * @param {number} data.nhip_tho - Nhịp thở - optional
 * @param {string} data.ly_do_den_kham - Lý do đến khám - optional
 * @param {string} data.trieu_chung - Triệu chứng - optional
 * @param {string} data.chan_doan - Chẩn đoán - optional
 * @param {string} data.ghi_chu - Ghi chú - optional
 * @param {string} data.loai_chi_dinh - Loại chỉ định (bắt buộc)
 *   - chi_dinh_can_lam_sang: Chỉ định cận lâm sàng
 *   - don_thuoc: Đơn thuốc
 *   - hen_tai_kham: Hẹn tái khám
 * @returns {Promise}
 */
export const createPhieuKham = async (data) => {
  try {
    const response = await api.post("/phieu-kham", data);
    return response.data;
  } catch (error) {
    console.error("Error creating phieu kham:", error);
    throw error;
  }
};

/**
 * Cập nhật phiếu khám
 * @param {number} id - ID phiếu khám
 * @param {Object} data - Dữ liệu cập nhật
 * @returns {Promise}
 */
export const updatePhieuKham = async (id, data) => {
  try {
    const response = await api.put(`/phieu-kham/${id}`, data);
    return response.data;
  } catch (error) {
    console.error("Error updating phieu kham:", error);
    throw error;
  }
};

/**
 * Xóa phiếu khám
 * @param {number} id - ID phiếu khám
 * @returns {Promise}
 */
export const deletePhieuKham = async (id) => {
  try {
    const response = await api.delete(`/phieu-kham/${id}`);
    return response.data;
  } catch (error) {
    console.error("Error deleting phieu kham:", error);
    throw error;
  }
};

/**
 * Lấy danh sách phiếu khám theo thú cưng
 * @param {number} thuCungId - ID thú cưng
 * @returns {Promise}
 */
export const getPhieuKhamByPet = async (thuCungId) => {
  try {
    const response = await api.get(`/phieu-kham/thu-cung/${thuCungId}`);
    return response.data;
  } catch (error) {
    console.error("Error fetching phieu kham by pet:", error);
    throw error;
  }
};

/**
 * Lấy danh sách phiếu khám theo bác sĩ/nhân viên
 * @param {number} nhanVienId - ID nhân viên/bác sĩ
 * @param {number} page - Trang hiện tại
 * @param {number} perPage - Số bản ghi per trang
 * @returns {Promise}
 */
export const getPhieuKhamByDoctor = async (nhanVienId, page = 1, perPage = 15) => {
  try {
    const response = await api.get(`/phieu-kham/bac-si/${nhanVienId}`, {
      params: {
        page,
        per_page: perPage
      }
    });
    return response.data;
  } catch (error) {
    console.error("Error fetching phieu kham by doctor:", error);
    throw error;
  }
};

/**
 * Lấy danh sách phiếu khám hôm nay
 * @returns {Promise}
 */
export const getTodayExaminations = async () => {
  try {
    const response = await api.get("/phieu-kham-hom-nay");
    return response.data;
  } catch (error) {
    console.error("Error fetching today examinations:", error);
    throw error;
  }
};

export default {
  getAllPhieuKham,
  getPhieuKhamDetail,
  createPhieuKham,
  updatePhieuKham,
  deletePhieuKham,
  getPhieuKhamByPet,
  getPhieuKhamByDoctor,
  getTodayExaminations
};
