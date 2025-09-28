<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private $dailyLabels;
    private $dailySalesData;
    public function index()
    {
        $user = Auth::user();

        if ($user && $user->role === 'admin') {
            return $this->adminDashboard();
        } else {
            return $this->staffDashboard();
        }
    }

    private function adminDashboard()
    {
        $productCount = Product::count();
        $customerCount = Customer::count();
        $lowStockCount = Product::where('stock', '<', 10)->count();

        $today = Carbon::today();

        $totalPriceColumn = $this->getTotalPriceColumnName();
        $dateColumn = Schema::hasColumn('sales', 'sale_date') ? 'sale_date' : 'created_at';

        $todaySales = Sale::whereDate($dateColumn, $today)
            ->sum($totalPriceColumn);

        $todayTransactions = Sale::whereDate($dateColumn, $today)
            ->count();

        $startOfMonth = Carbon::now()->startOfMonth();
        $monthlySales = Sale::whereBetween($dateColumn, [$startOfMonth, Carbon::now()])
            ->sum($totalPriceColumn);

            $monthlySalesData = $this->getMonthlySalesData();

            $topProducts = $this->getTopProductSales();
            $topProductNames = $topProducts['names'];
            $topProductSales = $topProducts['sales'];
        
            // Tambahkan ini untuk mengambil recent sales
            $recentSales = Sale::with('customer')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        
            $salesData = $this->getMonthlySalesData();
            $dailyLabels = $this->dailyLabels;
            $dailySalesData = $this->dailySalesData;
        
            return view('dashboard', compact(
                'productCount',
                'customerCount',
                'lowStockCount',
                'todaySales',
                'todayTransactions',
                'monthlySales',
                'dailyLabels',
                'dailySalesData',
                'topProductNames',
                'topProductSales',
                'recentSales'  // Sekarang variabel ini sudah didefinisikan
            ));
    }

    private function staffDashboard()
    {
        $userId = Auth::user()->id;

        $today = Carbon::today();

        $totalPriceColumn = $this->getTotalPriceColumnName();
        $dateColumn = Schema::hasColumn('sales', 'sale_date') ? 'sale_date' : 'created_at';

        $todaySales = Sale::where('user_id', $userId)
            ->whereDate($dateColumn, $today)
            ->sum($totalPriceColumn);

        $todayTransactions = Sale::where('user_id', $userId)
            ->whereDate($dateColumn, $today)
            ->count();

        $startOfMonth = Carbon::now()->startOfMonth();
        $monthlySales = Sale::where('user_id', $userId)
            ->whereBetween($dateColumn, [$startOfMonth, Carbon::now()])
            ->sum($totalPriceColumn);

        $recentSales = Sale::with('customer')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'todaySales',
            'todayTransactions',
            'monthlySales',
            'recentSales'
        ));
    }

    private function getTotalPriceColumnName()
    {
        $possibleColumns = ['total_price', 'total_amount', 'amount', 'grand_total'];

        foreach ($possibleColumns as $column) {
            if (Schema::hasColumn('sales', $column)) {
                return $column;
            }
        }

        return 'total_amount';
    }

    private function getMonthlySalesData()
    {
        $dateColumn = Schema::hasColumn('sales', 'sale_date') ? 'sale_date' : 'created_at';
    
        $dates = collect();
        $salesData = collect();
    
        for ($i = -6; $i <= 3; $i++) {
            $date = Carbon::today()->addDays($i);
            $dates->push($date->format('d F Y'));
    
            $sales = DB::table('sales')
                ->join('sale_details', 'sales.id', '=', 'sale_details.sale_id')
                ->whereDate($dateColumn, $date->format('Y-m-d'))
                ->sum('sale_details.quantity');
    
            $salesData->push((int)$sales);
        }
    
        \Log::info('Labels: ', $dates->toArray());
        \Log::info('Sales Data: ', $salesData->toArray());
    
        $this->dailyLabels = $dates->toArray();
        $this->dailySalesData = $salesData->toArray();
    
        return $salesData->toArray();
    }


    private function getTopProductSales()
    {
        if (!Schema::hasTable('sale_details') ||
            !Schema::hasColumn('sale_details', 'product_id') ||
            !Schema::hasColumn('sale_details', 'quantity')) {
            return [
                'names' => ['Data tidak tersedia'],
                'sales' => [100]
            ];
        }

        $currentYear = date('Y');

        $topProducts = DB::table('sale_details')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->whereYear(DB::raw('COALESCE(sales.sale_date, sales.created_at)'), $currentYear)
            ->select('products.name', DB::raw('SUM(sale_details.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->take(4)
            ->get();

        if ($topProducts->isEmpty()) {
            return [
                'names' => ['Belum ada penjualan'],
                'sales' => [100]
            ];
        }

        $totalTopSales = $topProducts->sum('total_sold');

        $totalAllSales = DB::table('sale_details')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->whereYear(DB::raw('COALESCE(sales.sale_date, sales.created_at)'), $currentYear)
            ->sum('sale_details.quantity');

        $otherProductsSales = $totalAllSales - $totalTopSales;

        $productNames = $topProducts->pluck('name')->toArray();
        $productSales = $topProducts->pluck('total_sold')->toArray();

        if ($otherProductsSales > 0) {
            $productNames[] = 'Lainnya';
            $productSales[] = $otherProductsSales;
        }

        return [
            'names' => $productNames,
            'sales' => $productSales
        ];
    }
}
