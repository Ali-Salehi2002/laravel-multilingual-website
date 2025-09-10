<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductForSale;
use App\Models\Sale;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $sales = Sale::with(['products', 'followups'])->latest()->paginate(10);
         return view('admin.sales.all' , compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = ProductForSale::all(); 
        return view('admin.sales.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $data = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'responsible_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'negotiation_start' => 'nullable|string|max:500',
            'main_negotiation' => 'nullable|string',
            'final_result' => 'nullable|in:lost,sold',
            'total_price' => 'nullable|numeric',
            'requested_products' => 'required|array',
            'estimated_volume' => 'array',
            'client_volume' => 'array',
            'unit_price' => 'array',
            'followups' => 'array',
        ]);

        // create sale
        $sale = auth()->user()->sales()->create($data);

        // store products
        foreach ($request->requested_products as $index => $product) {
            if ($product) {
                $sale->products()->create([
                    'requested_product' => $product,
                    'estimated_volume' => $request->estimated_volume[$index] ?? null,
                    'client_volume' => $request->client_volume[$index] ?? null,
                    'unit_price' => $request->unit_price[$index] ?? 0,
                ]);
            }
        }

        // store followups
        if ($request->followups) {
            foreach ($request->followups as $followup) {
                if ($followup) {
                    $sale->followups()->create([
                        'followup_text' => $followup,
                    ]);
                }
            }
        }

        return redirect()->route('sales.index')
            ->with('success', 'فروش با موفقیت ثبت شد.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        $sale->load(['products', 'followups']);
        return view('admin.sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        // Load related products and followups
        $sale->load(['products', 'followups']);
        $products = ProductForSale::all();
        return view('admin.sales.edit', compact('sale','products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        $data = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'responsible_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'negotiation_start' => 'nullable|string|max:500',
            'main_negotiation' => 'nullable|string',
            'final_result' => 'nullable|in:lost,sold',
            'total_price' => 'nullable|numeric',
            'requested_products' => 'required|array',
            'estimated_volume' => 'array',
            'client_volume' => 'array',
            'unit_price' => 'array',
            'followups' => 'array',
        ]);

        // Add or overwrite user_id with current logged-in user
            $data['user_id'] = auth()->id();

            // Update the sale
            $sale->update($data);

        // remove old products and re-insert (or update if you want)
        $sale->products()->delete();
        foreach ($request->requested_products as $index => $product) {
            if ($product) {
                $sale->products()->create([
                    'requested_product' => $product,
                    'estimated_volume' => $request->estimated_volume[$index] ?? null,
                    'client_volume' => $request->client_volume[$index] ?? null,
                    'unit_price' => $request->unit_price[$index] ?? 0,
                ]);
            }
        }

        // remove old followups and re-insert
        $sale->followups()->delete();
        if ($request->followups) {
            foreach ($request->followups as $followup) {
                if ($followup) {
                    $sale->followups()->create([
                        'followup_text' => $followup,
                    ]);
                }
            }
        }

        return redirect()->route('sales.index')
            ->with('success', 'فروش با موفقیت بروزرسانی شد.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        // delete related products and followups first
        $sale->products()->delete();
        $sale->followups()->delete();

        // delete sale
        $sale->delete();

        return redirect()->route('sales.index')
            ->with('success', 'فروش با موفقیت حذف شد.');
    }
}
