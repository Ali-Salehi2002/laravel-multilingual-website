<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyConcreteSale;
use App\Models\DailyReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;

class DailyConcreteSaleController extends Controller
{
    public function index()
    {
       // Get today's date
        $today = now()->toDateString();

        // Check if a report exists for today
        $todayReport = DailyReport::whereDate('report_date', $today)->first();

        // If no report exists for today, create one
        if (!$todayReport) {
            $todayReport = DailyReport::create([
                'report_date' => $today,
                'day_of_week' => Jalalian::now()->format('%A') 
            ]);
        } 

        $dailyConcretes = DailyConcreteSale::with(['user'])
            ->paginate(10);

        return view('admin.daily_concrete_sales.index', compact('dailyConcretes'));
    }
 
    public function create(Request $request)
    {
        // ensure there's a report for today
        $today = now()->toDateString();
        DailyReport::firstOrCreate(
            ['report_date' => $today],
            ['day_of_week' => Jalalian::now()->format('%A')]
        );

        // get today and previous 2 days (3 records)
        $dailyReports = DailyReport::whereBetween('report_date', [
            now()->subDays(2)->toDateString(),
            now()->toDateString()
        ])->orderBy('report_date', 'desc')->get();

        // prefer request value, otherwise default to latest report id (if exists)
        $selectedReport = $request->input('daily_report_id') ?? ($dailyReports->first()->id ?? null);

        return view('admin.daily_concrete_sales.create', compact('dailyReports', 'selectedReport'));
    }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'daily_report_id'          => 'required|exists:daily_reports,id',
            'sales'                    => 'required|array|min:1',
            'sales.*.customer_id'      => 'required|exists:daily_customers,id',
            'sales.*.customer_name'    => 'required|string|max:255',
            'sales.*.product'          => 'required|string|in:بتن,ماشین آلات',
            'sales.*.sale'             => 'required|numeric|min:0',
        ]);

        // Only allow today or yesterday
        $dailyReportDate = DailyReport::findOrFail($request->daily_report_id)->report_date;
        $today = Carbon::today()->toDateString();
        $yesterday = Carbon::yesterday()->toDateString();

        if (!in_array($dailyReportDate, [$today, $yesterday])) {
            return back()->withErrors(['daily_report_id' => 'امکان انتخاب بیش از یک روز قبل وجود ندارد.'])->withInput();
        }

        // Save each sale
        foreach ($request->sales as $saleData) {
            DailyConcreteSale::create([
                'daily_report_id' => $request->daily_report_id,
                'customer_id'     => $saleData['customer_id'],
                'customer_name'   => $saleData['customer_name'], // now filled
                'product'         => $saleData['product'],
                'sale'            => $saleData['sale'],
                'user_id'         => auth()->user()->id,
            ]);
        }

        return redirect()->route('daily-concrete-sales.index')->with('success', 'فروش‌های بتن با موفقیت ثبت شدند.');
    }

    public function edit($id)
    {
        $dailyConcreteSale = DailyConcreteSale::findOrFail($id);

        $dailyReports = DailyReport::all();

        // resolve the customer_id based on customer_name
        $customer = \DB::table('daily_customers')
            ->where('company_name', $dailyConcreteSale->customer_name)
            ->first();

        // inject customer_id dynamically
        $dailyConcreteSale->customer_id = $customer ? $customer->id : null;

        return view('admin.daily_concrete_sales.edit', compact('dailyConcreteSale', 'dailyReports'));
    }


    public function update(Request $request, $id)
    {
        // Validation
        $request->validate([
            'daily_report_id'   => 'required|exists:daily_reports,id',
            'customer_id'       => 'required|exists:daily_customers,id',
            'customer_name'     => 'required|string|max:255',
            'product'           => 'required|string|in:بتن,ماشین آلات',
            'sale'              => 'required|numeric|min:0',
        ]);

        // Only allow up to 3 days old
        $dailyReportDate = DailyReport::findOrFail($request->daily_report_id)->report_date;
        $dailyReportDate = \Carbon\Carbon::parse($dailyReportDate)->toDateString();

        $limitDate = \Carbon\Carbon::today()->subDays(3)->toDateString(); // 3 days ago

        if ($dailyReportDate < $limitDate) {
            return back()->withErrors(['daily_report_id' => 'امکان انتخاب بیش از ۳ روز قبل وجود ندارد.'])->withInput();
        }

        // Find the sale row
        $dailyConcreteSale = DailyConcreteSale::findOrFail($id);

        // Update fields
        $dailyConcreteSale->update([
            'daily_report_id' => $request->daily_report_id,
            'customer_id'     => $request->customer_id,
            'customer_name'   => $request->customer_name,
            'product'         => $request->product,
            'sale'            => $request->sale,
            'user_id'         => auth()->user()->id,
        ]);

        return redirect()->route('daily-concrete-sales.index')->with('success', 'فروش بتن با موفقیت ویرایش شد.');
    }


    
    public function destroy(DailyConcreteSale $dailyConcreteSale)
    {
        $dailyConcreteSale->delete();
        return redirect()->route('daily-concrete-sales.index')->with('success', 'فروش بتن حذف شد.');
    }

   public function report(Request $request)
    {
        $query = DailyConcreteSale::query()->with('dailyReport', 'user');

        // Filter by date range
        if ($request->filled('from')) {
            $query->whereHas('dailyReport', function($q) use ($request) {
                $q->where('report_date', '>=', $request->from);
            });
        }

        if ($request->filled('to')) {
            $query->whereHas('dailyReport', function($q) use ($request) {
                $q->where('report_date', '<=', $request->to);
            });
        }

        // Sort by sale descending
        $query->orderBy('sale', 'desc');

        $dailyConcretes = $query->paginate(20);

        return view('admin.daily_concrete_sales.report', compact('dailyConcretes'));
    }

}
