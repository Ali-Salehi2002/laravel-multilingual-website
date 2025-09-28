<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyReport;
use Illuminate\Http\Request;

class DailyReportController extends Controller
{
   public function index()
    {
        $reports = DailyReport::latest()->paginate(15);
        return view('admin.daily_reports.index', compact('reports'));
    }

    public function create()
    {
        return view('admin.daily_reports.create');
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

        $validated['user_id'] = auth()->id();

        DailyReport::create($validated);

        return redirect()->route('daily-reports.index')->with('success', 'گزارش روزانه ثبت شد.');
    }

    public function edit(DailyReport $dailyReport)
    {
        return view('admin.daily_reports.create', compact('dailyReport'));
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

        $dailyReport->update($validated);

        return redirect()->route('daily-reports.index')->with('success', 'گزارش روزانه بروزرسانی شد.');
    }

    public function destroy(DailyReport $dailyReport)
    {
        $dailyReport->delete();
        return redirect()->route('daily-reports.index')->with('success', 'گزارش روزانه حذف شد.');
    }
}
