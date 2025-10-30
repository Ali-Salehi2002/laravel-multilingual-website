<?php

namespace App\Http\Controllers\Admin\Helpers;

use App\Http\Controllers\Controller;
use App\Models\ProductForSale;
use Illuminate\Http\Request;

class ProductForSaleController extends Controller
{
    public function __construct()
    {
        // Only users with 'Add-sales-opportunity-products' can access create/store
        $this->middleware('can:Add-sales-opportunity-products')->only(['create', 'store']);

        // Only users with 'Edit-sales-opportunity-products' can access edit/update
        $this->middleware('can:Edit-sales-opportunity-products')->only(['edit', 'update']);

        // Only users with 'Remove-sales-opportunity-products' can access destroy
        $this->middleware('can:Remove-sales-opportunity-products')->only(['destroy']);

        // Viewing products is assumed open, but can be restricted if needed
        // $this->middleware('can:View-sales-opportunity-products')->only(['index']);
    }

   public function index()
    {
        $products = ProductForSale::all();
        return view('admin.helpers-data.productForSale.all', compact('products'));
    }

    public function create()
    {
        return view('admin.helpers-data.productForSale.create');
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
        return view('admin.helpers-data.productForSale.edit', compact('product'));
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
        // Check if product is used in any sales
        if ($product->saleProducts()->exists()) {
            alert()->error('خطا', 'امکان حذف وجود ندارد. این محصول در فروش‌ها استفاده شده است.');
            return redirect()->route('sale.products.index');
        }

        $product->delete();
        
        alert()->success('موفق', 'محصول با موفقیت حذف شد.');
        return redirect()->route('sale.products.index');
    }

}
