<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $startDate = request('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = request('end_date', Carbon::now()->format('Y-m-d'));
        
        $sales = Sale::with(['customer', 'user'])
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->orderBy('sale_date', 'desc')
            ->get();
            
        $totalSales = $sales->sum('total_price');
        $totalTransactions = $sales->count();
        
        $topProducts = DB::table('sale_details')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->whereBetween('sales.sale_date', [$startDate, $endDate])
            ->select('products.name', DB::raw('SUM(sale_details.quantity) as total_sold'), 
                     DB::raw('SUM(sale_details.subtotal) as total_revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_revenue')
            ->limit(5)
            ->get();
            
        return view('admin.reports.index', compact('sales', 'totalSales', 'totalTransactions', 
                                                  'topProducts', 'startDate', 'endDate'));
    }
    
    public function inventory()
    {
        $products = Product::orderBy('name')->get();
        $lowStock = $products->where('stock', '<', 10)->count();
        
        return view('admin.reports.inventory', compact('products', 'lowStock'));
    }
    
    public function sales()
    {
        $year = request('year', Carbon::now()->year);
        $month = request('month', Carbon::now()->month);
        
        $startDate = Carbon::createFromDate($year, $month, 1)->format('Y-m-d');
        $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth()->format('Y-m-d');
        
        $dailySales = Sale::selectRaw('DATE(sale_date) as sale_day, SUM(total_price) as daily_total, COUNT(*) as transaction_count')
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->groupBy('sale_day')
            ->orderBy('sale_day')
            ->get();
        
        $monthlySummary = [
            'total' => Sale::whereBetween('sale_date', [$startDate, $endDate])->sum('total_price'),
            'count' => Sale::whereBetween('sale_date', [$startDate, $endDate])->count(),
            'average' => $dailySales->avg('daily_total') ?? 0
        ];
            
        return view('admin.reports.sales', compact('dailySales', 'monthlySummary', 'year', 'month'));
    }
}