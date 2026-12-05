<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('name', 'like', "%$t%")->orWhere('sku', 'like', "%$t%")))
            ->when($request->category, fn ($q, $c) => $q->where('category_id', $c))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('products.index', ['products' => $products, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        return $this->form(new Product(['is_active' => true, 'production_days' => 7]));
    }

    public function store(Request $request)
    {
        $product = Product::create($this->validated($request));
        $this->syncMaterials($product, $request);

        return redirect()->route('products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        return $this->form($product);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));
        $this->syncMaterials($product, $request);

        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'Product deleted.');
    }

    private function form(Product $product)
    {
        $product->load('materials');

        return view('products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'materials' => Material::orderBy('name')->get(),
        ]);
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'sku' => 'required|string|max:50|unique:products,sku' . ($product ? ',' . $product->id : ''),
            'base_price' => 'required|numeric|min:0',
            'production_days' => 'required|integer|min:1|max:365',
            'description' => 'nullable|string|max:1000',
            'materials' => 'nullable|array',
            'materials.*' => 'nullable|numeric|min:0',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        unset($data['materials']);

        return $data;
    }

    /** materials[<material_id>] = quantity needed per unit (blank/0 removes it). */
    private function syncMaterials(Product $product, Request $request): void
    {
        $sync = [];
        foreach ((array) $request->input('materials', []) as $id => $qty) {
            if ((float) $qty > 0) $sync[$id] = ['qty_per_unit' => $qty];
        }
        $product->materials()->sync($sync);
    }
}
