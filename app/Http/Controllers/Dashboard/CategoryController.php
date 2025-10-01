<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\CategoryRequest;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $data = Category::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($row) {
                    $url = $row->image ? asset('storage/' . $row->image) : asset('images/no-image.png');
                    return '<img src="' . $url . '" width="50" class="img-thumbnail">';
                })
                ->addColumn('action', function ($row) {
                    $btn = '
                    <a href="' . route('category.edit', $row->id) . '" class="btn btn-sm btn-warning">Edit</a>
                    <form action="' . route('category.destroy', $row->id) . '" method="POST" style="display:inline-block">
                        ' . csrf_field() . method_field("DELETE") . '
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin hapus?\')">Hapus</button>
                    </form>
                ';
                    return $btn;
                })
                ->rawColumns(['image', 'action'])
                ->make(true);
        }
        return view('pages.dashboard.category.index', [
            'title' => 'Kategori'
        ]);
    }

    public function create()
    {
        return view('pages.dashboard.category.create', [
            'title' => 'Tambah Kategori'
        ]);
    }
    public function store(CategoryRequest $request)
    {
        foreach ($request->category as $i => $cat) {
            $imagePath = null;
            if ($request->hasFile("category.$i.image")) {
                $file = $request->file("category.$i.image");
                $imagePath = $file->store('categories', 'public');
            }
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'image' => $imagePath,
            ]);
        }

        return redirect()->route('category.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('pages.dashboard.category.edit', [
            'title' => 'Edit Kategori',
            'category' => $category
        ]);
    }


    public function update(CategoryRequest $request, $id)
    {

        $category = Category::findOrFail($id);
        $data = $request->category[0];
        $category->name = $data['name'];
        $category->slug = Str::slug($data['name']);

        if ($request->hasFile('category.0.image')) {
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            $file = $request->file('category.0.image');
            $imagePath = $file->store('categories', 'public');
            $category->image = $imagePath;
        }

        $category->save();

        return redirect()->route('category.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $category = Category::with('products')->findOrFail($id);
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }
        $category->delete();
        return redirect()->route('category.index')->with('success', 'Kategori berhasil dihapus.');
    }

    public function massDestroy(Request $request)
    {
        $ids = $request->ids;
        $categories = Category::whereIn('id', $ids)->get();
        foreach ($categories as $category) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $category->delete();
        }
        return response()->json(['success' => 'Produk berhasil dihapus!']);
    }
}
