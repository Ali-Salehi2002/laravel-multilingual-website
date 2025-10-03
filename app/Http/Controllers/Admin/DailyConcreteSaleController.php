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

    public function edit(DailyConcreteSale $dailyConcreteSale)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();

        $selectedReport = $dailyConcreteSale->daily_report_id;

        // Load all sales for that daily report to pre-fill the table (optional but recommended)
        $existingSales = \App\Models\DailyConcreteSale::where('daily_report_id', $selectedReport)
                            ->orderBy('id')
                            ->get();

        return view('admin.daily_concrete_sales.create', compact(
            'dailyConcreteSale',
            'dailyReports',
            'selectedReport',
            'existingSales'
        ));
    }



   public function update(Request $request)
    {
        // Validation
        $request->validate([
            'daily_report_id'          => 'required|exists:daily_reports,id',
            'sales'                    => 'required|array|min:1',
            'sales.*.id'               => 'nullable|integer|exists:daily_concrete_sales,id',
            'sales.*.customer_id'      => 'required|exists:daily_customers,id',
            'sales.*.customer_name'    => 'required|string|max:255',
            'sales.*.product'          => 'required|string|in:بتن,ماشین آلات',
            'sales.*.sale'             => 'required|numeric|min:0',
            'deleted_ids'              => 'sometimes|array',
            'deleted_ids.*'            => 'integer|exists:daily_concrete_sales,id',
        ]);

        // Only allow today or yesterday
        $dailyReportDate = DailyReport::findOrFail($request->daily_report_id)->report_date;
        $today = Carbon::today()->toDateString();
        $yesterday = Carbon::yesterday()->toDateString();

        if (!in_array($dailyReportDate, [$today, $yesterday])) {
            return back()
                ->withErrors(['daily_report_id' => 'امکان انتخاب بیش از یک روز قبل وجود ندارد.'])
                ->withInput();
        }

        DB::beginTransaction();

        try {
            $processedIds = [];

            // Handle creations / updates
            foreach ($request->sales as $saleData) {
                // normalize fields
                $salePayload = [
                    'daily_report_id' => $request->daily_report_id,
                    'customer_id'     => $saleData['customer_id'],
                    'customer_name'   => $saleData['customer_name'],
                    'product'         => $saleData['product'],
                    'sale'            => $saleData['sale'],
                    'user_id'         => auth()->id(),
                ];

                if (!empty($saleData['id'])) {
                    // Update existing sale if it belongs to this daily_report
                    $sale = DailyConcreteSale::where('id', $saleData['id'])
                        ->where('daily_report_id', $request->daily_report_id)
                        ->first();

                    if ($sale) {
                        $sale->update($salePayload);
                        $processedIds[] = $sale->id;
                    } else {
                        // If id was provided but not found (or belongs to different report), create new to avoid data loss
                        $new = DailyConcreteSale::create($salePayload);
                        $processedIds[] = $new->id;
                    }
                } else {
                    // Create new row
                    $new = DailyConcreteSale::create($salePayload);
                    $processedIds[] = $new->id;
                }
            }

            // Handle explicit deletions (if the front-end sent deleted_ids)
            if ($request->filled('deleted_ids')) {
                DailyConcreteSale::whereIn('id', $request->deleted_ids)
                    ->where('daily_report_id', $request->daily_report_id)
                    ->delete();
            }

            // Optionally: remove any rows not present in processedIds for this report
            // (Uncomment if you want the save to be "replace all rows" behavior)
            /*
            DailyConcreteSale::where('daily_report_id', $request->daily_report_id)
                ->whereNotIn('id', $processedIds)
                ->delete();
            */

            DB::commit();

            return redirect()
                ->route('daily-concrete-sales.index')
                ->with('success', 'فروش‌های بتن با موفقیت به‌روزرسانی شدند.');
        } catch (\Throwable $e) {
            DB::rollBack();

            // Log the error if you want: \Log::error($e);
            return back()
                ->withErrors(['error' => 'خطا در هنگام ذخیره اطلاعات. دوباره تلاش کنید.'])
                ->withInput();
        }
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
