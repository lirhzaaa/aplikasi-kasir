<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Exports\SalesExport;
use App\Helpers\MemberPointHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index()
    {
        $userId = Auth::user()->id;

        $sales = Sale::with(['customer', 'user'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('staff.sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        return view('staff.sales.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'member_status' => 'required|in:member,non_member',
            'paid_amount' => 'required|numeric|min:0',
        ]);

        try {
            $totalPrice = 0;
            foreach ($request->products as $item) {
                $product = Product::findOrFail($item['product_id']);
                $totalPrice += $product->price * $item['quantity'];
            }

            $paidAmount = intval($request->paid_amount);

            if ($paidAmount < $totalPrice) {
                return redirect()->back()->with('error', 'Total bayar harus minimal sama dengan total belanja')->withInput();
            }

            $maxValue = 9223372036854775807;
            if ($totalPrice > $maxValue || $paidAmount > $maxValue) {
                return redirect()->back()->with('error', 'Total belanja atau bayar terlalu besar')->withInput();
            }

            session([
                'temp_sale' => [
                    'products' => $request->products,
                    'member_status' => $request->member_status,
                    'phone' => $request->phone,
                    'paid_amount' => $paidAmount,
                    'total_price' => $totalPrice
                ]
            ]);

            if ($request->member_status === 'member') {
                return redirect()->route('staff.sales.confirm');
            } else {
                return $this->processSale($request);
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Confirm page for member sales
     */
    public function confirm()
    {
        $tempSale = session('temp_sale');
        if (!$tempSale) {
            return redirect()->route('staff.sales.create')->with('error', 'Data penjualan tidak ditemukan');
        }

        $products = [];
        $totalPrice = 0;

        foreach ($tempSale['products'] as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $subtotal = $product->price * $item['quantity'];
                $products[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal
                ];
                $totalPrice += $subtotal;
            }
        }

        $customer = null;
        $points = 0;
        if (!empty($tempSale['phone'])) {
            $customer = Customer::where('phone', $tempSale['phone'])->first();
            if ($customer) {
                $this->ensureMemberPointsTableExists();
                $points = DB::table('member_points')->where('customer_id', $customer->id)->value('points') ?? 0;
            }
        }

        return view('staff.sales.confirm', compact('products', 'totalPrice', 'tempSale', 'customer', 'points'));
    }

    /**
     * Process the final sale after confirmation
     */
    public function processSale(Request $request)
    {
        $data = session('temp_sale') ?? $request->all();
        if (!$data) {
            return redirect()->route('staff.sales.create')->with('error', 'Data penjualan tidak ditemukan');
        }

        try {
            $this->ensureMemberPointsTableExists();
            DB::beginTransaction();

            $userId = Auth::user()->id;
            $totalPrice = min($data['total_price'], PHP_INT_MAX / 2);
            $paidAmount = min($data['paid_amount'], PHP_INT_MAX / 2);

            // Handle point redemption
            $pointsUsed = 0;
            $pointValue = 0;

            if ($data['member_status'] === 'member' && isset($request->use_points) && $request->use_points) {
                $customer = Customer::where('phone', $data['phone'])->first();
                if ($customer) {
                    $memberPoint = DB::table('member_points')->where('customer_id', $customer->id)->first();
                    if ($memberPoint && $memberPoint->points > 0) {
                        // Convert points to money (1 point = Rp 100)
                        $pointValue = $memberPoint->points * 100;
                        if ($pointValue > $totalPrice) {
                            $pointValue = $totalPrice;
                            $pointsUsed = ceil($totalPrice / 100);
                        } else {
                            $pointsUsed = $memberPoint->points;
                        }

                        // Update total price after point redemption
                        $totalPrice -= $pointValue;

                        // Update member points
                        DB::table('member_points')
                            ->where('customer_id', $customer->id)
                            ->update([
                                'points' => $memberPoint->points - $pointsUsed,
                                'updated_at' => now()
                            ]);
                    }
                }
            }

            $changeAmount = min($paidAmount - $totalPrice, PHP_INT_MAX / 2);

            $customer = null;
            $memberName = $request->member_name ?? null;

            if ($data['member_status'] === 'member') {
                $customer = Customer::where('phone', $data['phone'])->first();

                if (!$customer) {
                    $customer = Customer::create([
                        'name' => $memberName ?? 'Member #' . substr($data['phone'], -4),
                        'phone' => $data['phone']
                    ]);
                } elseif ($memberName && $memberName !== $customer->name) {
                    $customer->update(['name' => $memberName]);
                }
            } else {
                $customer = Customer::firstOrCreate(
                    ['name' => 'Pelanggan Umum'],
                    ['phone' => '-', 'address' => '-']
                );
            }

            $sale = Sale::create([
                'customer_id' => $customer->id,
                'user_id' => $userId,
                'sale_date' => now(),
                'total_price' => $totalPrice + $pointValue,
                'total_amount' => $totalPrice,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'points_used' => $pointsUsed,
                'points_value' => $pointValue
            ]);

            foreach ($data['products'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $subtotal = $product->price * $item['quantity'];

                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                ]);

                $product->stock -= $item['quantity'];
                $product->save();
            }

            $pointsInfo = [
                'current' => 0,
                'earned' => 0,
                'new_total' => 0,
                'used' => $pointsUsed,
                'value' => $pointValue
            ];

            if ($data['member_status'] === 'member') {
                $pointsEarned = floor($totalPrice / 10000);

                if ($pointsEarned > 0) {
                    $memberPoint = DB::table('member_points')->where('customer_id', $customer->id)->first();
                    $currentPoints = $memberPoint ? $memberPoint->points : 0;
                    $newTotalPoints = $currentPoints + $pointsEarned;

                    if ($memberPoint) {
                        DB::table('member_points')
                            ->where('customer_id', $customer->id)
                            ->update([
                                'points' => $newTotalPoints,
                                'updated_at' => now()
                            ]);
                    } else {
                        DB::table('member_points')->insert([
                            'customer_id' => $customer->id,
                            'points' => $pointsEarned,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }

                    $pointsInfo = [
                        'current' => $currentPoints,
                        'earned' => $pointsEarned,
                        'new_total' => $newTotalPoints,
                        'used' => $pointsUsed,
                        'value' => $pointValue
                    ];
                }
            }

            DB::commit();

            session()->forget('temp_sale');

            session([
                'points_info' => $pointsInfo
            ]);

            return redirect()->route('staff.sales.receipt', $sale->id)
                ->with('success', 'Pembelian berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('staff.sales.create')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified sale.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $sale = Sale::with(['customer', 'user', 'saleDetails.product'])->findOrFail($id);

        $pointsInfo = [
            'current' => 0,
            'earned' => floor($sale->total_price / 10000),
            'new_total' => 0
        ];

        if ($sale->customer->phone !== '-') {
            $memberPoint = DB::table('member_points')->where('customer_id', $sale->customer_id)->first();
            if ($memberPoint) {
                $pointsInfo = [
                    'current' => max(0, $memberPoint->points - floor($sale->total_price / 10000)),
                    'earned' => floor($sale->total_price / 10000),
                    'new_total' => $memberPoint->points
                ];
            }
        }

        return view('staff.sales.show', compact('sale', 'pointsInfo'));
    }

    /**
     * Generate and download PDF receipt
     */
    public function receipt(Sale $sale)
    {
        $pointsInfo = session('points_info') ?? [
            'current' => 0,
            'earned' => floor($sale->total_price / 10000),
            'new_total' => 0
        ];

        if ($sale->customer->phone !== '-') {
            $memberPoint = DB::table('member_points')->where('customer_id', $sale->customer_id)->first();
            if ($memberPoint) {
                $pointsInfo = [
                    'current' => max(0, $memberPoint->points - floor($sale->total_price / 10000)),
                    'earned' => floor($sale->total_price / 10000),
                    'new_total' => $memberPoint->points
                ];
            }
        }

        return view('staff.sales.receipt', compact('sale', 'pointsInfo'));
    }

    public function print(Sale $sale)
    {
        // Move your existing PDF generation code here
        // This will be called when user clicks the Print button
        // ...PDF generation code...
    }

    /**
     * Export sales data to Excel
     */
    public function export()
    {
        try {
            $userId = Auth::user()->id;
            $sales = Sale::with(['customer', 'user'])
                ->where('user_id', $userId)
                ->orderBy('created_at', 'desc')
                ->get();

            return Excel::download(new SalesExport($sales, false), 'laporan-penjualan-staff-' . now()->format('Y-m-d') . '.xlsx');
        } catch (\Exception $e) {
            Log::error('Export Excel Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Export gagal: ' . $e->getMessage());
        }
    }

    private function ensureMemberPointsTableExists()
    {
        if (!Schema::hasTable('member_points')) {
            Schema::create('member_points', function ($table) {
                $table->id();
                $table->unsignedBigInteger('customer_id');
                $table->integer('points')->default(0);
                $table->timestamps();

                $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            });
        }
    }
}
