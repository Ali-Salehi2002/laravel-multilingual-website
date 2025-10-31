<?php

namespace App\Http\Controllers\Admin\Helpers;

use App\Http\Controllers\Controller;
use App\Models\ProductForSale;
use Illuminate\Http\Request;

class ProductForSaleController extends Controller
{
    public function __construct()
    {
        // اطلاعات اولیه / محصولات فرصت فروش
        $base = 'initial-information.sales-opportunity-products';

        // View index
        $this->middleware("can:{$base}.view")->only(['index']);

        // Create/store
        $this->middleware("can:{$base}.create")->only(['create', 'store']);

        // Edit/update
        $this->middleware("can:{$base}.edit")->only(['edit', 'update']);

        // Delete
        $this->middleware("can:{$base}.delete")->only(['destroy']);
    }

   public function index()
    {
        $products = ProductForSale::all();
        return view('admin.helpers.productForSale.all', compact('products'));
    }

    public function create()
    {
        return view('admin.helpers.productForSale.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        ProductForSale::create($request->all());
        return redirect()->route('sale.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(ProductForSale $product)
    {
        return view('admin.helpers.productForSale.edit', compact('product'));
    }

    public function update(Request $request, ProductForSale $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        $product->update($request->all());

        return redirect()->route('sale.products.index')->with('success', 'Product updated successfully.');
    }


  public function destroy(ProductForSale $product)
    {
        $product->delete();
        return redirect()->route('sale.products.index')
                        ->with('success', 'Product deleted successfully.');
    }

}
