<?php

namespace App\Http\Controllers\Admin\Helpers;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{



   public function index()
    {
        $suppliers = Supplier::latest()->get();
        return view('admin.helpers.suppliers.index', compact('suppliers'));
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
        return view('admin.helpers.suppliers.edit', compact('supplier'));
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
        $supplier->delete();
        return redirect()->route('suppliers.index')
            ->with('success', 'تأمین‌کننده حذف شد.');
    }
}
