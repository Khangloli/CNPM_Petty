<?php

namespace App\Http\Controllers;

use App\Models\ThanhToan;
use Illuminate\Http\Request;

class ThanhToanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ThanhToan $thanhToan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ThanhToan $thanhToan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ThanhToan $thanhToan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function pay(Request $request)
    {
        $validated = $request->validate([
            'lich_hen_id' => 'required|exists:lich_hens,id',
            'gia_dich_vu' => 'required|numeric|min:0',
            'chi_phi_phat_sinh' => 'nullable|numeric|min:0',
        ]);

        $lichHen = \App\Models\LichHen::findOrFail($validated['lich_hen_id']);

        $chiPhiPhatSinh = $validated['chi_phi_phat_sinh'] ?? 0;
        $tongTien = $validated['gia_dich_vu'] + $chiPhiPhatSinh;

        $thanhToan = ThanhToan::create([
            'lich_hen_id' => $lichHen->id,
            'gia_dich_vu' => $validated['gia_dich_vu'],
            'chi_phi_phat_sinh' => $chiPhiPhatSinh,
            'tong_tien' => $tongTien,
            'trang_thai' => 'paid',
        ]);

        $lichHen->update([
            'thanh_toan_id' => $thanhToan->id,
            'tong_tien' => $tongTien,
            'trang_thai_thanh_toan' => 'paid',
            'trang_thai' => 'completed',
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Thanh toán thành công',
            'data' => $thanhToan
        ]);
    }
}
