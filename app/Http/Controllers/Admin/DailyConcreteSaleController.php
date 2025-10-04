<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyConcreteSale;
use App\Models\DailyReport;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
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
        // Validate the request
        $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'sales' => 'required|array|min:1',
            'sales.*.customer_name' => 'required|string|max:255',
            'sales.*.product' => 'required|string|in:بتن,ماشین آلات',
            'sales.*.sale' => 'required|numeric|min:0',
        ]);

        // Ensure daily_report_id is today or yesterday
        $dailyReportDate = \App\Models\DailyReport::findOrFail($request->daily_report_id)->report_date;
        $today = \Carbon\Carbon::today()->toDateString();
        $yesterday = \Carbon\Carbon::yesterday()->toDateString();
        if (!in_array($dailyReportDate, [$today, $yesterday])) {
            return back()->withErrors(['daily_report_id' => 'امکان انتخاب بیش از یک روز قبل وجود ندارد.'])->withInput();
        }

        // Loop through each sale row and create records
        foreach ($request->sales as $saleData) {
            DailyConcreteSale::create([
                'daily_report_id' => $request->daily_report_id,
                'customer_name' => $saleData['customer_name'],
                'product' => $saleData['product'],
                'sale' => $saleData['sale'],
                'user_id' => auth()->id(),
            ]);
        }

        return redirect()->route('daily-reports.index')->with('success', 'فروش‌های بتن با موفقیت ثبت شدند.');
    }

    public function edit(DailyConcreteSale $dailyConcreteSale)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        return view('admin.daily_concrete_sales.create', compact('dailyConcreteSale', 'dailyReports'));
    }

    public function update(Request $request, DailyConcreteSale $dailyConcreteSale)
    {
        $data = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'customer_name'   => 'required|string|max:255',
            'product'         => 'required|string|max:255',
            'sale'            => 'required|numeric|min:0',
        ]);

        $dailyConcreteSale->update($data);

        return redirect()->route('daily-reports.index')->with('success', 'فروش بتن بروزرسانی شد.');
    }
    
    public function destroy(DailyConcreteSale $dailyConcreteSale)
    {
        $dailyConcreteSale->delete();
        return redirect()->route('daily-reports.index')->with('success', 'فروش بتن حذف شد.');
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
    public function monthlyUserReport(Request $request)
    {
        // Get month/year from request or default to current month
        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;

        $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;

        // Get all users
        $users = User::all();

        // Get all sales for that month
        $sales = DailyConcreteSale::whereYear('created_at', $year)
                            ->whereMonth('created_at', $month)
                            ->get()
                            ->groupBy(function($sale) {
                                return $sale->user_id . '-' . $sale->created_at->format('Y-m-d');
                            });

        return view('admin.reports.monthly-user', compact('users', 'daysInMonth', 'month', 'year', 'sales'));
    }

}
