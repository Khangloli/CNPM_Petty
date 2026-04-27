import api from "./api";

export const listKhachHang = async () => {
  const response = await api.get("/khach-hang");
  return response.data.data;
};
