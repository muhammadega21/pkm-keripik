<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Milon\Barcode\DNS1D;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    private function ean13_check_digit($digits)
    {
        $digits = str_pad($digits, 12, '0', STR_PAD_LEFT);
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $sum += ($i % 2 === 0) ? $digits[$i] : $digits[$i] * 3;
        }
        $check = (10 - ($sum % 10)) % 10;
        return $check;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Product::with(['images', 'category'])->latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($row) {
                    $mainImage = $row->images->where('is_main', 1)->first();
                    $url = $mainImage ? asset('storage/' . $mainImage->path) : asset('images/no-image.png');
                    return '<img src="' . $url . '" width="50" class="img-thumbnail">';
                })
                ->addColumn('qr_code', function ($row) {
                    if ($row->qr_code) {
                        $url = asset('storage/' . $row->qr_code);
                        return '<div class="text-center">
                                    <img src="' . $url . '" width="50" class="img-thumbnail mb-1">
                                    <br>
                                    <a href="' . $url . '" download class="btn btn-sm btn-success mt-1">
                                        Download
                                    </a>
                                </div>';
                    }
                    return 'N/A';
                })
                ->addColumn('barcode', function ($row) {
                    if ($row->barcode) {
                        $url = asset('storage/' . $row->barcode);
                        return '<div class="text-center">
                                    <img src="' . $url . '" width="50" class="img-thumbnail mb-1">
                                    <br>
                                    <a href="' . $url . '" download class="btn btn-sm btn-success mt-1">
                                        Download
                                    </a>
                                </div>';
                    }
                    return 'N/A';
                })
                ->addColumn('action', function ($row) {
                    $btn = '
                    <div class="d-flex gap-1">
                    <a href="' . route('product.edit', $row->id) . '" class="btn btn-sm btn-warning">Edit</a>
                    <form action="' . route('product.destroy', $row->id) . '" method="POST" style="display:inline-block">
                        ' . csrf_field() . method_field("DELETE") . '
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin hapus?\')">Hapus</button>
                    </form>
                    </div>
                ';
                    return $btn;
                })
                ->rawColumns(['image', 'qr_code', 'barcode', 'action'])
                ->make(true);
        }
        return view('pages.dashboard.product.index', [
            'title' => 'Produk'
        ]);
    }

    public function create()
    {
        $categories = Category::all();
        return view('pages.dashboard.product.create', [
            'title' => 'Tambah Produk',
            'categories' => $categories
        ]);
    }

    public function store(ProductRequest $request)
    {
        $products = $request->product;

        foreach ($products as $index => $prod) {
            $product = new Product();
            $product->name = $prod['name'];
            $product->slug = Str::slug($prod['name']);
            $product->description = $prod['description'] ?? null;
            $product->price = $prod['price'];
            $product->stock = $prod['stock'] ?? 0;
            $product->category_id = $prod['category_id'] ?? null;

            // Generate SKU
            $prefix = strtoupper(substr($prod['name'], 0, 3));
            $product->sku = $prefix . '-' . strtoupper(Str::random(5));
            $product->save();

            $barcodeNumber = str_pad($product->id, 13, '0', STR_PAD_LEFT);
            $product->barcode_number = $barcodeNumber;

            // Generate QR Code
            $qrPath = 'qrcodes/' . $product->id . '.svg';
            $url = route('product.detail', $product->slug);
            Storage::disk('public')->put(
                $qrPath,
                QrCode::format('svg')->size(300)->generate($url)
            );

            // Generate Barcode
            $d = new DNS1D();
            $barcode = $d->getBarcodeSVG($barcodeNumber, 'C128', 3, 50);
            $barcodePath = 'barcodes/' . $product->id . '.svg';
            Storage::disk('public')->put($barcodePath, $barcode);

            $product->qr_code = $qrPath;
            $product->barcode = $barcodePath;
            $product->save();

            // Simpan gambar produk
            if (!empty($prod['images'])) {
                foreach ($prod['images'] as $index => $image) {
                    $path = $image->store('products', 'public');
                    $product->images()->create([
                        'path' => $path,
                        'is_main' => $index === 0 ? true : false
                    ]);
                }
            }
        }

        return redirect()->route('product.index')->with('success', 'Produk berhasil ditambahkan!');
    }


    public function edit($id)
    {
        $product = Product::with('images')->findOrFail($id);
        $categories = Category::all();
        return view('pages.dashboard.product.edit', [
            'title' => 'Edit Produk',
            'product' => $product,
            'categories' => $categories
        ]);
    }

    public function update(ProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->input('product')[0];
        $product->name = $data['name'];
        $product->slug = Str::slug($data['name']);
        $product->description = $data['description'] ?? null;
        $product->price = $data['price'];
        $product->stock = $data['stock'] ?? 0;
        $product->category_id = $data['category_id'] ?? null;
        $product->save();

        // Simpan barcode_number = 12 digit
        $barcode12 = str_pad($product->id, 12, '0', STR_PAD_LEFT);
        $product->barcode_number = $barcode12;

        // QR Code
        $qrPath = 'qrcodes/' . $product->id . '.svg';
        $url = route('product.detail', $product->slug);

        if (Storage::disk('public')->exists($qrPath)) {
            Storage::disk('public')->delete($qrPath);
        }
        Storage::disk('public')->put(
            $qrPath,
            QrCode::format('svg')->size(300)->generate($url)
        );

        // Generate Barcode (EAN13 valid → 13 digit)
        $check = $this->ean13_check_digit($barcode12);
        $barcodeFull = $barcode12 . $check;
        $d = new DNS1D();
        $barcode = $d->getBarcodeSVG($barcodeFull, 'EAN13', 3, 50);
        $barcodePath = 'barcodes/' . $product->id . '.svg';

        if (Storage::disk('public')->exists($barcodePath)) {
            Storage::disk('public')->delete($barcodePath);
        }
        Storage::disk('public')->put($barcodePath, $barcode);

        $product->update([
            'qr_code' => $qrPath,
            'barcode' => $barcodePath,
        ]);

        return redirect()->route('product.index')->with('success', 'Produk berhasil diperbarui!');
    }



    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->images) {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        }
        if ($product->qr_code) {
            Storage::disk('public')->delete($product->qr_code);
        }
        if ($product->barcode) {
            Storage::disk('public')->delete($product->barcode);
        }
        $product->delete();

        return redirect()->route('product.index')->with('success', 'Produk berhasil dihapus!');
    }

    public function massDestroy(Request $request)
    {
        $ids = $request->ids;
        $products = Product::whereIn('id', $ids)->get();
        foreach ($products as $product) {
            if ($product->images) {
                foreach ($product->images as $image) {
                    Storage::disk('public')->delete($image->path);
                    $image->delete();
                }
            }
            if ($product->qr_code) {
                Storage::disk('public')->delete($product->qr_code);
            }
            if ($product->barcode) {
                Storage::disk('public')->delete($product->barcode);
            }
            $product->delete();
        }
        return response()->json(['success' => 'Produk berhasil dihapus!']);
    }

    public function uploadImages(Request $request, $id)
    {
        $request->validate([
            'photos' => 'required|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'photos.required' => 'Gambar wajib diisi.',
            'photos.array' => 'Gambar harus berupa array.',
            'photos.*.image' => 'Setiap file harus berupa gambar.',
            'photos.*.mimes' => 'Gambar harus berformat jpeg, png, jpg, gif, atau svg.',
            'photos.*.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $product = Product::with('images')->findOrFail($id);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('products', 'public');
                $product->images()->create([
                    'path' => $path,
                    'is_main' => $product->images->isEmpty() && $index === 0 ? true : false
                ]);
            }
        }

        return redirect()->back()->with('success', 'Gambar berhasil diunggah!');
    }

    public function destroyImage($imageId)
    {
        $image = ProductImage::findOrFail($imageId);
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return redirect()->back()->with('success', 'Gambar berhasil dihapus!');
    }
}
