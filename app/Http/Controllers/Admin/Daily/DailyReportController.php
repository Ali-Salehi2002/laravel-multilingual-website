<?php

namespace App\Http\Controllers\Admin\Daily;

use App\Http\Controllers\Controller;
use App\Models\DailyConcreteSale;
use App\Models\DailyReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class DailyReportController extends Controller
{
    public function index()
    {
        // Get today's date
        $today = now()->toDateString();

        // Sort by report_date (newest first)
        $reports = DailyReport::orderByDesc('report_date')->paginate(15);
        
        return view('admin.daily.daily_reports.index', compact('reports'));
    }

    public function create()
    {
        return view('admin.daily.daily_reports.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'report_date' => 'required|date',
            'day_of_week' => 'required|string',
            'worksite_status' => 'required|in:فعال,غیر فعال',
            'working_hours' => 'required|numeric',
            'start_pouring_asaluyeh' => 'required|string', // string for HH:MM or 0
            'start_pouring_nakhl_taqi' => 'required|string',
        ]);

        // convert Jalali to Gregorian before saving
        $gregorianDate = Jalalian::fromFormat('Y/m/d', $validated['report_date'])
                            ->toCarbon()
                            ->toDateString();

        $validated['report_date'] = $gregorianDate;
        
        $validated['user_id'] = auth()->user()->id;

        DailyReport::create($validated);

        return redirect()->route('daily-reports.index')->with('success', 'گزارش روزانه ثبت شد.');
    }

    public function edit(DailyReport $dailyReport)
    {
        return view('admin.daily.daily_reports.create', compact('dailyReport'));
    }   

    public function update(Request $request, DailyReport $dailyReport)
    {
        $validated = $request->validate([
            'report_date' => 'required|date',
            'day_of_week' => 'required|string',
            'worksite_status' => 'required|in:فعال,غیر فعال',
            'working_hours' => 'required|numeric',
            'start_pouring_asaluyeh' => 'required|string',
            'start_pouring_nakhl_taqi' => 'required|string',
        ]);

        // Convert Jalali → Gregorian
        $gregorianDate = Jalalian::fromFormat('Y/m/d', $validated['report_date'])
                            ->toCarbon()
                            ->toDateString();

        $validated['report_date'] = $gregorianDate;
        $validated['user_id'] = auth()->user()->id; // track last editor

        $dailyReport->update($validated);

        return redirect()->route('daily-reports.index')->with('success', 'گزارش روزانه بروزرسانی شد.');
    }

    public function destroy(DailyReport $dailyReport)
    {
        $dailyReport->delete();
        return redirect()->route('daily-reports.index')->with('success', 'گزارش روزانه حذف شد.');
    }

    /**
     * Display the specified daily report.
     */
    public function show(DailyReport $dailyReport)
    {
        $dailyReport->load([
            'personnels',
            'foods',
            'inventories',
            'dailyInputMaterials', 
            'compressorTankerPerformances',
            'concreteSales',
            'machineries',
            'breakdowns'
        ]);

        return view('admin.daily.daily_reports.details', ['report' => $dailyReport]);
    }

    public function hub(Request $request)
    {
        $reportId = $request->query('daily_report_id');
        $dailyReport = DailyReport::with([
            'personnels',
            'foods',
            'inventories',
            'dailyInputMaterials',
            'compressorTankerPerformances',
            'concreteSales',
            'machineries',
            'Breakdowns'
        ])->findOrFail($reportId);

        return view('admin.daily_reports.hub', compact('dailyReport'));
    }

}
