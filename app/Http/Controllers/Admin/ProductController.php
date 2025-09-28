<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'admin') {
                abort(403, 'Unauthorized access.');
            }
            return $next($request);
        });

        $this->ensureStorageDirectoryExists();
        $this->createNoImagePlaceholder();
    }

    public function index()
    {
        $products = Product::orderBy('name')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
        ];

        if (Schema::hasColumn('products', 'description') && $request->has('description')) {
            $data['description'] = $request->description;
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $image->getClientOriginalName());

            $this->ensureDirectoryExists('public/products');

            try {
                $path = $image->storeAs('products', $filename, 'public');
                if ($path) {
                    $data['image'] = $filename;
                }
            } catch (\Exception $e) {
                try {
                    $uploadPath = public_path('storage/products');
                    if (!File::isDirectory($uploadPath)) {
                        File::makeDirectory($uploadPath, 0777, true);
                    }

                    if ($image->move($uploadPath, $filename)) {
                        $data['image'] = $filename;
                    }
                } catch (\Exception $innerEx) {
                    return redirect()->back()->withInput()->with(
                        'error',
                        'Failed to upload image. Error: ' . $innerEx->getMessage()
                    );
                }
            }
        }

        try {
            Product::create($data);
            return redirect()->route('admin.products.index')
                ->with('success', 'Produk berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with(
                'error',
                'Gagal menyimpan produk: ' . $e->getMessage()
            );
        }
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'price' => $request->price,
        ];

        if (Schema::hasColumn('products', 'description') && $request->has('description')) {
            $data['description'] = $request->description;
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $image->getClientOriginalName());

            if ($product->image) {
                $oldPath = public_path('storage/products/' . $product->image);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $this->ensureDirectoryExists('public/products');

            try {
                $path = $image->storeAs('products', $filename, 'public');
                if ($path) {
                    $data['image'] = $filename;
                }
            } catch (\Exception $e) {
                try {
                    $uploadPath = public_path('storage/products');
                    if (!File::isDirectory($uploadPath)) {
                        File::makeDirectory($uploadPath, 0777, true);
                    }

                    if ($image->move($uploadPath, $filename)) {
                        $data['image'] = $filename;
                    }
                } catch (\Exception $innerEx) {
                    return redirect()->back()->withInput()->with(
                        'error',
                        'Failed to upload image. Error: ' . $innerEx->getMessage()
                    );
                }
            }
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy(Product $product)
    {
        if ($product->saleDetails()->count() > 0) {
            return redirect()->route('admin.products.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah terkait dengan penjualan');
        }

        if ($product->image) {
            Storage::delete('public/products/' . $product->image);
        }

        $product->delete();
        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus');
    }

    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'stock_change' => 'required|integer',
            'note' => 'nullable|string|max:255',
        ]);

        $newStock = $product->stock + $request->stock_change;

        if ($newStock < 0) {
            return redirect()->back()->with('error', 'Stok tidak boleh kurang dari 0');
        }

        $product->update(['stock' => $newStock]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Stok produk berhasil diperbarui');
    }

    /**
     * Pastikan direktori penyimpanan gambar ada
     */
    private function ensureStorageDirectoryExists()
    {
        $storageDir = storage_path('app/public/products');

        if (!File::exists($storageDir)) {
            File::makeDirectory($storageDir, 0755, true, true);
        }
    }

    /**
     * Ensure directory exists
     */
    private function ensureDirectoryExists($path)
    {
        $fullPath = storage_path('app/' . $path);
        if (!File::isDirectory($fullPath)) {
            File::makeDirectory($fullPath, 0777, true);
        }
    }

    /**
     * Membuat gambar placeholder untuk 'no-image'
     */
    private function createNoImagePlaceholder()
    {
        $dir = public_path('images');
        $noImagePath = $dir . '/no-image.png';

        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        if (!File::exists($noImagePath)) {
            $width = 200;
            $height = 200;
            $img = imagecreatetruecolor($width, $height);

            $bgColor = imagecolorallocate($img, 240, 240, 240);
            $textColor = imagecolorallocate($img, 100, 100, 100);

            imagefilledrectangle($img, 0, 0, $width-1, $height-1, $bgColor);

            $text = 'No Image';
            $fontsize = 5;
            $textWidth = imagefontwidth($fontsize) * strlen($text);
            $textHeight = imagefontheight($fontsize);
            $x = ($width - $textWidth) / 2;
            $y = ($height - $textHeight) / 2;
            imagestring($img, $fontsize, $x, $y, $text, $textColor);

            imagepng($img, $noImagePath);
            imagedestroy($img);
        }
    }
}
