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

    public function __construct()
    {
        // 🔹 View the list of daily reports
        $this->middleware('can:Daily-reports')
            ->only(['index']);

        // 🔹 View individual detailed reports
        $this->middleware('can:viewing-daily-report-of-the-concrete-workshop')
            ->only(['show']);

        // 🔹 Delete daily workshop reports
        $this->middleware('can:deleting-daily-workshop-report_of-concrete')
            ->only(['destroy']);
    }

    public function index()
    {
        // Get today's date
        $today = now()->toDateString();

        // Sort by report_date (newest first)
        $reports = DailyReport::orderByDesc('report_date')->paginate(15);
        
        return view('admin.daily.daily_reports.index', compact('reports'));
    }

    public function destroy(DailyReport $dailyReport)
    {
        $dailyReport->delete();
        return redirect()->route('daily-reports.index')->with('success', 'گزارش روزانه حذف شد.');
    }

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

}
