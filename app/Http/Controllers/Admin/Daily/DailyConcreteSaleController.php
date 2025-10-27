<?php

namespace App\Http\Controllers\Admin\Daily;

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
    public function __construct()
    {
        // 🔹 Viewing permissions
        $this->middleware('can:seein-selling-concrete')
            ->only(['index', 'show']);
        
        // 🔹 Creating sales (manual or import)
        $this->middleware('can:Selling-concrete')
            ->only(['create', 'store', 'import']);
        
        // 🔹 Editing existing daily sales
        $this->middleware('can:Edit-Daily-Sales')
            ->only(['edit', 'update']);
        
        // 🔹 Deleting daily sales
        $this->middleware('can:Delete-daily-sales')
            ->only(['destroy']);
        
        // 🔹 Monthly sales summary / chart
        $this->middleware('can:Monthly-Sales-Report')
            ->only(['yearlyReport', 'monthlyUserReport']);
        
        // 🔹 Weekly concrete sales chart/report
        $this->middleware('can:weekly-concrete-sales')
            ->only(['weeklySalesReport']);
        
        // 🔹 Detailed sales report by customer
        $this->middleware('can:Daily-sales-report-of-concrete')
            ->only(['report']);
    }
    public function index()
    {
        // Use the actual relation name: concreteSales
        $dailyReports = DailyReport::withCount('concreteSales')
            ->withSum('concreteSales', 'sale')        // will create concrete_sales_sum_sale
            ->orderByDesc('report_date')
            ->paginate(10);

        // Make a nicer attribute: total_volume
        $dailyReports->getCollection()->transform(function ($report) {
            $report->total_volume = $report->concrete_sales_sum_sale ?? 0;
            return $report;
        });

        return view('admin.daily-sales.daily_concrete_sales.index', compact('dailyReports'));
    } 

    public function create(Request $request)
    {
        // ensure there's a report for today
        $today = now()->toDateString();
        DailyReport::firstOrCreate(
            ['report_date' => $today],
        );

        // get today and previous 2 days (3 records)
        $dailyReports = DailyReport::whereBetween('report_date', [
            now()->subDays(2)->toDateString(),
            now()->toDateString()
        ])->orderBy('report_date', 'desc')->get();

        // prefer request value, otherwise default to latest report id (if exists)
        $selectedReport = $request->input('daily_report_id') ?? ($dailyReports->first()->id ?? null);

        return view('admin.daily-sales.daily_concrete_sales.create', compact('dailyReports', 'selectedReport'));
    }

    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'report_date'         => 'required|string', // Jalali date from date picker
            'sales'               => 'required|array|min:1',
            'sales.*.customer_id' => 'required|exists:daily_customers,id',
            'sales.*.product'     => 'required|string|max:255',
            'sales.*.sale'        => 'required|numeric|min:0',
        ]);

        // Convert Jalali date to Gregorian
        $parts = explode('/', $request->report_date);
        if (count($parts) !== 3) {
            return back()->withErrors(['report_date' => 'فرمت تاریخ نامعتبر است'])->withInput();
        }

        [$jy, $jm, $jd] = $parts;

        [$gy, $gm, $gd] = \Morilog\Jalali\CalendarUtils::toGregorian((int)$jy, (int)$jm, (int)$jd);
        $reportDate = \Carbon\Carbon::create($gy, $gm, $gd)->startOfDay();

        // Ensure report exists (create if missing)
        $dailyReport = \App\Models\DailyReport::firstOrCreate(
            ['report_date' => $reportDate->toDateString()],
        );

        // Save each sale
        foreach ($request->sales as $saleData) {
            \App\Models\DailyConcreteSale::create([
                'daily_report_id' => $dailyReport->id,
                'customer_id'     => $saleData['customer_id'],
                'product'         => $saleData['product'],
                'sale'            => $saleData['sale'],
                'user_id'         => auth()->user()->id,
            ]);
        }

        alert()->success('موفق', 'ثبت فروش با موفقیت انجام شد.');

        return redirect()
            ->route('daily-concrete-sales.index');
    }

    public function edit($id)
    {
        $sale = \App\Models\DailyConcreteSale::with(['dailyReport', 'customer'])->findOrFail($id);

        return view('admin.daily-sales.daily_concrete_sales.edit', compact('sale'));
    }

    public function update(Request $request, $id)
    {
        $sale = \App\Models\DailyConcreteSale::findOrFail($id);

        // Validate
        $request->validate([
            'report_date'      => 'required|string',
            'customer_id'      => 'required|exists:daily_customers,id',
            'product'          => 'required|string|max:255',
            'sale'             => 'required|numeric|min:0',
        ]);

        // Convert Jalali date to Gregorian
        $reportDate = \Morilog\Jalali\CalendarUtils::toGregorian(
            ...explode('/', $request->report_date)
        );
        $gregorianDate = \Carbon\Carbon::create($reportDate[0], $reportDate[1], $reportDate[2]);

        // Find or create DailyReport
        $dailyReport = \App\Models\DailyReport::firstOrCreate(
            ['report_date' => $gregorianDate->toDateString()],
        );

        // Update sale
        $sale->update([
            'daily_report_id' => $dailyReport->id,
            'customer_id'     => $request->customer_id,
            'product'         => $request->product,
            'sale'            => $request->sale,
            'user_id'         => auth()->user()->id,
        ]);

        alert()->success('موفق', 'ویرایش فروش با موفقیت انجام شد.');

        return redirect()->route('daily-concrete-sales.index');
    }
    
    public function destroy(DailyConcreteSale $dailyConcreteSale)
    {
        $dailyConcreteSale->delete();

        alert()->success('موفق', 'حذف فروش با موفقیت انجام شد.');

        return redirect()->route('daily-concrete-sales.index')->with('success', 'فروش بتن حذف شد.');
    }

    public function report(Request $request)
    {
        $query = DailyConcreteSale::query()
            ->with('customer', 'dailyReport', 'user')
            ->selectRaw('customer_id, SUM(sale) as total_sale')
            ->groupBy('customer_id')
            ->orderByDesc('total_sale'); // <- added: largest -> smallest

        // Normalize helper
        $normalize = function(string $s) {
            $persianNumbers = ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9'];
            return strtr(trim($s), $persianNumbers);
        };

        $parseToCarbon = function(string $input, bool $end = false) use ($normalize) {
            $s = $normalize($input);
            $parts = preg_split('/[\/\-\s]+/', $s);
            try {
                if (count($parts) >= 3) {
                    $y = (int) $parts[0];
                    $m = (int) $parts[1];
                    $d = (int) $parts[2];

                    if ($y >= 1300) {
                        [$gy, $gm, $gd] = CalendarUtils::toGregorian($y, $m, $d);
                        $c = Carbon::create($gy, $gm, $gd);
                    } else {
                        $c = Carbon::create($y, $m, $d);
                    }
                } else {
                    $c = Carbon::parse($s);
                }
            } catch (\Throwable $e) {
                return null;
            }
            return $end ? $c->endOfDay() : $c->startOfDay();
        };

        if ($request->filled('from')) {
            $fromCarbon = $parseToCarbon($request->input('from'), false);
            if ($fromCarbon) {
                $query->whereHas('dailyReport', function($q) use ($fromCarbon) {
                    $q->where('report_date', '>=', $fromCarbon->toDateString());
                });
            }
        }

        if ($request->filled('to')) {
            $toCarbon = $parseToCarbon($request->input('to'), true);
            if ($toCarbon) {
                $query->whereHas('dailyReport', function($q) use ($toCarbon) {
                    $q->where('report_date', '<=', $toCarbon->toDateString());
                });
            }
        }

        $dailyConcretes = $query->paginate(20);
        $totalSale = $dailyConcretes->sum('total_sale');

        return view('admin.daily-sales.daily_concrete_sales.report', compact('dailyConcretes', 'totalSale'));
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
        return view('admin.daily-sales.reports.user_purchases_chart', compact(
            'jYear', 'jMonth', 'daysInMonth', 'customers', 'sales', 'points', 'yLabels'
        ));
    }
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]); 

        Excel::import(new DailyConcreteSaleImport(), $request->file('file'));

        alert()->success('موفق', 'فایل با موفقیت وارد شد');

        return back();
    }

    public function show(DailyReport $daily_concrete_sale)
    {
        $dailyReport = $daily_concrete_sale;
        $concreteSales = $dailyReport->concreteSales()->with(['customer', 'user'])->get();

        return view('admin.daily-sales.daily_concrete_sales.show', compact('dailyReport', 'concreteSales'));
    }

    public function yearlyReport(Request $request)
    {
        // 1) Determine the year
        $year = (int) $request->get('year', now()->year);

        // 2) Aggregate total sale per month (Gregorian months)
        $rawMonthly = DailyConcreteSale::selectRaw(
                'YEAR(daily_reports.report_date) as year, MONTH(daily_reports.report_date) as month, SUM(daily_concrete_sales.sale) as total_sale'
            )
            ->join('daily_reports', 'daily_reports.id', '=', 'daily_concrete_sales.daily_report_id')
            ->whereYear('daily_reports.report_date', $year)
            ->groupByRaw('YEAR(daily_reports.report_date), MONTH(daily_reports.report_date)')
            ->orderBy('month')
            ->get()
            ->keyBy('month'); // keyed by Gregorian month for lookup

        // 3) Build full 12-month dataset, fill missing months with 0
        $monthlyData = collect(range(1, 12))->map(function ($m) use ($rawMonthly, $year) {
            $total = isset($rawMonthly[$m]) ? (float) $rawMonthly[$m]->total_sale : 0.0;
            $daysInMonth = Carbon::create($year, $m, 1)->daysInMonth;
            $avgDaily = $daysInMonth > 0 ? ($total / $daysInMonth) : 0.0;

            return (object) [
                'month' => $m,                 // Gregorian month number
                'total_sale' => $total,
                'avg_daily_sale' => $avgDaily,
                'days_in_month' => $daysInMonth,
            ];
        });

        // 4) Reorder months according to Jalali fiscal year (Farvardin → Esfand)
        $monthlyData = $monthlyData->sortBy(function ($item) use ($year) {
            // convert Gregorian month to Jalali month number
            return Jalalian::fromCarbon(Carbon::create($year, $item->month, 1))->getMonth();
        })->values();

        // 5) Prepare chart labels and data
        $chartMonths = $monthlyData->pluck('month')->map(function ($m) use ($year) {
            return Jalalian::fromCarbon(Carbon::create($year, $m, 1))->format('F');
        });

        $chartSales = $monthlyData->pluck('total_sale');

        // 6) Return the view
        return view('admin.daily-sales.daily_concrete_sales.yearly_report', [
            'year' => $year,
            'monthlyData' => $monthlyData,
            'chartMonths' => $chartMonths,
            'chartSales' => $chartSales,
        ]);
    }


    public function weeklySalesReport(Request $request)
    {
    

        // 1) Get user input (might be Gregorian)
        $inputYear  = (int) $request->input('year', now()->year);
        $inputMonth = (int) $request->input('month', now()->month);

        // Determine if input is Jalali or Gregorian
        if ($inputYear > 1700) {
            // Gregorian → convert
            $converted = Jalalian::fromCarbon(Carbon::create($inputYear, $inputMonth, 1));
            $jalaliYear = $converted->getYear();
            $jalaliMonth = $converted->getMonth();
        } else {
            // Jalali directly
            $jalaliYear = $inputYear;
            $jalaliMonth = $inputMonth;
        }

        // 2) Convert Gregorian input to Jalali if necessary
        if ($inputYear > 1700) {
            $converted = Jalalian::fromCarbon(Carbon::create($inputYear, $inputMonth, 1));
            $jalaliYear = $converted->getYear();
            $jalaliMonth = $converted->getMonth();
        } else {
            $jalaliYear = $inputYear;
            $jalaliMonth = $inputMonth;
        }

        // 3) Define Jalali start & end of month
        $startJ = new Jalalian($jalaliYear, $jalaliMonth, 1);
        $startOfMonth = $startJ->toCarbon()->startOfDay();
        $daysInMonth = $startJ->getMonthDays();
        $endJ = new Jalalian($jalaliYear, $jalaliMonth, $daysInMonth);
        $endOfMonth = $endJ->toCarbon()->endOfDay();

        // 4) Prepare weekly buckets (each 7 days, even if last one shorter)
        $weeks = [];
        $weekStart = $startOfMonth->copy();
        $index = 1;

        while ($weekStart->lte($endOfMonth)) {
            $weekEnd = $weekStart->copy()->addDays(6);
            if ($weekEnd->gt($endOfMonth)) {
                $weekEnd = $endOfMonth->copy();
            }

            // 5) Aggregate sale data
            $total = (float) DB::table('daily_concrete_sales')
                ->join('daily_reports', 'daily_reports.id', '=', 'daily_concrete_sales.daily_report_id')
                ->whereBetween('daily_reports.report_date', [
                    $weekStart->toDateString(),
                    $weekEnd->toDateString()
                ])->sum('daily_concrete_sales.sale');

            $days = $weekStart->diffInDays($weekEnd) + 1;
            $avg = $days > 0 ? ($total / $days) : 0.0;

            $weeks[] = [
                'week' => $index,
                'start_jalali' => Jalalian::fromCarbon($weekStart)->format('j F'),
                'end_jalali' => Jalalian::fromCarbon($weekEnd)->format('j F'),
                'days' => $days,
                'total_sales' => $total,
                'average_sales' => $avg,
            ];

            $weekStart->addDays(7);
            $index++;
        }

        // 6) Prepare chart data
        $chartWeeks = collect($weeks)->pluck('week')->map(fn($w) => "هفته $w");
        $chartSales = collect($weeks)->pluck('total_sales');

        // 7) Return to Blade
        return view('admin.daily-sales.reports.weekly-report', [
            'weeklyData' => $weeks,
            'chartWeeks' => $chartWeeks,
            'chartSales' => $chartSales,
            'year' => $jalaliYear,
            'month' => $jalaliMonth,
        ]);
    }

}
