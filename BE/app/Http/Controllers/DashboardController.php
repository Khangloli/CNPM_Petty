<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ThanhToan;
use App\Models\LichHen;
use App\Models\KhachHang;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        // 1. Doanh thu hôm nay
        $todayRevenue = ThanhToan::whereDate('created_at', $today)->sum('tong_tien');
        $yesterdayRevenue = ThanhToan::whereDate('created_at', $yesterday)->sum('tong_tien');
        
        $revenueChange = 0;
        if ($yesterdayRevenue > 0) {
            $revenueChange = round((($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100, 1);
        }

        // 2. Lịch hẹn hôm nay
        $todayAppointments = LichHen::whereDate('ngay_gio', $today)->count();
        $completedAppointments = LichHen::whereDate('ngay_gio', $today)->where('trang_thai', 'completed')->count();
        $cancelledAppointments = LichHen::whereDate('ngay_gio', $today)->where('trang_thai', 'cancelled')->count();
        
        $todayAppointmentsList = LichHen::with(['khachHang', 'thuCung', 'dichVu', 'nhanVien'])
            ->whereDate('ngay_gio', $today)
            ->orderBy('ngay_gio', 'asc')
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'customer' => $item->khachHang ? $item->khachHang->full_name : 'Khách vãng lai',
                    'pet' => $item->thuCung ? $item->thuCung->ten_thu_cung : 'Không có',
                    'service' => $item->dichVu ? $item->dichVu->ten : 'Chưa chọn',
                    'time' => Carbon::parse($item->ngay_gio)->format('H:i'),
                    'status' => $item->trang_thai,
                    'staff' => $item->nhanVien ? $item->nhanVien->full_name : 'Chưa gán'
                ];
            });

        // 3. Khách hàng mới
        $newCustomers = KhachHang::whereDate('created_at', $today)->count();

        // 4. Doanh thu 7 ngày gần nhất
        $last7Days = [];
        $revenueData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $last7Days[] = $date->format('d/m');
            $revenueData[] = ThanhToan::whereDate('created_at', $date)->sum('tong_tien');
        }

        return response()->json([
            'status' => true,
            'data' => [
                'stats' => [
                    'todayRevenue' => (float)$todayRevenue,
                    'revenueChange' => $revenueChange,
                    'todayAppointments' => $todayAppointments,
                    'completedAppointments' => $completedAppointments,
                    'cancelledAppointments' => $cancelledAppointments,
                    'newCustomers' => $newCustomers,
                    'stockAlerts' => 5, // Mock for now
                ],
                'revenueChart' => [
                    'categories' => $last7Days,
                    'series' => $revenueData
                ],
                'todayAppointments' => $todayAppointmentsList
            ]
        ]);
    }
}
