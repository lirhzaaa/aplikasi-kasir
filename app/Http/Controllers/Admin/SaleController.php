<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaleRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Exports\SalesExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['customer', 'user'])->orderBy('created_at', 'desc')->get();
        return view('admin.sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        return view('admin.sales.create', compact('customers', 'products'));
    }

    public function store(SaleRequest $request)
    {
        try {
            DB::beginTransaction();

            $totalPrice = 0;

            $sale = Sale::create([
                'customer_id' => $request->customer_id,
                'user_id' => Auth::user()->id,
                'sale_date' => $request->sale_date,
                'total_price' => 0,
            ]);

            foreach ($request->products as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi");
                }

                $subtotal = $product->price * $item['quantity'];
                $totalPrice += $subtotal;

                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                ]);

                $product->stock -= $item['quantity'];
                $product->save();
            }

            $sale->update(['total_price' => $totalPrice]);

            DB::commit();
            return redirect()->route('admin.sales.index')->with('success', 'Penjualan berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $sale = Sale::with(['customer', 'user', 'saleDetails.product'])->findOrFail($id);
        return view('admin.sales.show', compact('sale'));
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $sale = Sale::with('saleDetails.product')->findOrFail($id);

            foreach ($sale->saleDetails as $detail) {
                $product = $detail->product;
                $product->stock += $detail->quantity;
                $product->save();
            }

            $sale->delete();

            DB::commit();
            return redirect()->route('admin.sales.index')->with('success', 'Penjualan berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function export()
    {
        return Excel::download(new SalesExport, 'laporan-penjualan-' . date('Y-m-d') . '.xlsx');
    }

    public function receipt($id)
    {
        try {
            $sale = Sale::with(['customer', 'user', 'saleDetails.product'])->findOrFail($id);

            $pointsInfo = [
                'current' => 0,
                'earned' => 0,
                'new_total' => 0
            ];

            if ($sale->customer && $sale->customer->phone !== '-') {
                $memberPoint = DB::table('member_points')->where('customer_id', $sale->customer->id)->first();
                if ($memberPoint) {
                    $pointsEarned = floor($sale->total_price / 10000);
                    $pointsInfo = [
                        'current' => $memberPoint->points - $pointsEarned,
                        'earned' => $pointsEarned,
                        'new_total' => $memberPoint->points
                    ];
                }
            }

            $pdf = Pdf::loadView('pdf.receipt', compact('sale', 'pointsInfo'));
            return $pdf->download('receipt-' . $sale->id . '.pdf');
        } catch (\Exception $e) {
            Log::error('Receipt Generation Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Tidak dapat mengunduh bukti: ' . $e->getMessage());
        }
    }
}
