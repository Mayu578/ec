<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Section;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;



class ProductController extends Controller
{

    /**
     * 商品一覧
     */
    public function index()
    {
        $products = Product::with('section')->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * 商品追加フォーム
     */
    public function create()
    {
        $sections = Section::all(); // セクション選択用
        return view('admin.products.create', compact('sections'));
    }


    public function store(Request $request)
    {
        // バリデーション
        $validated = $request->validate([
            'name'        => 'required',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string', //任意
            'quantity'    => 'required|integer|min:0',
            'section_id'  => 'required|exists:sections,id',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'

        ]);


        // 画像をリサイズして保存

        if ($request->hasFile('image')) {
            $imageFile = $request->file('image');

            // ImageManager を生成
            $manager = new ImageManager(new Driver());

            // 画像読み込み & リサイズ
            $image = $manager->read($imageFile)
                ->cover(400, 400);

            $filename = time() . '.webp';

            $image = $manager->read($imageFile)
                ->cover(400, 400)
                ->toWebp(80);

            $image->save(storage_path('app/public/products/' . $filename));

            $validated['image'] = 'products/' . $filename;
        }

        // 画像処理の後
        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', '商品を追加しました');
    }

    /**
     * 編集フォーム
     */
    public function edit(Product $product)
    {
        $sections = Section::all(); // セクション一覧
        return view('admin.products.edit', compact('product', 'sections'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'description' => 'nullable|string',
            'section_id' => 'required|exists:sections,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $manager = new ImageManager(new Driver());

            $image = $manager->read($request->file('image'))
                ->cover(400, 400);

            $filename = time() . '.' . $request->file('image')->getClientOriginalExtension();
            $image->save(storage_path('app/public/products/' . $filename));

            $validated['image'] = 'products/' . $filename;
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', '商品を更新しました');
    }



    /**
     * 削除
     */
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.products.index')
            ->with('success', 'Delete the products');
    }
}
