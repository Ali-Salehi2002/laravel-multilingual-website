<?php

namespace App\Http\Controllers\Admin\Helpers;

use App\Http\Controllers\Controller;
use App\Models\DailyCustomer;
use Illuminate\Http\Request;

class DailyCustomerController extends Controller
{
   public function index(Request $request)
    {
        $query = DailyCustomer::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('company_name', 'LIKE', "%{$search}%");
            });
        }

        $customers = $query->orderBy('id', 'desc')->get();

        return view('admin.helpers.daily_customers.index', compact('customers'));
    }

    public function create()
    {
        // reuse the same form for create/edit
        $customer = new DailyCustomer();
        return view('admin.helpers.daily_customers.form', compact('customer'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id'           => 'nullable|integer|unique:daily_customers,id',
             'name'         => 'nullable|string|max:255',
            'phone'        => 'nullable|string|max:50',
            'company_name' => 'required|string|max:255',
        ]);

        // If a custom ID is provided, disable auto-increment
        $customer = new \App\Models\DailyCustomer($data);

        if (!empty($data['id'])) {
            $customer->id = $data['id'];
        }

        $customer->save();

        return redirect()
            ->route('daily-customers.index')
            ->with('success', 'مشتری با موفقیت ذخیره شد.');
    }


    public function edit(DailyCustomer $daily_customer)
    {
        // route-model-binding variable name matches the route placeholder
        $customer = $daily_customer;
        return view('admin.helpers.daily_customers.form', compact('customer'));
    }

    public function update(Request $request, \App\Models\DailyCustomer $daily_customer)
    {
        $data = $request->validate([
            'id'           => 'required|integer|unique:daily_customers,id,' . $daily_customer->id,
            'name'         => 'nullable|string|max:255',
            'phone'        => 'nullable|string|max:50',
            'company_name' => 'required|string|max:255',
        ]);

        // If the ID is changed
        if ($data['id'] != $daily_customer->id) {
        $oldId = $daily_customer->id;

        // Check for duplicate ID
        if (\App\Models\DailyCustomer::find($data['id'])) {
            return back()->withErrors(['id' => 'این شناسه قبلاً استفاده شده است.'])->withInput();
        }

        // Update related tables first
        \App\Models\DailyConcreteSale::where('customer_id', $oldId)->update(['customer_id' => $data['id']]);

        // Update the primary key in place
        \DB::table('daily_customers')->where('id', $oldId)->update(['id' => $data['id']]);

        // Update other attributes
        $daily_customer->fill($data)->save();

        return redirect()
            ->route('daily-customers.index')
            ->with('success', "شناسه مشتری از {$oldId} به {$daily_customer->id} تغییر کرد و اطلاعات بروزرسانی شد.");
    }

        // Normal update if ID has not changed
        $daily_customer->update($data);

        return redirect()
            ->route('daily-customers.index')
            ->with('success', 'مشتری با موفقیت بروزرسانی شد.');
    }


    public function destroy(DailyCustomer $daily_customer)
    {
        $daily_customer->delete();
        return redirect()->route('daily-customers.index')->with('success', 'مشتری حذف شد.');
    }

    public function picker(Request $request)
    {
        $query = DailyCustomer::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('id', 'like', "%{$q}%")
                    ->orWhere('company_name', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%");
            });
        }

        $customers = $query->paginate(20)->withQueryString();

        return view('admin.helpers.daily_customers.picker', compact('customers'));
    }

    public function search(Request $request)
    {
        $q = $request->q ?? '';

        $customers = \App\Models\DailyCustomer::query()
            ->where('id', 'like', "%{$q}%")
            ->orWhere('company_name', 'like', "%{$q}%")
            ->orWhere('name', 'like', "%{$q}%")
            ->limit(50) // limit results for performance
            ->get();

        // Return as JSON
        return response()->json($customers);
    }

}
