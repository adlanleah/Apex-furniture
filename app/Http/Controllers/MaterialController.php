<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $materials = Material::query()
            ->when($request->q, fn ($q, $t) => $q->where('name', 'like', "%$t%"))
            ->when($request->low, fn ($q) => $q->whereColumn('stock_qty', '<=', 'reorder_level'))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('materials.index', compact('materials'));
    }

    public function create()
    {
        return view('materials.form', ['material' => new Material(['unit' => 'pcs'])]);
    }

    public function store(Request $request)
    {
        Material::create($this->validated($request));

        return redirect()->route('materials.index')->with('success', 'Material added to inventory.');
    }

    public function edit(Material $material)
    {
        return view('materials.form', compact('material'));
    }

    public function update(Request $request, Material $material)
    {
        $material->update($this->validated($request));

        return redirect()->route('materials.index')->with('success', 'Material updated.');
    }

    public function destroy(Material $material)
    {
        $material->delete();

        return back()->with('success', 'Material deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:120',
            'unit' => 'required|string|max:20',
            'stock_qty' => 'required|numeric|min:0',
            'reorder_level' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
        ]);
    }
}
