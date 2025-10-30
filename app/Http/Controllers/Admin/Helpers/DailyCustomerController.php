<?php

namespace App\Http\Controllers\Admin\Helpers;

use App\Http\Controllers\Controller;
use App\Models\DailyCustomer;
use Illuminate\Http\Request;

class DailyCustomerController extends Controller
{
    public function __construct()
{
    // Only users with 'Adding-customers-daily' can access create/store
    $this->middleware('can:Adding-customers-daily')->only(['create', 'store']);

    // Only users with 'Editing-daily-customers' can access edit/update
    $this->middleware('can:Editing-daily-customers')->only(['edit', 'update']);

    // Only users with 'Eliminate-daily-customers' can access destroy
    $this->middleware('can:Eliminate-daily-customers')->only(['destroy']);

    // Viewing customers should be permission-controlled if needed
    // For example: $this->middleware('can:Viewing-daily-customers')->only(['index', 'picker', 'search']);
}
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

        return view('admin.helpers-data.daily_customers.index', compact('customers'));
    }

    public function create()
    {
        // reuse the same form for create/edit
        $customer = new DailyCustomer();
        return view('admin.helpers-data.daily_customers.form', compact('customer'));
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
        return view('admin.helpers-data.daily_customers.form', compact('customer'));
    }

    public function update(Request $request, \App\Models\DailyCustomer $daily_customer)
    {
        $data = $request->validate([
            'id'           => 'required|integer|unique:daily_customers,id,' . $daily_customer->id,
            'name'         => 'nullable|string|max:255',
            'phone'        => 'nullable|string|max:50',
            'company_name' => 'required|string|max:255',
        ]);

        $daily_customer->update($data); // cascades the ID change to daily_concrete_sales automatically

        return redirect()
            ->route('daily-customers.index')
            ->with('success', 'مشتری با موفقیت بروزرسانی شد.');
    }


    public function destroy(DailyCustomer $daily_customer)
    {
        // Check if customer has related concrete sales
        if ($daily_customer->concreteSales()->exists()) {
            alert()->error('خطا', 'امکان حذف وجود ندارد. این مشتری دارای فروش‌های ثبت شده است.');
            return redirect()->route('daily-customers.index');
        }

        $daily_customer->delete();
        
        alert()->success('موفق', 'مشتری حذف شد.');
        return redirect()->route('daily-customers.index');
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

        return view('admin.helpers-data.daily_customers.picker', compact('customers'));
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
