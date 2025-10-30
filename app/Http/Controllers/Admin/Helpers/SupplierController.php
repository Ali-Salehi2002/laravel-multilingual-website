<?php

namespace App\Http\Controllers\Admin\Helpers;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{

    public function __construct()
    {
        // Only users with 'Add-Suppliers' can access store
        $this->middleware('can:Add-Suppliers')->only(['store', 'create']);

        // Only users with 'edit-suppliers' can access edit/update
        $this->middleware('can:edit-suppliers')->only(['edit', 'update']);

        // Only users with 'delete-suppliers' can access destroy
        $this->middleware('can:delete-suppliers')->only(['destroy']);

        // Viewing suppliers assumed open, but can be restricted if needed
        // $this->middleware('can:view-suppliers')->only(['index']);
    }

   public function index()
    {
        $suppliers = Supplier::latest()->get();
        return view('admin.helpers-data.suppliers.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Supplier::create(['name' => $request->name]);

        return redirect()->route('suppliers.index')
            ->with('success', 'تأمین‌کننده با موفقیت افزوده شد.');
    }

    public function edit(Supplier $supplier)
    {
        return view('admin.helpers-data.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $supplier->update(['name' => $request->name]);

        return redirect()->route('suppliers.index')
            ->with('success', 'تأمین‌کننده با موفقیت ویرایش شد.');
    }

    public function destroy(Supplier $supplier)
    {
        // Check if supplier has related daily input materials
        if ($supplier->dailyInputMaterials()->exists() || $supplier->dailyInputIngredients()->exists()) {
            alert()->error('خطا', 'امکان حذف وجود ندارد. این تأمین‌کننده دارای سوابق خرید است.');
            return redirect()->route('suppliers.index');
        }

        $supplier->delete();
        
        alert()->success('موفق', 'تأمین‌کننده حذف شد.');
        return redirect()->route('suppliers.index');
    }
}
