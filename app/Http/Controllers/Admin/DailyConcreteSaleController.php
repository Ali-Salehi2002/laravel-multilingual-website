<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\DailyConcreteSaleImport;
use App\Models\DailyConcreteSale;
use App\Models\DailyCustomer;
use App\Models\DailyReport;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Morilog\Jalali\CalendarUtils;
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
            'daily_report_id'     => 'required|exists:daily_reports,id',
            'sales'               => 'required|array|min:1',
            'sales.*.customer_id' => 'required|exists:daily_customers,id',
            'sales.*.product'     => 'required|string|max:255',
            'sales.*.sale'        => 'required|numeric|min:0',
        ]);

        // Only allow today, yesterday, or the day before
        $dailyReportDate = \App\Models\DailyReport::findOrFail($request->daily_report_id)->report_date;

        $today = \Carbon\Carbon::today();
        $yesterday = $today->copy()->subDay();
        $dayBefore = $today->copy()->subDays(2);

        // Convert both to date strings for easy comparison
        $reportDate = \Carbon\Carbon::parse($dailyReportDate)->toDateString();

        $allowedDates = [
            $today->toDateString(),
            $yesterday->toDateString(),
            $dayBefore->toDateString(),
        ];

        if (!in_array($reportDate, $allowedDates)) {
            return back()
                ->withErrors(['daily_report_id' => 'امکان انتخاب گزارشی بیش از دو روز قبل وجود ندارد.'])
                ->withInput();
        }

        // Save each sale
        foreach ($request->sales as $saleData) {
            \App\Models\DailyConcreteSale::create([
                'daily_report_id' => $request->daily_report_id,
                'customer_id'     => $saleData['customer_id'],
                'product'         => $saleData['product'],
                'sale'            => $saleData['sale'],
                'user_id'         => auth()->user()->id, 
            ]);
        }

        return redirect()
            ->route('daily-concrete-sales.index')
            ->with('success', 'فروش‌های بتن با موفقیت ثبت شدند.');
    }

    public function edit($id)
    {
        $sale = \App\Models\DailyConcreteSale::with('customer')->findOrFail($id);
        $dailyReports = \App\Models\DailyReport::orderBy('report_date', 'desc')->take(10)->get();

        return view('admin.daily_concrete_sales.edit', compact('sale', 'dailyReports'));
    }

    public function update(Request $request, $id)
    {
        // Validation
        $request->validate([
            'daily_report_id'     => 'required|exists:daily_reports,id',
            'customer_id'         => 'required|exists:daily_customers,id',
            'product'             => 'required|string|max:255',
            'sale'                => 'required|numeric|min:0',
        ]);

        // Find the sale record
        $sale = \App\Models\DailyConcreteSale::findOrFail($id);

        // Only allow today, yesterday, or the day before
        $dailyReportDate = \App\Models\DailyReport::findOrFail($request->daily_report_id)->report_date;

        $today = \Carbon\Carbon::today();
        $yesterday = $today->copy()->subDay();
        $dayBefore = $today->copy()->subDays(2);

        $reportDate = \Carbon\Carbon::parse($dailyReportDate)->toDateString();

        $allowedDates = [
            $today->toDateString(),
            $yesterday->toDateString(),
            $dayBefore->toDateString(),
        ];

        if (!in_array($reportDate, $allowedDates)) {
            return back()
                ->withErrors(['daily_report_id' => 'امکان ویرایش گزارشی بیش از دو روز قبل وجود ندارد.'])
                ->withInput();
        }

        // Update record
        $sale->update([
            'daily_report_id' => $request->daily_report_id,
            'customer_id'     => $request->customer_id,
            'product'         => $request->product,
            'sale'            => $request->sale,
            'user_id'         => auth()->user()->id,
        ]);

        return redirect()
            ->route('daily-concrete-sales.index')
            ->with('success', 'فروش بتن با موفقیت ویرایش شد.');
    }

    
    public function destroy(DailyConcreteSale $dailyConcreteSale)
    {
        $dailyConcreteSale->delete();
        return redirect()->route('daily-concrete-sales.index')->with('success', 'فروش بتن حذف شد.');
    }

    public function report(Request $request)
    {
        $query = DailyConcreteSale::query()->with('dailyReport', 'user');

        // Normalize helper: replaces persian digits with latin digits
        $normalize = function(string $s) {
            $persianNumbers = ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9'];
            return strtr(trim($s), $persianNumbers);
        };

        // parse input (jalali or gregorian) -> Carbon. if $end true -> endOfDay()
        $parseToCarbon = function(string $input, bool $end = false) use ($normalize) {
            $s = $normalize($input);
            // split by / - or whitespace
            $parts = preg_split('/[\/\-\s]+/', $s);
            try {
                if (count($parts) >= 3) {
                    $y = (int) $parts[0];
                    $m = (int) $parts[1];
                    $d = (int) $parts[2];

                    if ($y >= 1300) {
                        // assume jalali
                        [$gy, $gm, $gd] = CalendarUtils::toGregorian($y, $m, $d);
                        $c = Carbon::create($gy, $gm, $gd);
                    } else {
                        // assume gregorian
                        $c = Carbon::create($y, $m, $d);
                    }
                } else {
                    // fallback to Carbon parsing
                    $c = Carbon::parse($s);
                }
            } catch (\Throwable $e) {
                // on parse error fallback to now (or throw) — here return null to let caller ignore
                return null;
            }
            return $end ? $c->endOfDay() : $c->startOfDay();
        };

        // Filter by date range (inputs are in Jalali format from client)
        if ($request->filled('from')) {
            $fromCarbon = $parseToCarbon($request->input('from'), false);
            if ($fromCarbon) {
                $query->whereHas('dailyReport', function($q) use ($fromCarbon) {
                    // if report_date is DATETIME or DATE, comparing with date string is fine
                    $q->where('report_date', '>=', $fromCarbon->toDateString());
                });
            }
        }

        if ($request->filled('to')) {
            $toCarbon = $parseToCarbon($request->input('to'), true); // include entire day
            if ($toCarbon) {
                $query->whereHas('dailyReport', function($q) use ($toCarbon) {
                    $q->where('report_date', '<=', $toCarbon->toDateString());
                });
            }
        }

        // Sort by sale descending
        $query->orderBy('sale', 'desc');

        $dailyConcretes = $query->paginate(20);

        return view('admin.daily_concrete_sales.report', compact('dailyConcretes'));
    }


   public function monthlyUserReport(Request $request)
    {
        // 1) Read Jalali inputs (defaults to current Jalali year/month)
        $jYear  = (int) $request->get('year', Jalalian::now()->getYear());
        $jMonth = (int) $request->get('month', Jalalian::now()->getMonth());

        // 2) Convert first day of Jalali month -> Gregorian (start)
        [$gYearStart, $gMonthStart, $gDayStart] = CalendarUtils::toGregorian($jYear, $jMonth, 1);
        $start = Carbon::create($gYearStart, $gMonthStart, $gDayStart)->startOfDay();

        // 3) Compute start of next Jalali month -> Gregorian (exclusive end)
        if ($jMonth === 12) {
            $nextJYear = $jYear + 1;
            $nextJMonth = 1;
        } else {
            $nextJYear = $jYear;
            $nextJMonth = $jMonth + 1;
        }
        [$gYearNext, $gMonthNext, $gDayNext] = CalendarUtils::toGregorian($nextJYear, $nextJMonth, 1);
        $end = Carbon::create($gYearNext, $gMonthNext, $gDayNext)->startOfDay(); // exclusive

        // 4) number of Jalali days in the month
        $daysInMonth = $end->diffInDays($start);

        // 5) load customers that have concrete sales in this period
        //    (if you want ALL customers regardless of sales, replace with DailyCustomer::orderBy('company_name')->get();)
        $customers = DailyCustomer::whereHas('concreteSales', function($q) use ($start, $end) {
            $q->whereHas('dailyReport', function($qq) use ($start, $end) {
                // report_date is assumed in Gregorian in daily_reports table
                $qq->where('report_date', '>=', $start)
                ->where('report_date', '<', $end);
            });
        })->orderBy('company_name')->get();

        // 6) load concrete sales in the same period with their dailyReport
        $salesRows = DailyConcreteSale::with('dailyReport')
            ->whereHas('dailyReport', function($q) use ($start, $end) {
                $q->where('report_date', '>=', $start)
                ->where('report_date', '<', $end);
            })
            ->get();

        // 7) convert each sale's report_date -> Jalali date string and count per customer-day
        //    key format: "{customer_id}-{jalali_Y-m-d}"
        $sales = [];
        foreach ($salesRows as $r) {
            if (! $r->dailyReport || ! $r->dailyReport->report_date) continue;
            $c = Carbon::parse($r->dailyReport->report_date);
            $jDate = Jalalian::fromCarbon($c)->format('Y-m-d'); // e.g. "1404-07-12"
            $key = $r->customer_id . '-' . $jDate;
            $sales[$key] = ($sales[$key] ?? 0) + 1;
        }

        // 8) build points for chartjs-matrix and yLabels from company_name
        $points = [];
        $yLabels = [];
        foreach ($customers as $i => $customer) {
            $yLabels[] = $customer->company_name ?? ($customer->name ?? "Customer {$customer->id}");
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $jDate = sprintf('%04d-%02d-%02d', $jYear, $jMonth, $d);
                $key = $customer->id . '-' . $jDate;
                $count = $sales[$key] ?? 0;
                $points[] = [
                    'x' => $d,
                    'y' => $i,
                    'v' => $count,
                ];
            }
        }

        // 9) pass variables to the view (view can be the same chart view)
        return view('admin.reports.user_purchases_chart', compact(
            'jYear', 'jMonth', 'daysInMonth', 'customers', 'sales', 'points', 'yLabels'
        ));
    }
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new DailyConcreteSaleImport(), $request->file('file'));

        return back()->with('success', 'فایل با موفقیت وارد شد!');
    }

}
