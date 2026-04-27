<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLichHenRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // route is protected by auth:sanctum in routes, so allow here
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'ten_khach_hang' => ['nullable', 'string', 'max:255'],
            'sdt_lien_he' => ['nullable', 'string', 'max:20'],
            'ten_thu_cung' => ['nullable', 'string', 'max:255'],
            'dich_vu_id' => ['required', 'exists:dich_vus,id'],
            'ngay_gio' => ['required', 'date'],
            'dia_chi' => ['nullable', 'string', 'max:500'],
            'ghi_chu' => ['nullable', 'string'],
            'huong_dan' => ['nullable', 'string'],
            'trang_thai' => ['nullable', 'string', 'in:pending,confirmed,completed,cancelled'],
            'thu_cung_id' => ['nullable', 'exists:thu_cungs,id'],
            'nhan_vien_id' => ['nullable', 'exists:nhan_viens,id'],
            'thanh_toan_id' => ['nullable', 'exists:thanh_toans,id'],
        ];
    }
}
