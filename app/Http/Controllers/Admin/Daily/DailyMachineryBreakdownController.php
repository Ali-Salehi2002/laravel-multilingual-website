<?php

namespace App\Http\Controllers\Admin\Daily;

use App\Http\Controllers\Controller;
use App\Models\DailyMachineryBreakdown;
use App\Models\DailyReport;
use Illuminate\Http\Request;

class DailyMachineryBreakdownController extends Controller
{
     public function create(Request $request)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        $selectedReport = $request->daily_report_id;

        return view('admin.daily.daily_machinery_breakdowns.create', compact('dailyReports', 'selectedReport'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'machine_name' => 'required|string|max:255',
            'plate_number' => 'required|string|max:255',
            'driver' => 'required|string|max:255',
            'breakdown_reason' => 'required|string',
        ]);

        $validated['user_id'] = auth()->user()->id;

        DailyMachineryBreakdown::create($validated);

        return redirect()->route('daily-reports.index')->with('success', 'خرابی ماشین ثبت شد');
    } 

    public function edit(DailyMachineryBreakdown $dailyMachineryBreakdown)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        return view('admin.daily.daily_machinery_breakdowns.create', compact('dailyMachineryBreakdown' , 'dailyReports'));
    }

    public function update(Request $request, DailyMachineryBreakdown $dailyMachineryBreakdown)
    {
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'machine_name' => 'required|string|max:255',
            'plate_number' => 'required|string|max:255',
            'driver' => 'required|string|max:255',
            'breakdown_reason' => 'required|string',
        ]);

        $validated['user_id'] = auth()->user()->id;

        $dailyMachineryBreakdown->update($validated);

        return redirect()->route('daily-reports.index')->with('success', 'خرابی ماشین ویرایش شد');
    }

    public function destroy(DailyMachineryBreakdown $dailyMachineryBreakdown)
    {
        $dailyMachineryBreakdown->delete();
        return redirect()->route('daily-reports.index')->with('success', 'خرابی ماشین حذف شد');
    }
}
