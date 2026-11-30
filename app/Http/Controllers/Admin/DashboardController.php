<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan Ringkasan Dashboard Admin YMW Wardrobe.
     */
    public function index()
    {
        $totalRevenue = Order::whereIn('status', ['processing', 'shipped', 'completed'])
            ->sum('total_amount');

        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $completedOrders = Order::where('status', 'completed')->count();

        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $totalCategories = Category::count();
        $totalUsers = User::where('role', 'user')->count();

        $recentOrders = Order::with('user')
            ->latest()
            ->take(6)
            ->get();

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        $totalReviews = Review::count();
        $averageReviewRating = round((float) (Review::avg('rating') ?? 0), 1);
        $unrepliedReviewsCount = Review::whereNull('admin_reply')->count();
        $recentReviews = Review::with(['user', 'product'])
            ->latest()
            ->take(5)
            ->get();

        // Data awal untuk grafik penjualan default (Harian)
        $initialChartData = $this->getSalesData('daily');

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'totalProducts',
            'activeProducts',
            'totalCategories',
            'totalUsers',
            'recentOrders',
            'lowStockProducts',
            'totalReviews',
            'averageReviewRating',
            'unrepliedReviewsCount',
            'recentReviews',
            'initialChartData'
        ));
    }

    /**
     * Endpoint JSON API untuk Data Grafik Penjualan (Harian, Mingguan, Bulanan, Tahunan).
     */
    public function salesChart(Request $request): JsonResponse
    {
        $period = $request->get('period', 'daily');
        if (! in_array($period, ['daily', 'weekly', 'monthly', 'yearly'], true)) {
            $period = 'daily';
        }

        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $start = null;
        $end = null;

        if ($startDate && $endDate) {
            try {
                $start = Carbon::parse($startDate)->startOfDay();
                $end = Carbon::parse($endDate)->endOfDay();
                if ($start->gt($end)) {
                    $temp = $start;
                    $start = $end->copy()->startOfDay();
                    $end = $temp->copy()->endOfDay();
                }
            } catch (\Exception $e) {
                $start = null;
                $end = null;
            }
        }

        $data = $this->getSalesData($period, $start, $end);

        return response()->json($data);
    }

    /**
     * Mengambil dan mengagregasi data penjualan berdasarkan periode.
     *
     * @return array<string, mixed>
     */
    public function getSalesData(string $period, ?Carbon $start = null, ?Carbon $end = null): array
    {
        return match ($period) {
            'weekly' => $this->getWeeklySalesData($start, $end),
            'monthly' => $this->getMonthlySalesData($start, $end),
            'yearly' => $this->getYearlySalesData($start, $end),
            default => $this->getDailySalesData($start, $end),
        };
    }

    /**
     * Query dasar untuk pesanan yang sah sebagai penjualan.
     */
    protected function getEligibleOrdersQuery()
    {
        return Order::whereIn('status', ['processing', 'shipped', 'completed']);
    }

    /**
     * Data Penjualan Harian (Continuous 30 hari atau rentang tanggal kustom).
     *
     * @return array<string, mixed>
     */
    protected function getDailySalesData(?Carbon $start = null, ?Carbon $end = null): array
    {
        $isCustom = ($start !== null && $end !== null);

        if (! $isCustom) {
            $end = Carbon::today()->endOfDay();
            $start = Carbon::today()->subDays(29)->startOfDay();
        }

        $labels = [];
        $data = [];
        $ordersCount = [];
        $totalRevenue = 0;
        $totalOrders = 0;

        $current = $start->copy();
        while ($current->lte($end)) {
            $dayOrders = $this->getEligibleOrdersQuery()
                ->whereDate('created_at', $current)
                ->get();

            $sum = (float) $dayOrders->sum('total_amount');
            $count = $dayOrders->count();

            $labels[] = $current->format('d/m');
            $data[] = $sum;
            $ordersCount[] = $count;

            $totalRevenue += $sum;
            $totalOrders += $count;

            $current->addDay();
        }

        $periodTitle = $isCustom
            ? $start->translatedFormat('d M Y').' - '.$end->translatedFormat('d M Y')
            : '30 Hari Terakhir';

        return [
            'period' => 'daily',
            'period_title' => $periodTitle,
            'date_range' => $start->translatedFormat('d M Y').' - '.$end->translatedFormat('d M Y'),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'labels' => $labels,
            'data' => $data,
            'orders_count' => $ordersCount,
            'total_revenue' => $totalRevenue,
            'total_revenue_formatted' => 'Rp '.number_format($totalRevenue, 0, ',', '.'),
            'total_orders' => $totalOrders,
            'has_data' => $totalRevenue > 0 || $totalOrders > 0,
        ];
    }

    /**
     * Data Penjualan Mingguan (Continuous 12 minggu atau rentang tanggal kustom).
     *
     * @return array<string, mixed>
     */
    protected function getWeeklySalesData(?Carbon $start = null, ?Carbon $end = null): array
    {
        $isCustom = ($start !== null && $end !== null);

        if (! $isCustom) {
            $end = Carbon::today()->endOfWeek()->endOfDay();
            $start = Carbon::today()->subWeeks(11)->startOfWeek()->startOfDay();
        } else {
            $start = $start->copy()->startOfWeek()->startOfDay();
            $end = $end->copy()->endOfWeek()->endOfDay();
        }

        $labels = [];
        $data = [];
        $ordersCount = [];
        $totalRevenue = 0;
        $totalOrders = 0;

        $current = $start->copy();
        while ($current->lte($end)) {
            $weekEnd = $current->copy()->endOfWeek()->endOfDay();

            $weekOrders = $this->getEligibleOrdersQuery()
                ->whereBetween('created_at', [$current, $weekEnd])
                ->get();

            $sum = (float) $weekOrders->sum('total_amount');
            $count = $weekOrders->count();

            $labels[] = $current->format('d/m');
            $data[] = $sum;
            $ordersCount[] = $count;

            $totalRevenue += $sum;
            $totalOrders += $count;

            $current->addWeek();
        }

        $periodTitle = $isCustom
            ? $start->translatedFormat('d M Y').' - '.$end->translatedFormat('d M Y')
            : '12 Minggu Terakhir';

        return [
            'period' => 'weekly',
            'period_title' => $periodTitle,
            'date_range' => $start->translatedFormat('d M Y').' - '.$end->translatedFormat('d M Y'),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'labels' => $labels,
            'data' => $data,
            'orders_count' => $ordersCount,
            'total_revenue' => $totalRevenue,
            'total_revenue_formatted' => 'Rp '.number_format($totalRevenue, 0, ',', '.'),
            'total_orders' => $totalOrders,
            'has_data' => $totalRevenue > 0 || $totalOrders > 0,
        ];
    }

    /**
     * Data Penjualan Bulanan (Continuous 12 bulan atau rentang tanggal kustom).
     *
     * @return array<string, mixed>
     */
    protected function getMonthlySalesData(?Carbon $start = null, ?Carbon $end = null): array
    {
        $isCustom = ($start !== null && $end !== null);

        if (! $isCustom) {
            $end = Carbon::today()->endOfMonth()->endOfDay();
            $start = Carbon::today()->subMonths(11)->startOfMonth()->startOfDay();
        } else {
            $start = $start->copy()->startOfMonth()->startOfDay();
            $end = $end->copy()->endOfMonth()->endOfDay();
        }

        $labels = [];
        $data = [];
        $ordersCount = [];
        $totalRevenue = 0;
        $totalOrders = 0;

        $current = $start->copy();
        while ($current->lte($end)) {
            $monthOrders = $this->getEligibleOrdersQuery()
                ->whereYear('created_at', $current->year)
                ->whereMonth('created_at', $current->month)
                ->get();

            $sum = (float) $monthOrders->sum('total_amount');
            $count = $monthOrders->count();

            $labels[] = $current->translatedFormat("M 'y");
            $data[] = $sum;
            $ordersCount[] = $count;

            $totalRevenue += $sum;
            $totalOrders += $count;

            $current->addMonth();
        }

        $periodTitle = $isCustom
            ? $start->translatedFormat('d M Y').' - '.$end->translatedFormat('d M Y')
            : '12 Bulan Terakhir';

        return [
            'period' => 'monthly',
            'period_title' => $periodTitle,
            'date_range' => $start->translatedFormat('d M Y').' - '.$end->translatedFormat('d M Y'),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'labels' => $labels,
            'data' => $data,
            'orders_count' => $ordersCount,
            'total_revenue' => $totalRevenue,
            'total_revenue_formatted' => 'Rp '.number_format($totalRevenue, 0, ',', '.'),
            'total_orders' => $totalOrders,
            'has_data' => $totalRevenue > 0 || $totalOrders > 0,
        ];
    }

    /**
     * Data Penjualan Tahunan (Continuous 5 tahun atau rentang tanggal kustom).
     *
     * @return array<string, mixed>
     */
    protected function getYearlySalesData(?Carbon $start = null, ?Carbon $end = null): array
    {
        $isCustom = ($start !== null && $end !== null);

        if (! $isCustom) {
            $end = Carbon::today()->endOfYear()->endOfDay();
            $start = Carbon::today()->subYears(4)->startOfYear()->startOfDay();
        } else {
            $start = $start->copy()->startOfYear()->startOfDay();
            $end = $end->copy()->endOfYear()->endOfDay();
        }

        $labels = [];
        $data = [];
        $ordersCount = [];
        $totalRevenue = 0;
        $totalOrders = 0;

        $current = $start->copy();
        while ($current->lte($end)) {
            $yearOrders = $this->getEligibleOrdersQuery()
                ->whereYear('created_at', $current->year)
                ->get();

            $sum = (float) $yearOrders->sum('total_amount');
            $count = $yearOrders->count();

            $labels[] = $current->format('Y');
            $data[] = $sum;
            $ordersCount[] = $count;

            $totalRevenue += $sum;
            $totalOrders += $count;

            $current->addYear();
        }

        $periodTitle = $isCustom
            ? $start->format('Y').' - '.$end->format('Y')
            : '5 Tahun Terakhir';

        return [
            'period' => 'yearly',
            'period_title' => $periodTitle,
            'date_range' => $start->format('Y').' - '.$end->format('Y'),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'labels' => $labels,
            'data' => $data,
            'orders_count' => $ordersCount,
            'total_revenue' => $totalRevenue,
            'total_revenue_formatted' => 'Rp '.number_format($totalRevenue, 0, ',', '.'),
            'total_orders' => $totalOrders,
            'has_data' => $totalRevenue > 0 || $totalOrders > 0,
        ];
    }
}
